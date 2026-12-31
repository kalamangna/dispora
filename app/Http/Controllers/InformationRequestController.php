<?php

namespace App\Http\Controllers;

use App\Models\InformationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InformationRequestController extends Controller
{
    public function create(): View
    {
        return view('portal.ppid-requests.create', [
            'deliveryMethods' => InformationRequest::DELIVERY_METHODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot: jangan simpan DB atau kirim notifikasi bila kolom jebakan terisi bot.
        if (trim((string) $request->input('website', '')) !== '') {
            return redirect()->route('ppid.requests.submitted')
                ->with('ppid_receipt', [
                    'ticket_number' => 'PPID-'.now()->year.'-TERKIRIM',
                    'due_at' => InformationRequest::addBusinessDays(now(), 10)->locale('id')->translatedFormat('d F Y'),
                ]);
        }

        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:150'],
            'applicant_email' => ['nullable', 'email', 'max:150', 'required_without:applicant_phone'],
            'applicant_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/', 'required_without:applicant_email'],
            'applicant_address' => ['required', 'string', 'max:300'],
            'information_detail' => ['required', 'string', 'max:3000'],
            'usage_purpose' => ['required', 'string', 'max:500'],
            'delivery_method' => ['required', 'string', Rule::in(array_keys(InformationRequest::DELIVERY_METHODS))],
        ], [
            'applicant_name.required' => 'Nama pemohon wajib diisi.',
            'applicant_email.email' => 'Format alamat email tidak valid.',
            'applicant_email.required_without' => 'Isi email atau nomor WhatsApp agar petugas bisa menghubungi Anda.',
            'applicant_phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda +, -, atau tanda kurung.',
            'applicant_phone.required_without' => 'Isi nomor WhatsApp atau email agar petugas bisa menghubungi Anda.',
            'applicant_address.required' => 'Alamat atau domisili wajib diisi.',
            'information_detail.required' => 'Rincian informasi yang dibutuhkan wajib diisi.',
            'information_detail.max' => 'Rincian informasi maksimal 3.000 karakter.',
            'usage_purpose.required' => 'Tujuan penggunaan informasi wajib diisi.',
            'usage_purpose.max' => 'Tujuan penggunaan maksimal 500 karakter.',
            'delivery_method.in' => 'Cara memperoleh informasi tidak valid.',
        ]);

        $ticket = InformationRequest::generateTicketNumber();
        $dueAt = InformationRequest::addBusinessDays(now(), 10);

        InformationRequest::create([
            'ticket_number' => $ticket,
            'applicant_name' => trim($validated['applicant_name']),
            'applicant_email' => ($validated['applicant_email'] ?? null) !== null && trim((string) $validated['applicant_email']) !== ''
                ? strtolower(trim((string) $validated['applicant_email']))
                : null,
            'applicant_phone' => ($validated['applicant_phone'] ?? null) !== null && trim((string) $validated['applicant_phone']) !== ''
                ? trim((string) $validated['applicant_phone'])
                : null,
            'applicant_address' => trim($validated['applicant_address']),
            'information_detail' => trim($validated['information_detail']),
            'usage_purpose' => trim($validated['usage_purpose']),
            'delivery_method' => $validated['delivery_method'],
            'status' => InformationRequest::STATUS_SUBMITTED,
            'due_at' => $dueAt->toDateString(),
        ]);

        return redirect()->route('ppid.requests.submitted')
            ->with('ppid_receipt', [
                'ticket_number' => $ticket,
                'due_at' => $dueAt->locale('id')->translatedFormat('d F Y'),
            ]);
    }

    public function submitted(Request $request): Response|RedirectResponse
    {
        $receipt = $request->session()->get('ppid_receipt');
        if (! is_array($receipt) || empty($receipt['ticket_number'])) {
            return redirect()->route('ppid.requests.create');
        }

        return response()
            ->view('portal.ppid-requests.submitted', ['receipt' => $receipt])
            ->header('Cache-Control', 'no-store, private');
    }

    public function showTrack(): Response
    {
        return response()
            ->view('portal.ppid-requests.track', ['result' => null, 'downloadUrl' => null])
            ->header('Cache-Control', 'no-store, private');
    }

    public function track(Request $request): Response|RedirectResponse
    {
        $validated = $request->validate([
            'ticket_number' => ['required', 'string', 'max:24'],
            'contact' => ['required', 'string', 'max:150'],
        ], [
            'ticket_number.required' => 'Nomor tiket wajib diisi.',
            'contact.required' => 'Email atau nomor WhatsApp wajib diisi.',
        ]);

        $ticket = strtoupper(trim($validated['ticket_number']));
        $contact = trim($validated['contact']);

        $item = InformationRequest::query()
            ->where(function ($query) use ($ticket): void {
                $query->where('ticket_number', $ticket)
                    ->orWhere('objection_ticket', $ticket);
            })
            ->first();

        if (! $item || ! $item->matchesContact($contact)) {
            return back()
                ->withErrors(['ticket_number' => 'Nomor tiket atau kontak salah.'])
                ->onlyInput('ticket_number', 'contact');
        }

        $downloadUrl = null;
        if ($item->response_file_path !== null && Storage::disk('local')->exists($item->response_file_path)) {
            $downloadUrl = URL::temporarySignedRoute(
                'ppid.requests.download',
                now()->addMinutes(15),
                ['informationRequest' => $item->id],
            );
        }

        return response()
            ->view('portal.ppid-requests.track', [
                'result' => $item,
                'downloadUrl' => $downloadUrl,
            ])
            ->header('Cache-Control', 'no-store, private');
    }

    public function downloadResponse(InformationRequest $informationRequest): StreamedResponse
    {
        $path = (string) $informationRequest->response_file_path;
        if ($path === '' || ! str_starts_with($path, 'ppid-responses/') || str_contains($path, '..')) {
            abort(404);
        }

        if (! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $filename = 'jawaban-'.$informationRequest->ticket_number.'.pdf';

        return Storage::disk('local')->download($path, $filename, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function createObjection(Request $request): View
    {
        $prefillTicket = strtoupper(trim((string) $request->query('tiket', '')));

        return view('portal.ppid-objections.create', [
            'reasons' => InformationRequest::OBJECTION_REASONS,
            'prefillTicket' => mb_substr($prefillTicket, 0, 24),
        ]);
    }

    public function storeObjection(Request $request): RedirectResponse
    {
        if (trim((string) $request->input('website', '')) !== '') {
            return redirect()->route('ppid.objections.submitted')
                ->with('ppid_objection_receipt', [
                    'ticket_number' => 'KEB-'.now()->year.'-TERKIRIM',
                    'due_at' => InformationRequest::addBusinessDays(now(), 30)->locale('id')->translatedFormat('d F Y'),
                ]);
        }

        $validated = $request->validate([
            'ticket_number' => ['required', 'string', 'max:24'],
            'contact' => ['required', 'string', 'max:150'],
            'objection_reason' => ['required', 'string', Rule::in(array_keys(InformationRequest::OBJECTION_REASONS))],
            'objection_detail' => ['required', 'string', 'max:2000'],
        ], [
            'ticket_number.required' => 'Nomor tiket permohonan wajib diisi.',
            'contact.required' => 'Email atau nomor WhatsApp wajib diisi.',
            'objection_reason.required' => 'Pilih alasan pengajuan keberatan.',
            'objection_reason.in' => 'Alasan keberatan tidak valid.',
            'objection_detail.required' => 'Uraian keberatan wajib diisi.',
            'objection_detail.max' => 'Uraian keberatan maksimal 2.000 karakter.',
        ]);

        $ticket = strtoupper(trim($validated['ticket_number']));
        $contact = trim($validated['contact']);
        $item = InformationRequest::query()->where('ticket_number', $ticket)->first();

        if (! $item || ! $item->matchesContact($contact)) {
            return back()
                ->withErrors(['ticket_number' => 'Nomor tiket atau kontak salah.'])
                ->withInput($request->except('website'));
        }

        if ($item->hasObjection()) {
            return back()
                ->withErrors(['ticket_number' => "Anda sudah mengajukan keberatan untuk tiket ini ({$item->objection_ticket}). Cek status di halaman Lacak Permohonan."])
                ->withInput($request->except('website'));
        }

        if (! $item->canSubmitObjection()) {
            return back()
                ->withErrors(['ticket_number' => 'Permohonan masih dalam batas 10 hari kerja. Ajukan keberatan setelah ada tanggapan atau jika lewat tenggat.'])
                ->withInput($request->except('website'));
        }

        $objectionTicket = InformationRequest::generateObjectionTicket();
        $dueAt = InformationRequest::addBusinessDays(now(), 30);

        $item->update([
            'objection_ticket' => $objectionTicket,
            'objection_reason' => $validated['objection_reason'],
            'objection_detail' => trim($validated['objection_detail']),
            'objection_status' => InformationRequest::OBJECTION_STATUS_SUBMITTED,
            'objection_submitted_at' => now(),
            'objection_due_at' => $dueAt->toDateString(),
        ]);

        return redirect()->route('ppid.objections.submitted')
            ->with('ppid_objection_receipt', [
                'ticket_number' => $objectionTicket,
                'reference_ticket' => $item->ticket_number,
                'due_at' => $dueAt->locale('id')->translatedFormat('d F Y'),
            ]);
    }

    public function objectionSubmitted(Request $request): Response|RedirectResponse
    {
        $receipt = $request->session()->get('ppid_objection_receipt');
        if (! is_array($receipt) || empty($receipt['ticket_number'])) {
            return redirect()->route('ppid.objections.create');
        }

        return response()
            ->view('portal.ppid-requests.submitted', [
                'receipt' => $receipt,
                'isObjection' => true,
            ])
            ->header('Cache-Control', 'no-store, private');
    }
}

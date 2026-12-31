<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\InformationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InformationRequestController extends Controller
{
    protected const RESPONSE_DIR = 'ppid-responses';

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        if (! array_key_exists($status, InformationRequest::STATUSES)) {
            $status = '';
        }

        $onlyObjections = $request->query('keberatan') === '1';
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $requests = InformationRequest::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($onlyObjections, fn ($query) => $query->whereNotNull('objection_ticket'))
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->where('ticket_number', 'like', $like)
                        ->orWhere('objection_ticket', 'like', $like)
                        ->orWhere('applicant_name', 'like', $like)
                        ->orWhere('information_detail', 'like', $like);
                });
            })
            ->orderByRaw("CASE status WHEN 'diajukan' THEN 0 WHEN 'diproses' THEN 1 WHEN 'selesai' THEN 2 ELSE 3 END")
            ->orderBy('due_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $pendingCount = InformationRequest::query()
            ->where('status', InformationRequest::STATUS_SUBMITTED)
            ->count();

        $objectionCount = InformationRequest::query()
            ->whereNotNull('objection_ticket')
            ->count();

        return view('admin.ppid-requests.index', [
            'requests' => $requests,
            'statuses' => InformationRequest::STATUSES,
            'activeStatus' => $status,
            'onlyObjections' => $onlyObjections,
            'objectionCount' => $objectionCount,
            'search' => $search,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function show(InformationRequest $informationRequest): View
    {
        $informationRequest->load(['responder', 'objectionResponder']);
        $pendingCount = InformationRequest::query()
            ->where('status', InformationRequest::STATUS_SUBMITTED)
            ->count();

        return view('admin.ppid-requests.show', [
            'item' => $informationRequest,
            'statuses' => InformationRequest::STATUSES,
            'objectionStatuses' => InformationRequest::OBJECTION_STATUSES,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function update(Request $request, InformationRequest $informationRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(InformationRequest::STATUSES))],
            'response_note' => ['nullable', 'string', 'max:3000'],
            'response_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'remove_response_file' => ['nullable', 'boolean'],
        ], [
            'status.in' => 'Status permohonan tidak valid.',
            'response_note.max' => 'Catatan jawaban maksimal 3.000 karakter.',
            'response_file.mimes' => 'Berkas jawaban harus berformat PDF.',
            'response_file.max' => 'Ukuran berkas PDF jawaban maksimal 10 MB.',
        ]);

        $filePath = $informationRequest->response_file_path;
        $fileSize = $informationRequest->response_file_size;
        $oldFileToDelete = null;

        if ($request->hasFile('response_file')) {
            $oldFileToDelete = $informationRequest->response_file_path;
            [$filePath, $fileSize] = $this->storePrivatePdf($request->file('response_file'));
        } elseif ($request->boolean('remove_response_file')) {
            $oldFileToDelete = $informationRequest->response_file_path;
            $filePath = null;
            $fileSize = null;
        }

        $isFinal = in_array($data['status'], [InformationRequest::STATUS_COMPLETED, InformationRequest::STATUS_REJECTED], true);
        $note = trim((string) ($data['response_note'] ?? ''));

        $informationRequest->update([
            'status' => $data['status'],
            'response_note' => $note !== '' ? $note : null,
            'response_file_path' => $filePath,
            'response_file_size' => $fileSize,
            'responded_at' => $isFinal || $note !== '' || $filePath !== null ? now() : $informationRequest->responded_at,
            'responded_by' => $isFinal || $note !== '' || $filePath !== null ? $request->user()?->id : $informationRequest->responded_by,
        ]);

        if ($oldFileToDelete !== null && $oldFileToDelete !== $filePath) {
            $this->deletePrivateFile($oldFileToDelete);
        }

        $statusLabel = InformationRequest::STATUSES[$data['status']] ?? $data['status'];
        AuditLog::record(
            AuditLog::MODULE_PPID_REQUESTS,
            AuditLog::ACTION_UPDATED,
            "Mengubah permohonan {$informationRequest->ticket_number} ({$statusLabel}).",
            $informationRequest,
            $informationRequest->ticket_number,
        );

        return redirect()->route('admin.ppid.requests.show', $informationRequest->id)
            ->with('success', 'Status dan tanggapan permohonan berhasil disimpan.');
    }

    public function updateObjection(Request $request, InformationRequest $informationRequest): RedirectResponse
    {
        if (! $informationRequest->hasObjection()) {
            abort(404);
        }

        $data = $request->validate([
            'objection_status' => ['required', 'string', Rule::in(array_keys(InformationRequest::OBJECTION_STATUSES))],
            'objection_response_note' => ['nullable', 'string', 'max:3000'],
        ], [
            'objection_status.in' => 'Status keberatan tidak valid.',
            'objection_response_note.max' => 'Keputusan Atasan PPID maksimal 3.000 karakter.',
        ]);

        $isFinal = in_array($data['objection_status'], [
            InformationRequest::OBJECTION_STATUS_ACCEPTED,
            InformationRequest::OBJECTION_STATUS_REJECTED,
        ], true);
        $note = trim((string) ($data['objection_response_note'] ?? ''));

        $informationRequest->update([
            'objection_status' => $data['objection_status'],
            'objection_response_note' => $note !== '' ? $note : null,
            'objection_responded_at' => $isFinal || $note !== '' ? now() : $informationRequest->objection_responded_at,
            'objection_responded_by' => $isFinal || $note !== '' ? $request->user()?->id : $informationRequest->objection_responded_by,
        ]);

        $statusLabel = InformationRequest::OBJECTION_STATUSES[$data['objection_status']] ?? $data['objection_status'];
        AuditLog::record(
            AuditLog::MODULE_PPID_REQUESTS,
            AuditLog::ACTION_UPDATED,
            "Menindaklanjuti keberatan {$informationRequest->objection_ticket} ({$statusLabel}).",
            $informationRequest,
            $informationRequest->objection_ticket,
        );

        return redirect()->route('admin.ppid.requests.show', $informationRequest->id)
            ->with('success', 'Keputusan keberatan disimpan.');
    }

    public function file(InformationRequest $informationRequest): StreamedResponse
    {
        $path = (string) $informationRequest->response_file_path;
        if ($path === '' || ! str_starts_with($path, self::RESPONSE_DIR.'/') || str_contains($path, '..')) {
            abort(404);
        }

        if (! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        AuditLog::record(
            AuditLog::MODULE_PPID_REQUESTS,
            AuditLog::ACTION_DOWNLOADED,
            "Mengunduh berkas jawaban permohonan {$informationRequest->ticket_number}.",
            $informationRequest,
            $informationRequest->ticket_number,
        );

        return Storage::disk('local')->download($path, 'jawaban-'.$informationRequest->ticket_number.'.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function destroy(InformationRequest $informationRequest): RedirectResponse
    {
        $filePath = $informationRequest->response_file_path;
        $ticketNumber = $informationRequest->ticket_number;
        $informationRequest->delete();

        if ($filePath !== null) {
            $this->deletePrivateFile($filePath);
        }

        AuditLog::record(
            AuditLog::MODULE_PPID_REQUESTS,
            AuditLog::ACTION_DELETED,
            "Menghapus permohonan {$ticketNumber}.",
            $informationRequest,
            $ticketNumber,
        );

        return redirect()->route('admin.ppid.requests.index')
            ->with('success', 'Permohonan informasi berhasil dihapus.');
    }

    /**
     * @return array{0: string, 1: int}
     */
    protected function storePrivatePdf(UploadedFile $file): array
    {
        $size = max(0, (int) $file->getSize());
        $filename = Str::uuid()->toString().'.pdf';
        $path = $file->storeAs(self::RESPONSE_DIR, $filename, 'local');

        return [(string) $path, $size];
    }

    protected function deletePrivateFile(string $path): void
    {
        if (! str_starts_with($path, self::RESPONSE_DIR.'/') || str_contains($path, '..')) {
            return;
        }

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}

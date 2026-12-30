<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\InformationRequest;
use App\Models\PpidDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PpidDocumentController extends Controller
{
    protected const DOCUMENT_DIR = 'documents/ppid';

    public function index(Request $request): View
    {
        $category = (string) $request->query('kategori', '');
        if (! array_key_exists($category, PpidDocument::CATEGORIES)) {
            $category = '';
        }

        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $documents = PpidDocument::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->where('title', 'like', $like)
                        ->orWhere('document_number', 'like', $like)
                        ->orWhere('responsible_unit', 'like', $like);
                });
            })
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $pendingCount = InformationRequest::query()
            ->where('status', InformationRequest::STATUS_SUBMITTED)
            ->count();

        return view('admin.ppid.index', [
            'documents' => $documents,
            'categories' => PpidDocument::CATEGORIES,
            'activeCategory' => $category,
            'search' => $search,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function create(): View
    {
        return view('admin.ppid.form', [
            'document' => new PpidDocument([
                'category' => 'berkala',
                'year' => (int) now()->year,
                'is_published' => true,
            ]),
            'categories' => PpidDocument::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateDocument($request);
        $isExempt = $data['category'] === PpidDocument::CATEGORY_EXEMPT;

        $filePath = null;
        $fileSize = null;
        $externalUrl = null;

        if (! $isExempt) {
            if ($request->hasFile('file')) {
                [$filePath, $fileSize] = $this->storePdf($request->file('file'));
            }
            $externalUrl = $this->cleanExternalUrl($data['external_url'] ?? null);
        }

        $document = PpidDocument::create([
            'title' => $data['title'],
            'category' => $data['category'],
            'year' => ($data['year'] ?? null) !== null && $data['year'] !== '' ? (int) $data['year'] : null,
            'document_number' => $this->nullableTrim($data['document_number'] ?? null),
            'responsible_unit' => $this->nullableTrim($data['responsible_unit'] ?? null),
            'description' => $this->nullableTrim($data['description'] ?? null),
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'external_url' => $externalUrl,
            'is_published' => $request->boolean('is_published'),
            'published_at' => $request->boolean('is_published') ? now() : null,
        ]);

        AuditLog::record(
            AuditLog::MODULE_PPID_DOCUMENTS,
            AuditLog::ACTION_CREATED,
            "Menambahkan dokumen PPID: {$document->title}",
            $document,
            $document->title,
        );

        return redirect()->route('admin.ppid.index')
            ->with('success', 'Dokumen PPID berhasil ditambahkan.');
    }

    public function edit(PpidDocument $ppidDocument): View
    {
        return view('admin.ppid.form', [
            'document' => $ppidDocument,
            'categories' => PpidDocument::CATEGORIES,
        ]);
    }

    public function update(Request $request, PpidDocument $ppidDocument): RedirectResponse
    {
        $data = $this->validateDocument($request);
        $isExempt = $data['category'] === PpidDocument::CATEGORY_EXEMPT;

        $filePath = $ppidDocument->file_path;
        $fileSize = $ppidDocument->file_size;
        $externalUrl = $this->cleanExternalUrl($data['external_url'] ?? null);
        $oldFileToDelete = null;

        // Kategori dikecualikan tidak boleh menyimpan lampiran maupun tautan publik.
        if ($isExempt) {
            $oldFileToDelete = $ppidDocument->file_path;
            $filePath = null;
            $fileSize = null;
            $externalUrl = null;
        } elseif ($request->hasFile('file')) {
            $oldFileToDelete = $ppidDocument->file_path;
            [$filePath, $fileSize] = $this->storePdf($request->file('file'));
        } elseif ($request->boolean('remove_file')) {
            $oldFileToDelete = $ppidDocument->file_path;
            $filePath = null;
            $fileSize = null;
        }

        $isPublished = $request->boolean('is_published');

        $ppidDocument->update([
            'title' => $data['title'],
            'category' => $data['category'],
            'year' => ($data['year'] ?? null) !== null && $data['year'] !== '' ? (int) $data['year'] : null,
            'document_number' => $this->nullableTrim($data['document_number'] ?? null),
            'responsible_unit' => $this->nullableTrim($data['responsible_unit'] ?? null),
            'description' => $this->nullableTrim($data['description'] ?? null),
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'external_url' => $externalUrl,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($ppidDocument->published_at ?? now()) : null,
        ]);

        if ($oldFileToDelete !== null && $oldFileToDelete !== $filePath) {
            $this->deleteStoredFile($oldFileToDelete);
        }

        AuditLog::record(
            AuditLog::MODULE_PPID_DOCUMENTS,
            AuditLog::ACTION_UPDATED,
            "Mengubah dokumen PPID: {$ppidDocument->title}",
            $ppidDocument,
            $ppidDocument->title,
        );

        return redirect()->route('admin.ppid.index')
            ->with('success', 'Dokumen PPID berhasil diperbarui.');
    }

    public function destroy(PpidDocument $ppidDocument): RedirectResponse
    {
        $filePath = $ppidDocument->file_path;
        $title = $ppidDocument->title;
        $ppidDocument->delete();

        if ($filePath !== null) {
            $this->deleteStoredFile($filePath);
        }

        AuditLog::record(
            AuditLog::MODULE_PPID_DOCUMENTS,
            AuditLog::ACTION_DELETED,
            "Menghapus dokumen PPID: {$title}",
            $ppidDocument,
            $title,
        );

        return redirect()->route('admin.ppid.index')
            ->with('success', 'Dokumen PPID berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateDocument(Request $request): array
    {
        $isExempt = $request->input('category') === PpidDocument::CATEGORY_EXEMPT;

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(array_keys(PpidDocument::CATEGORIES))],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'responsible_unit' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => [
                $isExempt && $request->hasFile('file') ? 'prohibited' : 'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
            'external_url' => [
                $isExempt && $request->filled('external_url') ? 'prohibited' : 'nullable',
                'string',
                'max:500',
                'url:http,https',
            ],
            'is_published' => ['nullable', 'boolean'],
            'remove_file' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul dokumen wajib diisi.',
            'title.max' => 'Judul dokumen maksimal 255 karakter.',
            'category.in' => 'Kategori informasi tidak valid.',
            'year.integer' => 'Tahun harus berupa angka.',
            'year.min' => 'Tahun minimal 2000.',
            'year.max' => 'Tahun maksimal 2100.',
            'document_number.max' => 'Nomor dokumen maksimal 100 karakter.',
            'responsible_unit.max' => 'Unit pengolah maksimal 150 karakter.',
            'description.max' => 'Ringkasan atau dasar hukum maksimal 2.000 karakter.',
            'file.prohibited' => 'Informasi dikecualikan tidak boleh memiliki berkas publik.',
            'file.mimes' => 'Berkas harus berformat PDF.',
            'file.max' => 'Ukuran berkas PDF maksimal 10 MB.',
            'external_url.prohibited' => 'Informasi dikecualikan tidak boleh memiliki tautan publik.',
            'external_url.url' => 'Tautan eksternal harus diawali http:// atau https://.',
        ]);
    }

    /**
     * @return array{0: string, 1: int}
     */
    protected function storePdf(UploadedFile $file): array
    {
        $directory = public_path(self::DOCUMENT_DIR);
        File::ensureDirectoryExists($directory);

        $size = max(0, (int) $file->getSize());
        $filename = Str::uuid()->toString().'.pdf';
        $file->move($directory, $filename);

        return ['/'.self::DOCUMENT_DIR.'/'.$filename, $size];
    }

    protected function deleteStoredFile(string $path): void
    {
        $prefix = '/'.self::DOCUMENT_DIR.'/';
        if (! str_starts_with($path, $prefix) || str_contains($path, '..')) {
            return;
        }

        $filename = basename($path);
        if ($filename === '' || $path !== $prefix.$filename) {
            return;
        }

        $fullPath = public_path(self::DOCUMENT_DIR.'/'.$filename);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    protected function cleanExternalUrl(?string $url): ?string
    {
        $trimmed = trim((string) $url);

        return $trimmed !== '' ? $trimmed : null;
    }

    protected function nullableTrim(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : null;
    }
}

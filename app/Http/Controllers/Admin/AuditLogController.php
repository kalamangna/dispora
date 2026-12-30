<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $module = (string) $request->query('modul', '');
        if (! array_key_exists($module, AuditLog::MODULES)) {
            $module = '';
        }

        $action = (string) $request->query('aksi', '');
        if (! array_key_exists($action, AuditLog::ACTIONS)) {
            $action = '';
        }

        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $logs = AuditLog::query()
            ->when($module !== '', fn ($query) => $query->where('module', $module))
            ->when($action !== '', fn ($query) => $query->where('action', $action))
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->where('summary', 'like', $like)
                        ->orWhere('subject_label', 'like', $like)
                        ->orWhere('actor_name', 'like', $like)
                        ->orWhere('actor_username', 'like', $like)
                        ->orWhere('ip_address', 'like', $like);
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'modules' => AuditLog::MODULES,
            'actions' => AuditLog::ACTIONS,
            'activeModule' => $module,
            'activeAction' => $action,
            'search' => $search,
        ]);
    }
}

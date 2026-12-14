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
        $logs = AuditLog::query()
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->search);
                $q->where(function ($sq) use ($search) {
                    $sq->where('description', 'like', "%{$search}%")
                        ->orWhere('actor_name', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $actionLabels = [
            'museum.status_updated' => 'Ubah Status Museum',
            'museum.deleted' => 'Hapus Museum',
            'user.created' => 'Tambah Pengguna',
            'user.updated' => 'Ubah Pengguna',
            'user.deleted' => 'Hapus Pengguna',
        ];

        return view('admin.audit-logs.index', compact('logs', 'actionLabels'));
    }
}

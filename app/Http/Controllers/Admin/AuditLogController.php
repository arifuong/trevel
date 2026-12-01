<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $query = AuditLog::with('user')->latest();
        if ($action = $request->input('action')) {
            $query->where('action', 'like', '%' . trim($action) . '%');
        }
        if ($search = $request->input('search')) {
            $search = trim($search);
            $query->where(function ($builder) use ($search) {
                $builder->where('description', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
            });
        }

        return view('admin.audit-logs.index', ['logs' => $query->paginate(30)->withQueryString()]);
    }
}

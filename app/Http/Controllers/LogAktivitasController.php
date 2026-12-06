<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Log Audit Kearsipan (Immutable):
 * Sesuai standar audit trail ANRI/SRIKANDI, log aktivitas hanya dapat dibaca
 * dan tidak boleh dihapus oleh siapa pun termasuk Administrator.
 */
class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('log_aktivitas')
            ->leftJoin('users', 'log_aktivitas.user_id', '=', 'users.id')
            ->select(
                'log_aktivitas.*',
                'users.name as user_name',
                'users.email as user_email'
            );

        if ($request->filled('modul')) {
            $query->where('log_aktivitas.modul', $request->modul);
        }

        if ($request->filled('user_id')) {
            $query->where('log_aktivitas.user_id', $request->user_id);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('log_aktivitas.created_at', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('log_aktivitas.created_at', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('log_aktivitas.aktivitas', 'like', "%{$search}%")
                  ->orWhere('log_aktivitas.modul', 'like', "%{$search}%")
                  ->orWhere('log_aktivitas.keterangan', 'like', "%{$search}%")
                  ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        $logs = $query->orderBy('log_aktivitas.created_at', 'desc')
            ->paginate(20)->withQueryString();

        $modules = DB::table('log_aktivitas')
            ->select('modul')
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        $users = User::orderBy('name')->get();

        return view('admin.log-aktivitas.index', compact('logs', 'modules', 'users'));
    }

    public function show($id)
    {
        $log = DB::table('log_aktivitas')
            ->leftJoin('users', 'log_aktivitas.user_id', '=', 'users.id')
            ->select(
                'log_aktivitas.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.role as user_role'
            )
            ->where('log_aktivitas.id', $id)
            ->first();

        if (!$log) {
            return redirect()->route('admin.log-aktivitas.index')
                ->with('error', 'Log aktivitas tidak ditemukan!');
        }

        return view('admin.log-aktivitas.show', compact('log'));
    }

    public function destroy(Request $request, $id)
    {
        abort(403, 'Log audit bersifat permanen (immutable) dan tidak dapat dihapus.');
    }

    public function clearOld(Request $request)
    {
        abort(403, 'Log audit bersifat permanen (immutable) dan tidak dapat dihapus.');
    }
}

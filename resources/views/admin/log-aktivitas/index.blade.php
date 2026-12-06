@extends('layouts.app-custom')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Sistem')

@section('content')
<div class="container-fluid">
    <!-- Filter -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.log-aktivitas.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}" placeholder="Aktivitas, modul, keterangan...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Modul</label>
                    <select name="modul" class="form-select">
                        <option value="">Semua Modul</option>
                        @foreach($modules as $module)
                        <option value="{{ $module }}" {{ request('modul') == $module ? 'selected' : '' }}>
                            {{ $module }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua User</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
            <div class="mt-3">
                <a href="{{ route('admin.log-aktivitas.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Log Aktivitas</h5>
            <span class="badge bg-dark"><i class="bi bi-shield-lock"></i> Log Audit Permanen (Tidak Dapat Dihapus)</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">NO</th>
                            <th width="12%">WAKTU</th>
                            <th>USER</th>
                            <th>AKTIVITAS</th>
                            <th>MODUL</th>
                            <th>KETERANGAN</th>
                            <th width="10%" class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                        <tr>
                            <td>{{ $logs->firstItem() + $index }}</td>
                            <td>
                                <small>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y') }}</small><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($log->created_at)->format('H:i:s') }}</small>
                            </td>
                            <td>
                                @if($log->user_name)
                                <strong>{{ $log->user_name }}</strong><br>
                                <small class="text-muted">{{ $log->user_email }}</small>
                                @else
                                <span class="text-muted">System</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $log->modul == 'Authentication' ? 'primary' : ($log->modul == 'Manajemen User' ? 'danger' : 'info') }}">
                                    {{ $log->aktivitas }}
                                </span>
                            </td>
                            <td><span class="badge bg-secondary">{{ $log->modul }}</span></td>
                            <td>{{ Str::limit($log->keterangan, 60) }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.log-aktivitas.show', $log->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-2">Tidak ada log aktivitas</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>

@endsection






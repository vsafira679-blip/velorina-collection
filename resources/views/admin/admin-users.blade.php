@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('subtitle', 'Kelola akun pengguna terdaftar')

@section('content')

{{-- STATS --}}
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-label">Total User</div>
        <div class="stat-value">{{ $totalUser }}</div>
        <div class="stat-note">akun terdaftar</div>
    </div>
    <div class="stat-card" style="border-left:3px solid var(--gold);">
        <div class="stat-label">User Aktif</div>
        <div class="stat-value" style="color:var(--gold);">{{ $userAktif }}</div>
        <div class="stat-note">30 hari terakhir</div>
    </div>
    <div class="stat-card" style="border-left:3px solid #b83a3a;">
        <div class="stat-label">Admin</div>
        <div class="stat-value" style="color:#b83a3a;">{{ $totalAdmin }}</div>
        <div class="stat-note">akun admin</div>
    </div>
</div>

{{-- SEARCH + FILTER --}}
<div class="card">
    <div class="card-header">
        <span>👥 Daftar User</span>
        <span style="font-size:11px;color:var(--text-sub);">{{ $users->total() }} user ditemukan</span>
    </div>
    <div class="card-body" style="padding:16px 20px;border-bottom:1px solid var(--border);">
        <form method="GET" action="{{ route('admin.users') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama atau email..."
                   style="flex:1;min-width:200px;padding:9px 14px;border:1.5px solid var(--input-border);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:12px;color:var(--text);background:var(--input-bg);outline:none;">
            <select name="role" style="padding:9px 14px;border:1.5px solid var(--input-border);border-radius:100px;font-family:'DM Sans',sans-serif;font-size:12px;color:var(--text);background:var(--input-bg);outline:none;">
                <option value="">Semua Role</option>
                <option value="user"  {{ request('role')==='user'  ? 'selected':'' }}>User</option>
                <option value="admin" {{ request('role')==='admin' ? 'selected':'' }}>Admin</option>
            </select>
            <button type="submit" class="btn-primary" style="padding:9px 20px;">Cari</button>
            @if(request('search') || request('role'))
                <a href="{{ route('admin.users') }}" class="btn-secondary" style="padding:9px 16px;">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body" style="padding:0;">
        @if($users->isEmpty())
            <div style="padding:48px;text-align:center;color:var(--text-sub);font-size:13px;">Tidak ada user ditemukan.</div>
        @else
        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Total Pesanan</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:{{ $u->role==='admin' ? 'var(--gold)' : 'var(--bg2)' }};display:flex;align-items:center;justify-content:center;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:{{ $u->role==='admin' ? 'white' : 'var(--text)' }};flex-shrink:0;">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:500;font-size:13px;">{{ $u->name }}</div>
                                <div style="font-size:10px;color:var(--text-sub);">ID #{{ $u->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:12px;">{{ $u->email }}</td>
                    <td style="font-size:12px;">{{ $u->no_hp ?? '-' }}</td>
                    <td>
                        @if($u->role === 'admin')
                            <span style="background:#fef3e7;color:#b8620a;border:1px solid #f5d096;padding:3px 10px;border-radius:100px;font-size:9px;font-weight:600;letter-spacing:.5px;">ADMIN</span>
                        @else
                            <span style="background:var(--bg2);color:var(--text-sub);border:1px solid var(--border);padding:3px 10px;border-radius:100px;font-size:9px;font-weight:500;">USER</span>
                        @endif
                    </td>
                    <td style="font-size:13px;font-weight:500;">{{ $u->pesanan_count ?? 0 }}</td>
                    <td style="font-size:11px;color:var(--text-sub);">{{ $u->created_at->format('d M Y') }}</td>
                    <td style="white-space:nowrap;">
                        {{-- Tidak bisa hapus diri sendiri atau akun admin lain --}}
                        @if($u->id !== Auth::id())
                            {{-- Toggle Role --}}
                            <form method="POST" action="{{ route('admin.users.role', $u->id) }}" style="display:inline;">
                                @csrf @method('PUT')
                                <button type="submit" class="btn-edit"
                                        title="{{ $u->role==='admin' ? 'Jadikan User' : 'Jadikan Admin' }}"
                                        onclick="return confirm('Ubah role {{ $u->name }} menjadi {{ $u->role==='admin' ? 'user' : 'admin' }}?')">
                                    {{ $u->role === 'admin' ? '↓ User' : '↑ Admin' }}
                                </button>
                            </form>
                            {{-- Hapus --}}
                            <form method="POST" action="{{ route('admin.users.hapus', $u->id) }}" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger"
                                        onclick="return confirm('Hapus akun {{ addslashes($u->name) }}? Tindakan ini tidak bisa dibatalkan.')">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <span style="font-size:11px;color:var(--text-sub);font-style:italic;">Akun kamu</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div style="padding:16px 20px;">
            {{ $users->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

@endsection

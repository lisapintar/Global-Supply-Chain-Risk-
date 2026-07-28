@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('breadcrumb', 'Admin / Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Manajemen Pengguna</h5>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td class="text-muted">{{ $u->id }}</td>
                    <td class="fw-bold">{{ $u->name }}</td>
                    <td class="text-muted">{{ $u->email }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-inline-flex gap-1">
                            @csrf @method('PATCH')
                            <select name="role" class="form-select form-select-sm" style="width:100px">
                                <option value="user" {{ $u->role === 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Save</button>
                        </form>
                    </td>
                    <td class="text-muted small">{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.delete', $u) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Hapus pengguna {{ $u->name }}?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @else
                        <span class="badge bg-info">You</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $users->links() }}</div>
</div>
@endsection


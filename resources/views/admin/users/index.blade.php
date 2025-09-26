@extends('layouts.dashboard')

@section('title', 'Users')
@section('heading', 'Manage Users')
@section('breadcrumbs') <a href="/dashboard">Dashboard</a> / Users @endsection

@section('content')
    <article class="card" style="margin-bottom:1rem;">
        <h3 style="margin-top:0;">Create User</h3>
        <form method="POST" action="{{ route('admin.users.store') }}" style="display:grid; gap:.5rem;">
            @csrf
            <div class="grid">
                <label>First name
                    <input type="text" name="first_name" required>
                </label>
                <label>Last name
                    <input type="text" name="last_name" required>
                </label>
            </div>
            <div class="grid">
                <label>Email
                    <input type="email" name="email" required>
                </label>
                <label>Phone
                    <input type="text" name="phone">
                </label>
            </div>
            <div class="grid">
                <label>Password
                    <input type="password" name="password" required>
                </label>
                <label>Role
                    <select name="role" required>
                        <option value="User">User</option>
                        <option value="Seller">Seller</option>
                        <option value="Admin">Admin</option>
                    </select>
                </label>
            </div>
            <button type="submit">Create</button>
        </form>
    </article>

    <article class="card">
        <h3 style="margin-top:0;">All Users</h3>
        <div class="grid" style="grid-template-columns: 1fr auto auto auto; gap:.5rem;">
            <strong>Name</strong>
            <strong>Email</strong>
            <strong>Role</strong>
            <span></span>
            @foreach ($users as $u)
                <div>{{ $u->name }}</div>
                <div class="muted">{{ $u->email }}</div>
                <div>
                    <form method="POST" action="{{ route('admin.users.role', $u) }}">
                        @csrf
                        <select name="role" onchange="this.form.submit()">
                            @php $current = $u->getRoleNames()->first(); @endphp
                            <option value="User" {{ $current === 'User' ? 'selected' : '' }}>User</option>
                            <option value="Seller" {{ $current === 'Seller' ? 'selected' : '' }}>Seller</option>
                            <option value="Admin" {{ $current === 'Admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </form>
                </div>
                <div style="display:flex; gap:.5rem; justify-content:flex-end;">
                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="contrast">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
        <div style="margin-top:1rem;">
            {{ $users->links() }}
        </div>
    </article>
@endsection



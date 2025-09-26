@extends('layouts.dashboard')

@section('title', 'Profile')
@section('heading', 'Your Profile')
@section('breadcrumbs')
    <a href="/dashboard">Dashboard</a> / Profile
@endsection

@section('content')
    <article class="card" style="margin-bottom:1rem;">
        <h3 style="margin-top:0;">Overview</h3>
        <div class="grid">
            <div>
                <p><strong>Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Phone:</strong> {{ $user->phone }}</p>
            </div>
        </div>
    </article>

    <div class="grid" style="align-items:start;">
        <section class="card">
            <h3 style="margin-top:0;">Update Profile</h3>
            <div id="profile-status" class="flash" style="display:none;"></div>
            <form id="profile-form" method="POST" action="/profile">
                @csrf
                <div class="grid">
                    <label>First name
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}">
                    </label>
                    <label>Last name
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}">
                    </label>
                </div>
                <label>Phone
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
                </label>
                <button type="submit">Save</button>
            </form>
        </section>

        <section class="card">
            <h3 style="margin-top:0;">Change Password</h3>
            <form method="POST" action="/password/change">
                @csrf
                <label>Old password
                    <input type="password" name="old_password" required>
                </label>
                <div class="grid">
                    <label>New password
                        <input type="password" name="new_password" required>
                    </label>
                    <label>Confirm new password
                        <input type="password" name="new_password_confirmation" required>
                    </label>
                </div>
                <button type="submit">Change Password</button>
            </form>
        </section>
    </div>
    <script>
        (function(){
            const form = document.getElementById('profile-form');
            const statusEl = document.getElementById('profile-status');
            if (!form || !statusEl) return;
            form.addEventListener('submit', async function(e){
                e.preventDefault();
                statusEl.style.display = 'none';
                const formData = new FormData(form);
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body: formData
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const msg = data.message || 'Update failed';
                        statusEl.textContent = Array.isArray(data.errors) ? data.errors.join(', ') : msg;
                        statusEl.style.borderColor = '#fecaca';
                        statusEl.style.background = '#fef2f2';
                        statusEl.style.color = '#991b1b';
                        statusEl.style.display = 'block';
                        return;
                    }
                    statusEl.textContent = data.message || 'Profile updated';
                    statusEl.style.borderColor = '#d1fae5';
                    statusEl.style.background = '#ecfdf5';
                    statusEl.style.color = '#065f46';
                    statusEl.style.display = 'block';
                } catch (err) {
                    statusEl.textContent = 'Network error. Please try again.';
                    statusEl.style.borderColor = '#fecaca';
                    statusEl.style.background = '#fef2f2';
                    statusEl.style.color = '#991b1b';
                    statusEl.style.display = 'block';
                }
            });
        })();
    </script>
@endsection

@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('breadcrumbs') Home / Dashboard @endsection

@section('content')
    <div class="grid-cards">
        <article class="card">
            <h3 style="margin-top:0;">Your Subscription</h3>
            @if(isset($subscription) && $subscription && $subscription->plan)
                <p class="muted">Plan: <strong>{{ $subscription->plan->name }}</strong> ({{ $subscription->plan->interval }})</p>
            @else
                <p class="muted">No active plan. <a href="/plans">Choose a plan</a>.</p>
            @endif
        </article>

        @role('Seller|Admin')
            <article class="card">
                <h3 style="margin-top:0;">Products</h3>
                <p class="muted">Manage your products, import/export CSV.</p>
                <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
                    <a href="{{ route('products.index') }}" role="button">View</a>
                    @can('create products')
                        <a href="{{ route('products.create') }}" role="button" class="secondary">Add</a>
                    @endcan
                    <a href="{{ route('products.export') }}" role="button" class="contrast">Export</a>
                </div>
            </article>
        @endrole

        @role('Admin')
            <article class="card">
                <h3 style="margin-top:0;">Admin</h3>
                <p class="muted">User management and roles.</p>
                <a href="{{ route('admin.users.index') }}" role="button">Manage Users</a>
            </article>
        @endrole

        <article class="card">
            <h3 style="margin-top:0;">Profile</h3>
            <p class="muted">Update your personal information and password.</p>
            <a href="{{ route('profile.show') }}" role="button">Go to Profile</a>
        </article>
    </div>
@endsection



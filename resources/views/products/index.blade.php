@extends('layouts.dashboard')

@section('title', 'Products')
@section('heading', 'Products')
@section('breadcrumbs')
    <a href="/dashboard">Dashboard</a> / Products
@endsection

@section('content')
    <div class="card" style="display:flex; align-items:center; justify-content:space-between; margin-bottom: 1rem; gap:.5rem; flex-wrap:wrap;">
        <form method="GET" action="/products" role="search" style="display:flex; gap:.5rem;">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products...">
            <button type="submit">Search</button>
        </form>
        @if (auth()->check() && (auth()->user()->hasRole('Seller') || auth()->user()->hasRole('Admin')))
            <a href="{{ route('products.create') }}" role="button">Add Product</a>
        @endif
    </div>

    @if ($products->count() === 0)
        @if (request('q'))
            <div class="empty">No products match your search "{{ request('q') }}".</div>
        @else
            <div class="empty">No products found. @if (auth()->check() && (auth()->user()->hasRole('Seller') || auth()->user()->hasRole('Admin'))) <a href="{{ route('products.create') }}">Create one</a>. @endif</div>
        @endif
    @else
        <div class="grid-cards">
            @foreach ($products as $p)
                <article class="card">
                    <h3 style="margin-top:0"><a href="{{ route('products.show', $p) }}">{{ $p->name }}</a></h3>
                    <p>
                        <strong>${{ number_format($p->price, 2) }}</strong>
                        @if ($p->special_price)
                            <span class="muted" style="text-decoration:line-through;">${{ number_format($p->special_price, 2) }}</span>
                        @endif
                    </p>
                    <p class="muted">{{ Str::limit($p->description, 100) }}</p>
                    <div style="display:flex; gap:.5rem; align-items:center; justify-content:space-between;">
                        <small class="muted">Seller #{{ $p->seller_id }}</small>
                        <div style="display:flex; gap:.5rem;">
                            <a href="{{ route('products.show', $p) }}">View</a>
                            @can('edit products')
                                <a href="{{ route('products.edit', $p) }}">Edit</a>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <nav aria-label="Pagination" style="margin-top:1rem;">
            {{ $products->links() }}
        </nav>
    @endif
@endsection

@extends('layouts.dashboard')

@section('title', 'Plans')
@section('heading', 'Choose a Plan')
@section('breadcrumbs')
    <a href="/dashboard">Dashboard</a> / Plans
@endsection

@section('content')
    <div class="grid-cards">
        @foreach ($plans as $plan)
            <article class="card">
                <h3 style="margin-top:0;">{{ $plan->name }} <span class="muted">/ {{ ucfirst($plan->interval) }}</span></h3>
                <p class="price" style="margin:.25rem 0 1rem; font-size:1.8rem; font-weight:700;">${{ number_format($plan->price, 2) }}</p>
                <p class="muted" style="margin-top:0;">
                    @if (is_null($plan->product_limit))
                        Unlimited products
                    @else
                        {{ $plan->product_limit }} products
                    @endif
                </p>
                <div style="display:flex; gap:.5rem;">
                    @if ($plan->stripe_price_id)
                        <form method="POST" action="{{ route('plans.checkout', $plan) }}">
                            @csrf
                            <button type="submit">Buy with Stripe</button>
                        </form>
                    @else
                        <span class="muted">Stripe not configured yet.</span>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endsection

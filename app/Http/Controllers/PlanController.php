<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Stripe\Checkout\Session as CheckoutSession;
use Stripe\Stripe;

class PlanController extends Controller
{
    public function listPlans()
    {
        $plans = Plan::where('is_active', true)->orderBy('name')->orderBy('interval')->get();
        if (request()->wantsJson()) {
            return response()->json($plans);
        }
        return view('plans.index', compact('plans'));
    }

    public function checkout(Request $request, Plan $plan)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = CheckoutSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price' => $plan->stripe_price_id,
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => url('/plans/checkout/success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url('/plans/checkout/cancel'),
            'client_reference_id' => (string) $request->user()->id,
            'customer_email' => $request->user()->email,
        ]);

        return response()->json(['checkout_url' => $session->url]);
    }

    public function success(Request $request)
    {
        $user = $request->user();
        $plan = Plan::where('is_active', true)->first();
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => optional($plan)->id,
            'stripe_status' => 'active',
            'starts_at' => now(),
        ]);
        return redirect('/plans');
    }

    public function cancel()
    {
        return redirect('/plans');
    }
}



<?php

namespace App\Http\Controllers;

use App\Services\RazorpayService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    // Credits granted per plan per billing cycle
    private const PLAN_CREDITS = [
        1 => 50,
        2 => 150,
    ];

    public function __construct(private RazorpayService $razorpay) {}

    public function pricing()
    {
        return view('pages.pricing');
    }

    public function create(Request $request)
    {
        $request->validate([
            'plan' => 'required|integer|in:1,2',
        ]);

        $user = auth()->user();
        $plan = (int) $request->plan;

        try {
            $subscription = $this->razorpay->createSubscription($user->id, $user->email, $plan);
            $meta         = $this->razorpay->getCheckoutMeta($subscription->id, $user->email, $user->phone ?? '');
            $meta['plan'] = $plan;

            return response()->json($meta);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function verify(Request $request)
    {
        $request->validate([
            'razorpay_payment_id'      => 'required|string',
            'razorpay_subscription_id' => 'required|string',
            'razorpay_signature'       => 'required|string',
            'plan'                     => 'required|integer|in:1,2',
        ]);

        try {
            $this->razorpay->verifyPaymentSignature(
                $request->razorpay_payment_id,
                $request->razorpay_subscription_id,
                $request->razorpay_signature
            );

            $user    = auth()->user();
            $credits = self::PLAN_CREDITS[$request->plan];

            $user->update([
                'razorpay_subscription_id' => $request->razorpay_subscription_id,
                'subscription_status'      => 'active',
                'subscription_plan'        => $request->plan,
                'review_credits'           => $user->review_credits + $credits,
                'subscription_ends_at'     => now()->addMonth(),
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment verification failed.'], 422);
        }
    }

    public function cancel(Request $request)
    {
        $user = auth()->user();

        if (!$user->razorpay_subscription_id) {
            return back()->with('error', 'No active subscription found.');
        }

        try {
            $this->razorpay->cancelSubscription($user->razorpay_subscription_id);
            $user->update(['subscription_status' => 'cancelled']);

            return back()->with('success', 'Subscription cancelled. You retain access until the end of your billing period.');
        } catch (\Exception $e) {
            return back()->with('error', 'Could not cancel subscription. Please try again.');
        }
    }

    public function webhook(Request $request)
    {
        try {
            $this->razorpay->verifyWebhookSignature(
                $request->getContent(),
                $request->header('X-Razorpay-Signature')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $event          = $request->input('event');
        $subscriptionId = $request->input('payload.subscription.entity.id');

        $user = \App\Models\User::where('razorpay_subscription_id', $subscriptionId)->first();
        if (!$user) return response()->json(['ok' => true]);

        $credits = self::PLAN_CREDITS[$user->subscription_plan ?? 1];

        match ($event) {
            'subscription.activated' => $user->update(['subscription_status' => 'active']),
            'subscription.charged'   => $user->increment('review_credits', $credits),
            'subscription.cancelled' => $user->update(['subscription_status' => 'inactive', 'review_credits' => 0]),
            'subscription.completed' => $user->update(['subscription_status' => 'inactive']),
            default                  => null,
        };

        return response()->json(['ok' => true]);
    }
}

<?php

namespace App\Services;

use Razorpay\Api\Api;

class RazorpayService
{
    private Api $api;
    private string $mode;
    private array $config;

    public function __construct()
    {
        $this->mode   = config('services.razorpay.mode', 'test');
        $this->config = config("services.razorpay.{$this->mode}");

        $this->api = new Api(
            $this->config['key_id'],
            $this->config['key_secret']
        );
    }

    public function keyId(): string
    {
        return $this->config['key_id'];
    }

    public function planId(int $plan = 1): string
    {
        return $this->config["plan_id{$plan}"];
    }

    public function createSubscription(int $userId, string $email, int $plan = 1): object
    {
        return $this->api->subscription->create([
            'plan_id'         => $this->planId($plan),
            'customer_notify' => 1,
            'total_count'     => 120,
            'notes'           => [
                'user_id' => $userId,
                'email'   => $email,
                'plan'    => $plan,
            ],
        ]);
    }

    public function cancelSubscription(string $subscriptionId): object
    {
        return $this->api->subscription->fetch($subscriptionId)->cancel([
            'cancel_at_cycle_end' => 1,
        ]);
    }

    public function verifyPaymentSignature(string $paymentId, string $subscriptionId, string $signature): void
    {
        $this->api->utility->verifyPaymentSignature([
            'razorpay_payment_id'      => $paymentId,
            'razorpay_subscription_id' => $subscriptionId,
            'razorpay_signature'       => $signature,
        ]);
    }

    public function verifyWebhookSignature(string $body, string $signature): void
    {
        $this->api->utility->verifyWebhookSignature(
            $body,
            $signature,
            $this->config['key_secret']
        );
    }

    public function getCheckoutMeta(string $subscriptionId, string $email, string $phone = ''): array
    {
        return [
            'subscription_id' => $subscriptionId,
            'key'             => $this->keyId(),
            'name'            => 'ResumeAI Pro',
            'email'           => $email,
            'contact'         => $phone,
        ];
    }
}

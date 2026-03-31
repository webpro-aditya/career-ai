<x-app-layout>
    <x-slot name="title">Upgrade to Pro</x-slot>

    <div class="max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="mb-10 text-center">
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-zinc-50 font-['Cabinet_Grotesk',sans-serif]">
                Upgrade to Pro
            </h1>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                Auto-renewing monthly credits · Cancel anytime
            </p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-sm text-green-800 dark:text-green-300">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,11 4,16"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-sm text-red-800 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- Active subscription notice --}}
        @if(auth()->user()->subscription_status === 'active')
            <div class="mb-6 flex items-center justify-between gap-4 px-5 py-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                <div class="flex items-center gap-3">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600 dark:text-green-400 shrink-0"><polyline points="20,6 9,11 4,16"/></svg>
                    <div>
                        <p class="text-sm font-semibold text-green-800 dark:text-green-300">You have an active Pro subscription (Plan {{ auth()->user()->subscription_plan ?? 1 }})</p>
                        <p class="text-xs text-green-700 dark:text-green-400 mt-0.5">{{ auth()->user()->review_credits }} credits remaining this cycle</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('subscription.cancel') }}"
                      onsubmit="return confirm('Cancel at end of billing period?')">
                    @csrf
                    <button type="submit"
                            class="text-xs font-medium px-3 py-1.5 rounded-lg border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors whitespace-nowrap">
                        Cancel Plan
                    </button>
                </form>
            </div>
        @elseif(auth()->user()->subscription_status === 'cancelled')
            <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-sm text-amber-800 dark:text-amber-300">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/></svg>
                Your subscription is cancelled but remains active until end of current billing period.
            </div>
        @endif

        {{-- Pricing Cards --}}
        @php
            $activePlan = auth()->user()->subscription_plan ?? null;
            $isActive   = auth()->user()->subscription_status === 'active';

            $plans = [
                1 => [
                    'name'     => 'Starter',
                    'price'    => '₹199',
                    'credits'  => 50,
                    'features' => [
                        '50 resume analyses per month',
                        'AI-powered ATS score & feedback',
                        'Keyword & action verb suggestions',
                        'Section-by-section improvement tips',
                        'Credits refresh every billing cycle',
                        'Cancel anytime',
                    ],
                ],
                2 => [
                    'name'     => 'Pro',
                    'price'    => '₹499',
                    'credits'  => 150,
                    'popular'  => true,
                    'features' => [
                        '150 resume analyses per month',
                        'AI-powered ATS score & feedback',
                        'Keyword & action verb suggestions',
                        'Section-by-section improvement tips',
                        'Priority analysis queue',
                        'Credits refresh every billing cycle',
                        'Cancel anytime',
                    ],
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($plans as $planId => $plan)
                @php
                    $isCurrentPlan = $isActive && $activePlan == $planId;
                @endphp

                <div class="relative rounded-2xl border overflow-hidden shadow-sm transition-all
                    {{ isset($plan['popular'])
                        ? 'border-teal-500 dark:border-teal-600'
                        : 'border-zinc-200 dark:border-zinc-700' }}
                    bg-white dark:bg-zinc-900">

                    {{-- Popular badge --}}
                    @if(isset($plan['popular']))
                        <div class="bg-teal-600 px-6 py-1.5 text-center">
                            <span class="text-xs font-semibold uppercase tracking-widest text-white">Most Popular</span>
                        </div>
                    @else
                        <div class="py-1.5"></div>
                    @endif

                    <div class="px-7 py-7">

                        {{-- Plan name --}}
                        <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-3">
                            {{ $plan['name'] }}
                        </p>

                        {{-- Price --}}
                        <div class="flex items-end gap-1 mb-1">
                            <span class="text-4xl font-bold text-zinc-900 dark:text-zinc-50">{{ $plan['price'] }}</span>
                            <span class="text-zinc-400 dark:text-zinc-500 mb-1">/month</span>
                        </div>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 mb-6">
                            {{ $plan['credits'] }} credits/month · Cancel anytime
                        </p>

                        {{-- Features --}}
                        <ul class="space-y-2.5 mb-8">
                            @foreach($plan['features'] as $feature)
                                <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                         class="{{ isset($plan['popular']) ? 'text-teal-600 dark:text-teal-400' : 'text-zinc-400 dark:text-zinc-500' }} shrink-0">
                                        <polyline points="20,6 9,11 4,16"/>
                                    </svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        {{-- CTA --}}
                        @if($isCurrentPlan)
                            <div class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-sm font-medium text-green-700 dark:text-green-400">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,11 4,16"/></svg>
                                Current Plan
                            </div>
                        @else
                            <button
                                class="rzp-button w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-medium transition-colors
                                    {{ isset($plan['popular'])
                                        ? 'bg-teal-600 hover:bg-teal-700 text-white'
                                        : 'bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-white text-white dark:text-zinc-900' }}"
                                data-plan="{{ $planId }}">
                                Subscribe — {{ $plan['price'] }}/month
                            </button>
                        @endif

                    </div>
                </div>
            @endforeach
        </div>

        <p class="mt-8 text-xs text-zinc-400 dark:text-zinc-500 text-center">
            Secured by Razorpay · 256-bit SSL encryption · Your card is never stored on our servers.
        </p>

    </div>

    @push('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.querySelectorAll('.rzp-button').forEach(btn => {
            btn.addEventListener('click', async () => {
                const plan = btn.dataset.plan;
                const originalText = btn.textContent.trim();

                btn.disabled = true;
                btn.textContent = 'Please wait…';

                try {
                    const res = await fetch('{{ route('subscription.create') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ plan })
                    });

                    const data = await res.json();

                    if (data.error) {
                        alert('Error: ' + data.error);
                        btn.disabled = false;
                        btn.textContent = originalText;
                        return;
                    }

                    const options = {
                        key:             data.key,
                        subscription_id: data.subscription_id,
                        name:            data.name,
                        description:     'Pro Plan — ₹' + (plan == 1 ? '199' : '499') + '/month',
                        prefill: {
                            email:   data.email,
                            contact: data.contact,
                        },
                        theme: { color: '#0d9488' },
                        handler: async function (response) {
                            const verify = await fetch('{{ route('subscription.verify') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    razorpay_payment_id:      response.razorpay_payment_id,
                                    razorpay_subscription_id: response.razorpay_subscription_id,
                                    razorpay_signature:       response.razorpay_signature,
                                    plan:                     plan,
                                })
                            });

                            const result = await verify.json();

                            if (result.success) {
                                window.location.href = '{{ route('dashboard') }}?subscribed=1';
                            } else {
                                alert('Payment verification failed. Please contact support.');
                                btn.disabled = false;
                                btn.textContent = originalText;
                            }
                        },
                        modal: {
                            ondismiss: function () {
                                btn.disabled = false;
                                btn.textContent = originalText;
                            }
                        }
                    };

                    const rzp = new Razorpay(options);
                    rzp.open();

                } catch (e) {
                    alert('Something went wrong. Please try again.');
                    btn.disabled = false;
                    btn.textContent = originalText;
                }
            });
        });
    </script>
    @endpush

</x-app-layout>

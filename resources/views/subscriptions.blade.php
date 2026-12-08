<x-layout>
    <section class="max-w-[1240px] mx-auto px-4 md:px-8 py-10 space-y-8">
        <header class="text-center section-shell p-6 md:p-9">
            <h1 class="text-3xl md:text-5xl font-black">Scegli il tuo piano</h1>
            <p class="text-muted mt-3 max-w-2xl mx-auto">Streaming illimitato, qualita elevata e gestione completa del tuo account. Puoi cambiare piano in qualsiasi momento.</p>

            @if (session('error'))
                <p class="mt-4 text-sm text-red-300">{{ session('error') }}</p>
            @endif
        </header>

        @if ($currentSubscription)
            <div class="section-shell p-4 text-center">
                <p class="text-sm text-gray-200">
                    Piano attivo: <strong>{{ $currentSubscription->name }}</strong>
                    @if (Auth::user()?->subscription_end)
                        | rinnovo: {{ Auth::user()->subscription_end->format('d/m/Y') }}
                    @endif
                </p>
            </div>
        @endif

        <div class="grid md:grid-cols-3 gap-5">
            @foreach ($subscriptions as $subscription)
                <article class="section-shell p-6 {{ $subscription->is_featured ? 'ring-1 ring-red-400/40' : '' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm uppercase tracking-widest text-gray-400">Piano</p>
                            <h2 class="text-2xl font-black mt-1">{{ $subscription->name }}</h2>
                        </div>
                        @if ($subscription->is_featured)
                            <span class="text-xs rounded-full bg-red-500/20 border border-red-500/40 px-2 py-1">Consigliato</span>
                        @endif
                    </div>

                    <p class="mt-4 text-4xl font-black">EUR {{ number_format($subscription->price, 2) }}</p>
                    <p class="text-sm text-muted mt-1">{{ $subscription->billing_cycle === 'yearly' ? 'per anno' : 'per mese' }}</p>

                    @php
                        $features = is_array($subscription->features)
                            ? $subscription->features
                            : json_decode($subscription->features ?? '[]', true) ?? [];
                    @endphp

                    <ul class="mt-5 space-y-2 text-sm text-gray-200">
                        @foreach ($features as $feature)
                            <li class="flex items-center gap-2"><span class="text-green-300">•</span>{{ $feature }}</li>
                        @endforeach
                        <li class="flex items-center gap-2"><span class="text-green-300">•</span>Streaming illimitato</li>
                        <li class="flex items-center gap-2"><span class="text-green-300">•</span>Profilo personale dedicato</li>
                    </ul>

                    <div class="mt-6">
                        @if ($currentSubscription && $currentSubscription->id === $subscription->id)
                            <button disabled class="w-full rounded-xl bg-white/10 border border-white/20 py-3 font-semibold text-gray-300 inline-flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7" />
                                </svg>
                                Piano attuale
                            </button>
                        @else
                            <form action="{{ route('subscriptions.subscribe') }}" method="POST">
                                @csrf
                                <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
                                <button class="w-full btn-primary inline-flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M3 7h18v10H3zM7 14h.01M11 14h3" />
                                    </svg>
                                    {{ $currentSubscription ? 'Cambia piano' : 'Abbonati ora' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layout>

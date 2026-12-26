<?php

use function Laravel\Folio\name;

name('home');

?>

<x-pub_theme::layouts.guest :title="__('Paper trading, without the noise')" :description="__((string) config('xra.description'))">
    @volt('home')
    <div>
        {{-- Una sola intestazione (h1) e un solo "come funziona": la striscia 01/02/03 ripeteva i passi del blocco
             Cms "Come funziona" qui sotto. Tolti anche l'etichetta sopra il titolo, l'alone decorativo e la barra di
             avanzamento finta del riquadro (audit UI/UX, laraxot/module_trade_fila5#235). --}}
        <section class="bg-gray-950 text-white" aria-labelledby="four-home-title">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:py-28">
                <div class="max-w-2xl">
                    <h1 id="four-home-title" class="max-w-xl text-balance text-4xl font-extrabold tracking-[-0.035em] sm:text-6xl">{{ __('Test the strategy before you risk the capital.') }}</h1>
                    <p class="mt-6 max-w-xl text-pretty text-lg leading-8 text-gray-300">{{ __((string) config('xra.description')) }}</p>
                    @guest
                        <div class="mt-9 flex flex-wrap items-center gap-3">
                            <a href="{{ url('/'.app()->getLocale().'/auth/register') }}" class="inline-flex min-h-12 items-center rounded-full bg-primary-400 px-6 text-sm font-bold text-gray-950 transition-colors hover:bg-primary-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-300">{{ __('Start with a demo') }}</a>
                            <a href="{{ url('/'.app()->getLocale().'/auth/login') }}" class="inline-flex min-h-12 items-center rounded-full px-6 text-sm font-semibold text-white ring-1 ring-white/25 ring-inset transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">{{ __('Log in') }}</a>
                        </div>
                    @endguest
                </div>
                <figure class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8" aria-labelledby="four-home-monitor">
                    <figcaption class="flex items-center justify-between gap-4 border-b border-white/10 pb-5">
                        <span id="four-home-monitor" class="text-sm font-semibold text-gray-200">{{ __('Strategy monitor') }}</span>
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/5 px-2.5 py-1 text-xs font-medium text-gray-300"><span class="size-1.5 rounded-full bg-primary-400" aria-hidden="true"></span>{{ __('Sample data') }}</span>
                    </figcaption>
                    <dl class="divide-y divide-white/10">
                        <div class="flex items-baseline justify-between gap-4 py-4"><dt class="text-sm text-gray-400">{{ __('Mode') }}</dt><dd class="text-lg font-semibold">{{ __('Paper') }}</dd></div>
                        <div class="flex items-baseline justify-between gap-4 py-4"><dt class="text-sm text-gray-400">{{ __('Risk') }}</dt><dd class="text-lg font-semibold text-primary-300">{{ __('Controlled') }}</dd></div>
                        <div class="flex items-baseline justify-between gap-4 pt-4"><dt class="text-sm text-gray-400">{{ __('Proof over prediction') }}</dt><dd class="text-lg font-semibold">{{ __('Verified loop') }}</dd></div>
                    </dl>
                </figure>
            </div>
        </section>

        <x-page side="content" slug="home" />

    </div>
    @endvolt
</x-pub_theme::layouts.guest>

<?php

use function Laravel\Folio\name;

name('home');

?>

<x-pub_theme::layouts.guest :title="__('Paper trading, without the noise').' | '.config('app.name')" :description="config('xra.description')">
    @volt('home')
    <div>
        <section class="relative overflow-hidden bg-slate-950 text-white" aria-labelledby="four-home-title">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(52,211,153,0.22),transparent_34%),radial-gradient(circle_at_10%_80%,rgba(56,189,248,0.12),transparent_28%)]" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:py-28">
                <div class="max-w-2xl">
                    <p class="mb-6 text-xs font-bold uppercase tracking-[0.24em] text-emerald-300">{{ __('Paper trading, without the noise') }}</p>
                    <h1 id="four-home-title" class="max-w-xl text-balance text-4xl font-black tracking-[-0.04em] text-white sm:text-6xl">{{ __('Test the strategy before you risk the capital.') }}</h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">{{ config('xra.description') }}</p>
                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        @guest
                            <a href="{{ url('/'.app()->getLocale().'/auth/register') }}" class="inline-flex min-h-12 items-center rounded-full bg-emerald-400 px-5 text-sm font-black text-slate-950 transition hover:-translate-y-0.5 hover:bg-emerald-300">{{ __('Start with a demo') }}</a>
                            <a href="{{ url('/'.app()->getLocale().'/auth/login') }}" class="inline-flex min-h-12 items-center rounded-full border border-white/20 px-5 text-sm font-bold text-white transition hover:border-white/50 hover:bg-white/10">{{ __('Log in') }}</a>
                        @endguest
                    </div>
                </div>
                <div class="relative" role="group" aria-label="{{ __('Platform highlights') }}">
                    <div class="rounded-[2rem] border border-white/10 bg-white/[0.06] p-6 shadow-2xl shadow-emerald-950/30 backdrop-blur">
                        <div class="flex items-center justify-between border-b border-white/10 pb-5">
                            <span class="text-sm font-semibold text-slate-300">{{ __('Strategy monitor') }}</span>
                            <span class="flex items-center gap-2 text-xs font-bold text-emerald-300"><span class="size-2 rounded-full bg-emerald-400" aria-hidden="true"></span>{{ __('Sample data') }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 py-6">
                            <div class="rounded-2xl bg-white/10 p-4"><p class="text-xs text-slate-400">{{ __('Mode') }}</p><p class="mt-2 text-xl font-black">{{ __('Paper') }}</p></div>
                            <div class="rounded-2xl bg-emerald-400 p-4 text-slate-950"><p class="text-xs text-emerald-950">{{ __('Risk') }}</p><p class="mt-2 text-xl font-black">{{ __('Controlled') }}</p></div>
                            <div class="col-span-2 rounded-2xl border border-white/10 p-4"><div class="flex items-end justify-between"><p class="text-xs text-slate-400">{{ __('Proof over prediction') }}</p><p class="text-sm font-bold text-emerald-300">{{ __('Verified loop') }}</p></div><div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10" aria-hidden="true"><div class="h-full w-3/4 rounded-full bg-emerald-400"></div></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="how-it-works" class="mx-auto grid max-w-7xl gap-6 px-5 py-20 sm:px-8 md:grid-cols-3">
            <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700 dark:text-emerald-300">01</p><h2 class="mt-3 text-2xl font-black tracking-tight text-slate-950 dark:text-white">{{ __('Connect read-only data') }}</h2><p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">{{ __('Keep the account boundary clear and the credentials safe.') }}</p></div>
            <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700 dark:text-emerald-300">02</p><h2 class="mt-3 text-2xl font-black tracking-tight text-slate-950 dark:text-white">{{ __('Run the paper loop') }}</h2><p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">{{ __('Observe signals on real prices without sending live orders.') }}</p></div>
            <div id="principles"><p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700 dark:text-emerald-300">03</p><h2 class="mt-3 text-2xl font-black tracking-tight text-slate-950 dark:text-white">{{ __('Review the evidence') }}</h2><p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">{{ __('Make decisions from a traceable record, not a lucky screenshot.') }}</p></div>
        </section>

        <x-page side="content" slug="home" />

    </div>
    @endvolt
</x-pub_theme::layouts.guest>

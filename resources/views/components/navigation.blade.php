<?php

declare(strict_types=1);

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$localizedLoginUrl = LaravelLocalization::localizeURL('/auth/login');
$localizedRegisterUrl = LaravelLocalization::localizeURL('/auth/register');
$localizedProfileUrl = LaravelLocalization::localizeURL('/profile/edit');
?>

<nav aria-label="{{ __('ui::auth.navigation.primary') }}" class="border-b border-gray-200/80 bg-white dark:border-gray-200/[15%] dark:bg-gray-900/40">
    <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" aria-label="{{ config('app.name') }}, {{ __('ui::auth.navigation.home') }}" class="flex shrink-0 items-center">
            <x-ui.logo class="block h-7 w-auto text-gray-800 fill-current dark:text-gray-200" />
        </a>

        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('home') }}" class="hidden rounded-full px-3 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-slate-200/50 hover:text-gray-900 sm:inline-flex dark:text-white/70 dark:hover:bg-gray-800/70 dark:hover:text-white">
                {{ __('ui::auth.navigation.home') }}
            </a>

            <ul class="flex items-center">
                <x-lang::language-switcher />
            </ul>

            <div class="h-[38px] w-[38px] overflow-hidden rounded-full">
                <x-ui.light-dark-switch />
            </div>

            @guest
                <a href="{{ $localizedLoginUrl }}" class="rounded-full px-3 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-slate-200/50 hover:text-gray-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 dark:text-white/70 dark:hover:bg-gray-800/70 dark:hover:text-white">
                    {{ __('ui::auth.user_dropdown.login_link') }}
                </a>
                <a href="{{ $localizedRegisterUrl }}" class="rounded-full bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    {{ __('ui::auth.user_dropdown.register_link') }}
                </a>
            @else
                @php
                    $userName = (string) (auth()->user()->name ?? auth()->user()->email ?? '');
                    $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
                @endphp
                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full px-2 py-1.5 text-sm font-medium text-gray-700 transition-colors hover:bg-slate-200/50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 dark:text-white/80 dark:hover:bg-gray-800/70">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-sm font-semibold text-white" aria-hidden="true">{{ $userInitial }}</span>
                        <span class="hidden max-w-32 truncate sm:inline">{{ $userName }}</span>
                        <span class="sr-only">{{ __('ui::auth.user_dropdown.profile') }}</span>
                    </summary>
                    <div class="absolute right-0 z-50 mt-2 w-60 rounded-xl border border-gray-200 bg-white p-2 text-sm shadow-lg dark:border-gray-700 dark:bg-gray-900">
                        <a href="{{ $localizedProfileUrl }}" class="block rounded-lg px-3 py-2 text-gray-700 hover:bg-gray-100 dark:text-white/80 dark:hover:bg-gray-800">
                            {{ __('ui::auth.user_dropdown.profile') }}
                        </a>
                        <x-ui.user-panel-links />
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-gray-700 hover:bg-gray-100 dark:text-white/80 dark:hover:bg-gray-800">
                                {{ __('ui::auth.user_dropdown.logout') }}
                            </button>
                        </form>
                    </div>
                </details>
            @endguest
        </div>
    </div>
</nav>

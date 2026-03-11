<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @livewireStyles
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky stashable class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <flux:brand href="{{ route('dashboard') }}" logo="https://fluxui.dev/img/demo/logo.svg" name="{{ config('app.name') }}" class="px-2 dark:hidden" />
        <flux:brand href="{{ route('dashboard') }}" logo="https://fluxui.dev/img/demo/dark-mode-logo.svg" name="{{ config('app.name') }}" class="px-2 hidden dark:flex" />

        <flux:navlist variant="outline">
            <flux:navlist.item icon="squares-2x2" href="{{ route('dashboard') }}" :current="request()->routeIs('dashboard')">
                Katalog Produk
            </flux:navlist.item>

            @can('admin-only')
                <flux:navlist.item icon="cube" href="{{ route('admin.products') }}" :current="request()->routeIs('admin.products')">
                    Kelola Produk
                </flux:navlist.item>
            @endcan
        </flux:navlist>

        <flux:spacer />

        <flux:navlist variant="outline">
            <flux:navlist.item icon="arrow-right-start-on-rectangle" href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Keluar
            </flux:navlist.item>
        </flux:navlist>

        <flux:separator />
        <div class="flex items-center gap-3 px-3 py-2">
            <flux:avatar size="sm" name="{{ Auth::user()->name ?? 'User' }}" />
            <div class="min-w-0">
                <p class="text-sm font-medium text-zinc-900 dark:text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">{{ Auth::user()->email ?? '' }}</p>
            </div>
        </div>
    </flux:sidebar>

    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:brand name="{{ config('app.name') }}" />

        <flux:spacer />

        <flux:avatar size="sm" name="{{ Auth::user()->name ?? 'User' }}" />
    </flux:header>

    <flux:main>
        {{ $slot }}
    </flux:main>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    @livewireScripts
    @fluxScripts
</body>

</html>
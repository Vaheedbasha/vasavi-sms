<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') &middot; {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 text-slate-800 antialiased">
@php
    $user = auth()->user();

    $stockItems = [
        ['label' => 'Stock List', 'phase' => 3],
        ['label' => 'Opening Stock', 'phase' => 3],
        ['label' => 'Inward', 'phase' => 4],
        ['label' => 'Outward', 'phase' => 4],
        ['label' => 'Returns', 'phase' => 5],
        ['label' => 'Stock Ledger', 'phase' => 5],
    ];

    $masterItems = [
        ['label' => 'Categories', 'phase' => 2],
        ['label' => 'Items', 'phase' => 2],
        ['label' => 'UOM', 'phase' => 2],
        ['label' => 'Suppliers', 'phase' => 2],
        ['label' => 'Employees', 'phase' => 2],
        ['label' => 'Departments', 'phase' => 2],
        ['label' => 'Machines', 'phase' => 2],
    ];

    $costCentreItems = [
        ['label' => 'Department view', 'phase' => 9],
        ['label' => 'Machine view', 'phase' => 9],
        ['label' => 'Item consumption', 'phase' => 9],
    ];

    $reportItems = [
        ['label' => 'Stock Balance', 'phase' => 9],
        ['label' => 'Inward / Outward', 'phase' => 9],
        ['label' => 'Returns', 'phase' => 9],
        ['label' => 'Consumption Charts', 'phase' => 9],
    ];

    $adminItems = [
        ['label' => 'Users', 'phase' => 2],
        ['label' => 'Approval Inbox', 'phase' => 2],
        ['label' => 'Reorder Settings', 'phase' => 8],
        ['label' => 'Audit Trail', 'phase' => 6],
        ['label' => 'Application Settings', 'route' => 'admin.settings', 'active' => request()->routeIs('admin.settings')],
    ];
@endphp
<div class="flex min-h-screen">
    <aside class="hidden w-64 shrink-0 flex-col bg-[#0f2742] text-slate-200 lg:flex">
        <div class="border-b border-white/10 px-5 py-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-300">Vasavi Pipes</p>
            <p class="mt-1 text-sm font-medium text-white">Stores Management</p>
        </div>

        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4 text-sm">
            <div>
                <a href="{{ route('dashboard') }}"
                   class="block rounded-md px-3 py-2 {{ request()->routeIs('dashboard') ? 'bg-white/10 font-semibold text-white' : 'hover:bg-white/5' }}">
                    Dashboard
                </a>
            </div>

            @foreach ([
                'Stock Management' => $stockItems,
                'Master Management' => $masterItems,
                'Cost Centre Management' => $costCentreItems,
                'Reports' => $reportItems,
            ] as $groupLabel => $items)
                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $groupLabel }}</p>
                    <ul class="mt-1 space-y-0.5">
                        @foreach ($items as $item)
                            <li>
                                <span class="flex items-center justify-between rounded-md px-3 py-1.5 text-slate-400"
                                      title="Available in Phase {{ $item['phase'] }}">
                                    <span>{{ $item['label'] }}</span>
                                    <span class="text-[10px] uppercase tracking-wide text-slate-500">P{{ $item['phase'] }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            @if ($user?->isAdmin())
                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-orange-300">Administration &amp; Control</p>
                    <ul class="mt-1 space-y-0.5">
                        @foreach ($adminItems as $item)
                            <li>
                                @if (! empty($item['route']))
                                    <a href="{{ route($item['route']) }}"
                                       class="block rounded-md px-3 py-1.5 {{ ! empty($item['active']) ? 'bg-white/10 font-semibold text-white' : 'hover:bg-white/5' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @else
                                    <span class="flex items-center justify-between rounded-md px-3 py-1.5 text-slate-400"
                                          title="Available in Phase {{ $item['phase'] }}">
                                        <span>{{ $item['label'] }}</span>
                                        <span class="text-[10px] uppercase tracking-wide text-slate-500">P{{ $item['phase'] }}</span>
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </nav>

        <div class="border-t border-white/10 px-5 py-3 text-xs text-slate-400">
            FY {{ app(\App\Services\DocumentNumberService::class)->financialYear(now()) }}
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-5 py-3">
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-[#0f2742]">{{ config('app.name') }}</p>
                <p class="text-xs text-slate-500">
                    {{ \App\Support\DateFormat::format(now(), app(\App\Services\SettingsService::class)->get('date_format')) }}
                    &middot; {{ config('app.timezone') }}
                </p>
            </div>

            @auth
                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->role->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">
                            Sign out
                        </button>
                    </form>
                </div>
            @endauth
        </header>

        <main class="flex-1 px-5 py-6">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>

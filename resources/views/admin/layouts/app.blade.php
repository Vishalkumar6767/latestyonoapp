<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; {{ config('app.name') }} Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:'#eef2ff',100:'#e0e7ff',500:'#6366f1',
                            600:'#4f46e5',700:'#4338ca',900:'#312e81'
                        }
                    }
                }
            }
        }
    </script>
    <style>[x-cloak]{display:none}</style>
</head>
<body class="h-full text-slate-700 antialiased">
<div class="min-h-full lg:flex">

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-brand-900 text-indigo-100">
        <div class="h-16 flex items-center gap-2 px-6 border-b border-white/10">
            <div class="h-9 w-9 rounded-lg bg-brand-500 flex items-center justify-center font-bold text-white">Y</div>
            <span class="text-lg font-semibold text-white">{{ config('app.name') }}</span>
        </div>

        <nav class="flex-1 px-3 py-6 space-y-1">
            @php
                $nav = [
                    ['route' => 'admin.dashboard',  'label' => 'Dashboard',    'active' => request()->routeIs('admin.dashboard')],
                    ['route' => 'admin.apps.index', 'label' => 'App Listings', 'active' => request()->routeIs('admin.apps.*')],
                ];
            @endphp
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                          {{ $item['active'] ? 'bg-brand-600 text-white shadow' : 'text-indigo-200 hover:bg-white/10 hover:text-white' }}">
                    <span class="h-2 w-2 rounded-full {{ $item['active'] ? 'bg-white' : 'bg-indigo-400' }}"></span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="px-3 py-4 border-t border-white/10">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-lg px-3 py-2.5 text-sm font-medium text-indigo-200 hover:bg-white/10 hover:text-white text-left">
                    &larr; Sign out
                </button>
            </form>
        </div>
    </aside>

    {{-- ===================== MAIN ===================== --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Topbar --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-10">
            <div>
                <h1 class="text-lg font-semibold text-slate-900">@yield('heading', 'Dashboard')</h1>
                <p class="text-xs text-slate-400">@yield('subheading', 'Affiliate App Directory control panel')</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-sm text-slate-500">{{ optional(auth()->user())->name ?? 'Administrator' }}</span>
                <div class="h-9 w-9 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-semibold">
                    {{ strtoupper(substr(optional(auth()->user())->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-8">
            {{-- Flash messages --}}
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>

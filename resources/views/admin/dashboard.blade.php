@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Overview of your affiliate app directory')

@section('content')
    @php
        $cards = [
            ['label' => 'Total Apps',     'value' => $stats['total'],    'accent' => 'bg-indigo-500'],
            ['label' => 'Active',         'value' => $stats['active'],   'accent' => 'bg-emerald-500'],
            ['label' => 'Hot / Featured', 'value' => $stats['hot'],      'accent' => 'bg-amber-500'],
            ['label' => 'Inactive',       'value' => $stats['inactive'], 'accent' => 'bg-rose-500'],
        ];
    @endphp

    {{-- Analytics cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach ($cards as $card)
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                    <span class="h-9 w-9 rounded-lg {{ $card['accent'] }} opacity-90"></span>
                </div>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($card['value']) }}</p>
            </div>
        @endforeach
    </div>

    {{-- Recent listings --}}
    <div class="mt-8 bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-900">Recently Added</h2>
            <a href="{{ route('admin.apps.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">View all &rarr;</a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($recentApps as $app)
                <div class="flex items-center gap-4 px-6 py-4">
                    <img src="{{ $app->logo_url ?? 'https://placehold.co/48x48/eef2ff/6366f1?text=' . urlencode(substr($app->title,0,1)) }}"
                         alt="" class="h-11 w-11 rounded-lg object-cover bg-slate-100">
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-slate-900 truncate">{{ $app->title }}</p>
                        <p class="text-xs text-slate-400">Bonus ₹{{ $app->signup_bonus }} &middot; ⭐ {{ $app->rating }}</p>
                    </div>
                    @if ($app->is_hot)
                        <span class="rounded-full bg-amber-100 text-amber-700 px-2.5 py-0.5 text-xs font-medium">Hot</span>
                    @endif
                    <a href="{{ route('admin.apps.edit', $app->id) }}" class="text-sm text-indigo-600 hover:text-indigo-700">Edit</a>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">No applications yet.</div>
            @endforelse
        </div>
    </div>
@endsection

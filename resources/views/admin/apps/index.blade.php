@extends('admin.layouts.app')

@section('title', 'App Listings')
@section('heading', 'App Listings')
@section('subheading', 'Manage all promotable applications')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">{{ $apps->total() }} application(s) total</p>
        <a href="{{ route('admin.apps.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 shadow transition">
            + Add Application
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="px-6 py-3">Application</th>
                        <th class="px-6 py-3">Bonus</th>
                        <th class="px-6 py-3">Min. Withdrawal</th>
                        <th class="px-6 py-3">Rating</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($apps as $app)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $app->logo_url ?? 'https://placehold.co/44x44/eef2ff/6366f1?text=' . urlencode(substr($app->title,0,1)) }}"
                                         alt="" class="h-11 w-11 rounded-lg object-cover bg-slate-100 border border-slate-200">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $app->title }}</p>
                                        <p class="text-xs text-slate-400">{{ $app->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">₹{{ $app->signup_bonus }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">₹{{ $app->min_withdrawal }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">⭐ {{ $app->rating }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @if ($app->is_hot)
                                        <span class="rounded-full bg-amber-100 text-amber-700 px-2.5 py-0.5 text-xs font-medium">Hot</span>
                                    @endif
                                    @if ($app->is_active)
                                        <span class="rounded-full bg-emerald-100 text-emerald-700 px-2.5 py-0.5 text-xs font-medium">Active</span>
                                    @else
                                        <span class="rounded-full bg-slate-200 text-slate-600 px-2.5 py-0.5 text-xs font-medium">Inactive</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.apps.edit', $app->id) }}"
                                       class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.apps.destroy', $app->id) }}"
                                          onsubmit="return confirm('Delete “{{ addslashes($app->title) }}”? This also removes its logo.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <p class="text-slate-400 text-sm">No applications yet.</p>
                                <a href="{{ route('admin.apps.create') }}" class="mt-3 inline-block text-sm font-medium text-indigo-600 hover:text-indigo-700">Create your first listing &rarr;</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($apps->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $apps->links() }}
            </div>
        @endif
    </div>
@endsection

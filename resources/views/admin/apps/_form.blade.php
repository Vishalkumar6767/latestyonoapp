{{--
    Shared create/update form.
    Expects:
      $app    (App\Models\AppListing|null)  – null on create
      $action (string)                       – form action URL
      $method (string)                       – 'POST' or 'PUT'
--}}
@php $app = $app ?? null; @endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <p class="font-medium mb-1">Please fix the following:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Left: core details --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-semibold text-slate-900">Application Details</h3>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required value="{{ old('title', $app->title ?? '') }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                           placeholder="e.g. Yono Earn App">
                    @if ($app?->slug)
                        <p class="mt-1 text-xs text-slate-400">Slug: <code>{{ $app->slug }}</code> (auto-generated)</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Download URL <span class="text-rose-500">*</span></label>
                    <input type="url" name="download_url" required value="{{ old('download_url', $app->download_url ?? '') }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                           placeholder="https://...">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Signup Bonus (₹)</label>
                        <input type="number" step="0.01" min="0" name="signup_bonus"
                               value="{{ old('signup_bonus', $app->signup_bonus ?? '0.00') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Min. Withdrawal (₹)</label>
                        <input type="number" step="0.01" min="0" name="min_withdrawal"
                               value="{{ old('min_withdrawal', $app->min_withdrawal ?? '100.00') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Rating (0–5)</label>
                        <input type="number" step="0.01" min="0" max="5" name="rating"
                               value="{{ old('rating', $app->rating ?? '4.50') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Download Count (display)</label>
                    <input type="text" name="download_count" value="{{ old('download_count', $app->download_count ?? '10K') }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                           placeholder="e.g. 10K, 1M+">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Review Text</label>
                    <textarea name="review_text" rows="5"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                              placeholder="Detailed review / description...">{{ old('review_text', $app->review_text ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Right: media + flags --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h3 class="font-semibold text-slate-900">Logo</h3>

                <div class="flex flex-col items-center gap-4">
                    <img id="logoPreview"
                         src="{{ $app?->logo_url ?? 'https://placehold.co/120x120/eef2ff/6366f1?text=Logo' }}"
                         alt="Logo preview"
                         class="h-28 w-28 rounded-2xl object-cover border border-slate-200 bg-slate-50">

                    <label class="w-full">
                        <span class="block text-sm font-medium text-slate-700 mb-1">Upload (JPEG/PNG/JPG/WEBP, ≤2MB)</span>
                        <input type="file" id="logoInput" name="logo" accept=".jpeg,.jpg,.png,.webp,image/*"
                               class="block w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                    </label>
                    @if ($app?->logo_path)
                        <p class="text-xs text-slate-400 self-start">Leave empty to keep the current logo.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h3 class="font-semibold text-slate-900">Visibility</h3>

                <label class="flex items-center justify-between gap-3 cursor-pointer">
                    <span class="text-sm text-slate-700">Mark as Hot 🔥</span>
                    <input type="checkbox" name="is_hot" value="1" @checked(old('is_hot', $app->is_hot ?? false))
                           class="h-5 w-5 rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                </label>

                <label class="flex items-center justify-between gap-3 cursor-pointer">
                    <span class="text-sm text-slate-700">Active (visible in API)</span>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $app->is_active ?? true))
                           class="h-5 w-5 rounded border-slate-300 text-emerald-500 focus:ring-emerald-500">
                </label>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="flex-1 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 shadow transition">
                    {{ $app ? 'Update Application' : 'Create Application' }}
                </button>
                <a href="{{ route('admin.apps.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    // Vanilla JS real-time logo preview before submitting the payload.
    (function () {
        const input = document.getElementById('logoInput');
        const preview = document.getElementById('logoPreview');
        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Please choose a valid image file.');
                this.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('The logo must be 2MB or smaller.');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = e => { preview.src = e.target.result; };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endpush

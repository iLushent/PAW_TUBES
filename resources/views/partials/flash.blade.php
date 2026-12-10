@if (session('success'))
    <div data-flash class="mb-5 flex items-start gap-3 rounded-xl border border-jade-200 border-l-4 border-l-jade-600 bg-jade-50 px-4 py-3 text-sm text-jade-800" role="status">
        <svg class="mt-0.5 h-4 w-4 shrink-0 text-jade-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if (session('error'))
    <div data-flash class="mb-5 flex items-start gap-3 rounded-xl border border-ruby-200 border-l-4 border-l-ruby-600 bg-ruby-50 px-4 py-3 text-sm text-ruby-700" role="alert">
        <svg class="mt-0.5 h-4 w-4 shrink-0 text-ruby-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
@endif

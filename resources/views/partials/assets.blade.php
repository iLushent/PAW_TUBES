{{-- Pakai hasil build Vite bila ada. Jika belum (npm belum jalan), pakai Tailwind via CDN sebagai cadangan. --}}
@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        {!! preg_replace('/^\s*@(import|source)\b[^\n]*\n/m', '', file_get_contents(resource_path('css/app.css'))) !!}
    </style>
    <script>{!! file_get_contents(resource_path('js/app.js')) !!}</script>
@endif

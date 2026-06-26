<!doctype html>
<html class="h-full" lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        // force light
        document.documentElement.classList.remove('dark');
        document.documentElement.setAttribute('data-theme', 'light'); // harmless if unused
        try { localStorage.setItem('theme', 'light'); } catch (e) {}
    </script>


    <meta name="viewport" content="width=device-width,initial-scale=1">
    @vite(['resources/css/app.css','resources/js/app.js'])
    @inertiaHead
    @routes
</head>
<body class="h-full antialiased bg-white text-gray-900">
@inertia
{{-- resources/views/app.blade.php (or your root blade) --}}

<script>
    window.__me = {!! \Illuminate\Support\Js::from(optional(Auth::user())->only([
      'id','name','email','is_owner','role','avatar_url'
    ])) !!};
</script>

</body>
</html>

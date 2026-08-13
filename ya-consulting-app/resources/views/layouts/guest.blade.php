{{-- 
    ==============================================================================
    LAYOUT DES PAGES NON-AUTHENTIFIÉES (GUEST LAYOUT) — YA CONSULTING
    ==============================================================================
    Layout spécifique utilisé pour la page de connexion, la réinitialisation de mot
    de passe et l'enregistrement des espaces clients.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="YA CONSULTING — Logiciel de gestion et suivi de la rentabilité des projets">

    <title>{{ $title ?? 'Connexion' }} — YA CONSULTING</title>
    <link rel="icon" href="/images/favicon-ya.png" type="image/png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<body class="h-full font-sans antialiased text-slate-900 selection:bg-sky-500 selection:text-white">
    @if(($fullWidth ?? false) || ($isFullWidth ?? false) || ($full_width ?? false) || 
        (isset($attributes) && ($attributes->get('fullWidth') || $attributes->get('full-width'))))
        {{ $slot }}
    @else
        <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8
                    bg-gradient-to-br from-slate-900 via-[#1e3a8a] to-slate-950 relative overflow-hidden">
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl
                        pointer-events-none"></div>
            <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-sky-600/20 rounded-full blur-3xl
                        pointer-events-none"></div>

            <div class="sm:mx-auto sm:w-full sm:max-w-md text-center z-10 mb-6">
                <a href="/" class="inline-flex items-center justify-center group">
                    <img src="/images/logo.svg" alt="YA CONSULTING GEST-PRO" class="h-14 w-auto max-w-[280px]">
                </a>
            </div>

            <div class="sm:mx-auto sm:w-full sm:max-w-md z-10">
                <div class="bg-white/95 backdrop-blur-xl border border-slate-200/80 shadow-2xl rounded-2xl
                            p-8 text-slate-900">
                    {{ $slot ?? $content ?? '' }}
                    @yield('content')
                </div>
            </div>

            <p class="mt-8 text-center text-xs text-slate-300 z-10">
                &copy; {{ date('Y') }} YA CONSULTING. Tous droits réservés.
            </p>
        </div>
    @endif
</body>
</html>

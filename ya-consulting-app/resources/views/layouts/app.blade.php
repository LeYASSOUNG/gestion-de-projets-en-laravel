{{-- 
    ==============================================================================
    LAYOUT PRINCIPAL — YA CONSULTING GEST-PRO
    ==============================================================================
    Structure maître de l'application web. 
    Comprend :
    - La navigation latérale rétractable (Sidebar avec rôles Spatie)
    - La barre supérieure (Header, Notifications de dépassement de budget >80%)
    - Le menu profil utilisateur et déconnexion
    - Les notifications Toasts éphémères (Flash session success/error)
    - L'injection dynamique du contenu de page via {{ $slot }} ou @yield('content')
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="YA CONSULTING — Logiciel de gestion et suivi de la rentabilité des projets">

    <title>{{ $title ?? 'Tableau de bord' }} — YA CONSULTING</title>
    <link rel="icon" href="/images/favicon-ya.png" type="image/png">

    <!-- Typographie Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Assets Vite (CSS & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-slate-50 selection:bg-indigo-600 selection:text-white"
      x-data="{ 
          sidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('sidebar_collapsed') === 'true',
          isDesktop: window.innerWidth >= 1024,
          init() {
              window.addEventListener('resize', () => {
                  this.isDesktop = window.innerWidth >= 1024;
              });
          },
          isCollapsed() {
              return this.isDesktop && this.sidebarCollapsed;
          },
          toggleCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('sidebar_collapsed', this.sidebarCollapsed);
          }
      }">

    <div class="min-h-screen lg:h-screen flex flex-col lg:flex-row bg-slate-50 overflow-hidden">


        <!-- Mobile Sidebar Overlay Backdrop -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"
             style="display: none;"></div>

        <!-- Sidebar Navigation Component (Corporate Sky Blue Collapsible) -->
        <aside :class="[
                   sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                   isCollapsed() ? 'lg:w-24' : 'lg:w-72'
               ]"
               class="fixed inset-y-0 left-0 z-50 w-72 h-full lg:h-screen bg-[#075985]
                      border-r border-sky-800/80 transition-all duration-300 ease-in-out
                      lg:static lg:translate-x-0 flex flex-col justify-between shadow-xl flex-shrink-0">
            
            <div class="flex-1 flex flex-col min-h-0">
                <!-- Brand Header -->
                <div :class="isCollapsed() ? 'justify-center px-2' : 'justify-between px-5'"
                     class="h-20 flex items-center border-b border-sky-600/40 bg-[#0369a1]
                            flex-shrink-0 transition-all duration-300">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 group min-w-0">
                        <img x-show="!isCollapsed()" src="/images/logo.svg" alt="YA CONSULTING GEST-PRO"
                             class="h-10 w-auto max-w-[210px] object-contain transition-all drop-shadow-sm">
                        <img x-show="isCollapsed()" src="/images/logo-icon.svg" alt="YA"
                             class="h-10 w-10 object-contain transition-all drop-shadow-sm"
                             style="display: none;">
                    </a>

                    <!-- Toggle Collapse Button (Desktop Sidebar Top) -->
                    <button @click="toggleCollapse()" 
                            x-show="!isCollapsed()"
                            class="hidden lg:flex items-center justify-center p-2 rounded-xl text-sky-100/90
                                   hover:text-white hover:bg-sky-600/60 transition-colors focus:outline-none
                                   flex-shrink-0"
                            title="Réduire le menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                    </button>

                    <!-- Mobile Drawer Close Button -->
                    <button @click="sidebarOpen = false" 
                            class="lg:hidden p-2 rounded-xl text-sky-100/90 hover:text-white
                                   hover:bg-sky-600/60 transition-colors focus:outline-none flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links (Scrollable if tall) -->
                <nav class="px-3 py-6 space-y-1.5 overflow-y-auto flex-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                       :title="isCollapsed() ? 'Tableau de bord' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('dashboard')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0
                                     01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0
                                     001 1m-6 0h6"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Tableau de bord</span>
                    </a>

                    <!-- Projets -->
                    <a href="{{ route('projects.index') }}" 
                       :title="isCollapsed() ? 'Gestion des Projets' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('projects.*')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2
                                     m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012
                                     2v2M7 7h10"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Gestion des Projets</span>
                    </a>

                    @role('admin|chef_projet|collaborateur')
                    <!-- Dépenses -->
                    <a href="{{ route('expenses.index') }}" 
                       :title="isCollapsed() ? 'Suivi des Dépenses' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('expenses.*')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11
                                     0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1
                                     M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Suivi des Dépenses</span>
                    </a>

                    <!-- Clients -->
                    <a href="{{ route('clients.index') }}" 
                       :title="isCollapsed() ? 'Gestion Clients' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('clients.*')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857
                                     M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002
                                     5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0
                                     014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Gestion Clients</span>
                    </a>
                    @endrole

                    @role('admin|chef_projet')
                    <!-- Rapports Mensuels -->
                    <a href="{{ route('reports.index') }}" 
                       :title="isCollapsed() ? 'Rapports Mensuels' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('reports.*')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0
                                     01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Rapports Mensuels</span>
                    </a>
                    @endrole

                    @role('admin')
                    <div class="pt-5 pb-1.5">
                        <p x-show="!isCollapsed()"
                           class="px-3.5 text-[11px] font-extrabold uppercase tracking-widest
                                  text-sky-200/80">
                            Administration
                        </p>
                        <div x-show="isCollapsed()" class="my-2 border-t border-sky-600/40"></div>
                    </div>

                    <!-- Utilisateurs -->
                    <a href="{{ route('users.index') }}" 
                       :title="isCollapsed() ? 'Utilisateurs &amp; Rôles' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('users.*')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0
                                     00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Utilisateurs &amp; Rôles</span>
                    </a>

                    <!-- Catégories -->
                    <a href="{{ route('categories.index') }}" 
                       :title="isCollapsed() ? 'Catégories Dépenses' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('categories.*')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0
                                     01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Catégories Dépenses</span>
                    </a>

                    <!-- Journal d'audit -->
                    <a href="{{ route('activity-logs.index') }}" 
                       :title="isCollapsed() ? 'Journal d\'Audit' : ''"
                       :class="isCollapsed() ? 'justify-center px-2 py-3' : 'space-x-3.5 px-3.5 py-3'"
                       class="flex items-center rounded-xl text-[15px] font-bold transition-all duration-200
                              {{ request()->routeIs('activity-logs.*')
                                 ? 'bg-[#d4b154]/25 text-[#d4b154] border border-[#d4b154]/50 shadow-sm'
                                 : 'text-sky-100/95 hover:text-white hover:bg-sky-600/50' }}">
                        <svg class="w-6 h-6 text-current flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9
                                     5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3
                                     m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span x-show="!isCollapsed()" class="truncate">Journal d'Audit</span>
                    </a>
                    @endrole
                </nav>
            </div>
        </aside>

        <!-- Main Content Wrapper (Fixed Full Height Column) -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden bg-slate-50">
            
            <!-- Top Navbar Header (Fixed Top Header - Enhanced Thickness & High Legibility) -->
            <header class="h-20 flex-shrink-0 bg-white border-b-2 border-slate-200/90 px-4 sm:px-8
                           flex items-center justify-between z-30 shadow-xs">
                <div class="flex items-center space-x-3.5">
                    <!-- Mobile Hamburger -->
                    <button @click="sidebarOpen = true"
                            class="lg:hidden p-2.5 rounded-xl text-slate-700 hover:text-slate-900
                                   hover:bg-slate-100 focus:outline-none transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <!-- Desktop Expand Toggle Button (only when collapsed) -->
                    <button @click="toggleCollapse()" 
                            x-show="isCollapsed()"
                            class="hidden lg:flex items-center justify-center p-2.5 rounded-xl bg-sky-50
                                   text-sky-800 border border-sky-200/80 hover:bg-sky-100 hover:text-sky-900
                                   transition-colors focus:outline-none shadow-2xs"
                            title="Déplier le menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight drop-shadow-3xs">
                        {{ $header ?? $title ?? 'YA CONSULTING' }}
                    </h2>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Notifications Dropdown (Alpine.js) -->
                    @php
                        /** @var \App\Models\User|null $user */
                        $user = Auth::user();
                        $unreadNotifs = [];
                        if ($user) {
                            $projectsQuery = \App\Models\Project::where('status', '!=', 'termine');
                            if ($user->hasRole('chef_projet')) {
                                $projectsQuery->where('created_by', $user->id);
                            }
                            foreach ($projectsQuery->get() as $p) {
                                if ($p->total_expenses > $p->budget) {
                                    $unreadNotifs[] = [
                                        'id' => 'budget-' . $p->id,
                                        'type' => 'danger',
                                        'title' => 'Dépassement de budget',
                                        'message' => "Le projet {$p->name} a dépassé son budget.",
                                        'link' => route('projects.show', $p->id)
                                    ];
                                }
                            }
                        }
                    @endphp

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="relative p-2.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100
                                       rounded-xl transition-colors focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0
                                         00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0
                                         .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if(count($unreadNotifs) > 0)
                                <span class="absolute top-2 right-2 w-3 h-3 bg-rose-600 rounded-full
                                             ring-2 ring-white animate-pulse"></span>
                            @endif
                        </button>

                        <!-- Dropdown panel -->
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-80 bg-white border border-slate-200 rounded-2xl
                                    shadow-xl py-2 z-50 divide-y divide-slate-100"
                             style="display: none;">
                            <div class="px-4 py-2.5 flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900 uppercase tracking-wider">
                                    Notifications
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold
                                             bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ count($unreadNotifs) }}
                                </span>
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse($unreadNotifs as $notif)
                                    <a href="{{ $notif['link'] }}"
                                       class="block px-4 py-3 hover:bg-slate-50 transition-colors">
                                        <p class="text-xs font-bold text-rose-600">{{ $notif['title'] }}</p>
                                        <p class="text-xs text-slate-600 mt-0.5">{{ $notif['message'] }}</p>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs font-semibold text-slate-400">
                                        Aucune notification non lue.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- User Profile & Role Info (Top Horizontal Navbar - High Legibility) -->
                    <div class="flex items-center gap-4 pl-4 border-l-2 border-slate-200/80">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 group hover:opacity-90 transition-opacity"
                           title="Mon Profil">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#DFB122] to-[#b89539]
                                        flex items-center justify-center text-white font-extrabold text-lg
                                        flex-shrink-0 shadow-sm border border-amber-300/50">
                                {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="hidden sm:flex flex-col justify-center text-left min-w-0">
                                <p class="text-sm font-extrabold text-slate-900 group-hover:text-amber-700
                                          transition-colors truncate max-w-[180px] tracking-tight
                                          leading-none mb-1.5">
                                    {{ $user?->name ?? 'Utilisateur' }}
                                </p>
                                <div>
                                    <span class="inline-flex items-center text-[10px] font-bold text-amber-900
                                                 bg-amber-100/80 border border-amber-200/80 px-2 py-0.5
                                                 rounded uppercase tracking-wider">
                                        {{ $user?->getRoleNames()->first() ?? 'Rôle' }}
                                    </span>
                                </div>
                            </div>
                        </a>

                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                            @csrf
                            <button type="submit" title="Déconnexion"
                                    class="p-2.5 text-slate-500 hover:text-rose-700 hover:bg-rose-100/70
                                           rounded-xl transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7
                                             a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Flash Session Toasts (Floating) -->
            <div class="fixed top-24 right-8 z-50 flex flex-col space-y-3">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-8"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 translate-x-8"
                         class="flex items-center justify-between bg-emerald-50 border-l-4 border-emerald-500
                                text-emerald-800 px-4 py-4 rounded-xl shadow-lg min-w-[300px]">
                        <div class="flex items-center space-x-3 text-sm font-bold">
                            <svg class="w-6 h-6 text-emerald-600 flex-shrink-0" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button @click="show = false"
                                class="text-emerald-600 hover:text-emerald-800 focus:outline-none ml-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-8"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 translate-x-8"
                         class="flex items-center justify-between bg-rose-50 border-l-4 border-rose-500
                                text-rose-800 px-4 py-4 rounded-xl shadow-lg min-w-[300px]">
                        <div class="flex items-center space-x-3 text-sm font-bold">
                            <svg class="w-6 h-6 text-rose-600 flex-shrink-0" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button @click="show = false"
                                class="text-rose-600 hover:text-rose-800 focus:outline-none ml-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 space-y-6">

                <!-- Page Content View Injection -->
                {{ $slot ?? $content ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

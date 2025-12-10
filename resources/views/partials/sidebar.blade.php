@auth
<aside class="w-64 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 flex-shrink-0 flex flex-col h-screen sticky top-0">
    <div class="flex flex-col h-full">
        <!-- Logo / Brand -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-white text-2xl">business</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white truncate">Gestion Visites</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->name }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'bg-primary text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-medium">Tableau de Bord</span>
            </a>

            <!-- Enregistrement Visites -->
            <a href="{{ route('enregistrement-visites') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('enregistrement-visites') ? 'bg-primary text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                <span class="material-symbols-outlined">add_circle</span>
                <span class="font-medium">Nouvelle Visite</span>
            </a>

            <!-- Historique Visites -->
            <a href="{{ route('historique-visites') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('historique-visites') || request()->routeIs('visites.*') ? 'bg-primary text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                <span class="material-symbols-outlined">history</span>
                <span class="font-medium">Historique</span>
            </a>

            <!-- Gestion Clients (Manager & Admin uniquement) -->
            @if(Auth::user()->hasAnyRole(['admin', 'manager']))
                <a href="{{ route('gestion-clients') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('gestion-clients') || request()->routeIs('clients.*') ? 'bg-primary text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <span class="material-symbols-outlined">group</span>
                    <span class="font-medium">Clients</span>
                </a>
            @endif

            <div class="my-2 border-t border-gray-200 dark:border-gray-800"></div>

            <!-- Gestion Rôles (Admin uniquement) -->
            @if(Auth::user()->isAdmin())
                <a href="{{ route('gestion-roles') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('gestion-roles') || request()->routeIs('users.*') ? 'bg-primary text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <span class="material-symbols-outlined">admin_panel_settings</span>
                    <span class="font-medium">Gestion Rôles</span>
                </a>
            @endif

            <!-- Badge de rôle -->
            <div class="mt-4 mx-4 p-3 bg-gray-100 dark:bg-gray-800 rounded-lg">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-600 dark:text-gray-400 text-sm">badge</span>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Votre rôle</p>
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ Auth::user()->role_name }}</p>
                    </div>
                </div>
            </div>
        </nav>

        <!-- User Profile & Settings -->
        <div class="p-4 border-t border-gray-200 dark:border-gray-800 space-y-2">
            <!-- Dark Mode Toggle -->
            <button onclick="toggleDarkMode()" 
                    class="flex items-center gap-3 px-4 py-3 rounded-lg w-full text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                <span class="material-symbols-outlined">dark_mode</span>
                <span class="font-medium">Mode Sombre</span>
            </button>

            <!-- User Profile Link -->
            <a href="#" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg w-full text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                <span class="material-symbols-outlined">account_circle</span>
                <span class="font-medium">Mon Profil</span>
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="flex items-center gap-3 px-4 py-3 rounded-lg w-full text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-medium">Déconnexion</span>
                </button>
            </form>
        </div>
    </div>
</aside>
@endauth
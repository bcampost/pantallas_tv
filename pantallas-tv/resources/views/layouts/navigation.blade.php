<nav x-data="{ open: false }" class="ui-topbar">
    <div class="ui-container">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-oxford-950 text-white grid place-items-center shadow-soft">
                        <span class="text-sm font-bold">TV</span>
                    </div>
                    <div class="hidden sm:block">
                        <div class="text-sm font-semibold text-oxford-950 leading-none">{{ config('app.name', 'PantallasTV') }}</div>
                        <div class="text-xs text-mist-500 leading-none mt-0.5">Admin</div>
                    </div>
                </a>

                <div class="hidden sm:flex items-center gap-2">
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl px-3 py-2 text-sm font-semibold transition
                              {{ request()->routeIs('dashboard') ? 'bg-mist-100 text-oxford-950' : 'text-mist-700 hover:bg-mist-100 hover:text-oxford-950' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.branches.index') }}"
                       class="rounded-xl px-3 py-2 text-sm font-semibold transition
                              {{ request()->routeIs('admin.branches.*') ? 'bg-mist-100 text-oxford-950' : 'text-mist-700 hover:bg-mist-100 hover:text-oxford-950' }}">
                        Sucursales
                    </a>

                    <a href="{{ route('admin.videos.index') }}"
                       class="rounded-xl px-3 py-2 text-sm font-semibold transition
                              {{ request()->routeIs('admin.videos.*') ? 'bg-mist-100 text-oxford-950' : 'text-mist-700 hover:bg-mist-100 hover:text-oxford-950' }}">
                        Videos
                    </a>

                    <a href="{{ route('admin.events.index') }}"
                       class="rounded-xl px-3 py-2 text-sm font-semibold transition
                              {{ request()->routeIs('admin.events.*') ? 'bg-mist-100 text-oxford-950' : 'text-mist-700 hover:bg-mist-100 hover:text-oxford-950' }}">
                        Eventos
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-3">
                <div class="text-right">
                    <div class="text-sm font-semibold text-oxford-950">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-mist-500">{{ Auth::user()->email }}</div>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="ui-btn-secondary px-3 py-2">
                            <span class="text-sm">Cuenta</span>
                            <svg class="h-4 w-4 opacity-80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Cerrar sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="sm:hidden">
                <button @click="open = !open" class="ui-btn-ghost p-2">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden border-t border-mist-200/70 bg-white/80 backdrop-blur-xl">
        <div class="ui-container py-3 flex flex-col gap-1">
            <a href="{{ route('dashboard') }}" class="ui-btn-secondary justify-start">Dashboard</a>
            <a href="{{ route('admin.branches.index') }}" class="ui-btn-secondary justify-start">Sucursales</a>
            <a href="{{ route('admin.videos.index') }}" class="ui-btn-secondary justify-start">Videos</a>
            <a href="{{ route('admin.events.index') }}" class="ui-btn-secondary justify-start">Eventos</a>

            <div class="ui-divider my-2"></div>

            <a href="{{ route('profile.edit') }}" class="ui-btn-ghost justify-start">Perfil</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="ui-btn-danger w-full justify-start" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>

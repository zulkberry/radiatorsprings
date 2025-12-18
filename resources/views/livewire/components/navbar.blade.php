<div>
    {{-- NAVBAR mobile only --}}
    <x-nav sticky class="lg:hidden">
        <x-slot:brand>
            <a href="/">
                <img src="{{ asset('logo/LOGO RSI.png') }}" class="h-4" alt="logo" loading="lazy">
            </a>
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden me-2">
                <x-heroicon-o-bars-3 class="w-5 h-5" />
            </label>
        </x-slot:actions>
    </x-nav>

    {{-- <nav class="bg-base-100 shadow-xl hidden lg:block fixed top-0 left-0 w-full z-50" style="">
        <div class="flex items-center md:justify-between justify-center py-2 px-4">
            <div class="flex flex-shrink-0 items-center">
                <a href="/">
                    <img src="{{ asset('logo/LOGO RSI.png') }}" class="h-5" alt="logo" loading="lazy">
                </a>
            </div>
            <ul id="navbar-default"
                class="md:flex h-screen max-h-0 w-full flex-col items-center text-sm opacity-0 md:mt-0 md:h-auto md:max-h-screen md:w-auto md:flex-row  md:border-0 md:opacity-100">
                <li>
                    <x-dropdown class="btn-ghost btn-sm uppercase mx-1" icon="o-bell">
                        <div class="h-10 w-20">
                            <h3>Notification</h3>
                        </div>
                    </x-dropdown>
                </li>

                <li>
                    <x-dropdown class="btn-ghost btn-sm uppercase mx-1" icon="o-user-circle">
                        <x-menu-item-nav title="Karyawan" link="/karyawan" class="uppercase" />
                        <x-menu-item-nav title="Link Iframe" link="/link" class="uppercase" />
                        <x-menu-item-nav title="Log Aktivitas" link="/log" class="uppercase" />
                        <x-menu-item-nav title="APP WEB" link="/app-web" class="uppercase" />
                    </x-dropdown>
                </li>
            </ul>
        </div>
    </nav> --}}
</div>

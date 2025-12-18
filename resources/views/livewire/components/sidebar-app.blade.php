<div>
    <x-slot:sidebar drawer="main-drawer" collapsible class="!bg-base-300">

        <div class="md:block p-5 shadow-xl">
            <div class="mb-3">
                <h1 class="text-center font-extrabold text-md md:text-lg">
                    <span class="text-primary">SPD</span> Vocational Centre
                </h1>
            </div>
            <a href="/">
                <img src="{{ asset('images/Logo SPDVC.webp') }}" class="h-auto w-full" alt="logo" loading="lazy">
            </a>
        </div>

        <x-menu activate-by-route>
            <x-menu-item title="Dashboard" link="/tefa.dashboard" icon="o-home" />
            <x-menu-item title="Laporan" link="/tefa.laporan" icon="o-document-text" />
            <x-menu-item title="Progres" link="/tefa.progres" icon="s-star" />
            <x-menu-item title="Jadwal" link="/tefa.jadwal" icon="c-calendar-date-range" />
            <x-menu-item title="Data" link="/tefa.data" icon="o-folder" />
            <x-menu-item title="Sertifikat" link="/tefa.sertifikat" icon="o-document-check" />
            <x-menu-item title="Pembayaran" link="/tefa.pembayaran" icon="o-currency-dollar" />

            <x-menu-separator />
            <x-menu-item title="Dashboard" link="/magang.dashboard" icon="o-home" />
            <x-menu-item title="Logbook" link="/magang.logbook" icon="o-document-text" />
            <x-menu-item title="Tes" link="/magang.tes" icon="s-star" />
            <x-menu-item title="Jadwal" link="/magang.jadwal" icon="c-calendar-date-range" />
            <x-menu-item title="Sertifikat" link="/magang.sertifikat" icon="o-document-check" />
            <x-menu-item title="Pembayaran" link="/magang.pembayaran" icon="o-currency-dollar" />

            <x-menu-separator />
            <x-menu-item title="Dashboard" link="/karir.dashboard" icon="o-home" />
            <x-menu-item title="Tes Psikologi Gratis" link="/karir.tes" icon="s-star" />
            <x-menu-item title="Jadwal" link="/karir.jadwal" icon="c-calendar-date-range" />
            <x-menu-item title="Sertifikat" link="/karir.sertifikat" icon="o-document-check" />
            <x-menu-item title="Pembayaran" link="/karir.pembayaran" icon="o-currency-dollar" />

            <x-menu-separator />
            <x-menu-item title="Dashboard" link="/training.dashboard" icon="o-home" />
            <x-menu-item title="Laporan" link="/training.laporan" icon="o-document-text" />
            <x-menu-item title="Jadwal" link="/training.jadwal" icon="c-calendar-date-range" />
            <x-menu-item title="Sertifikat" link="/training.sertifikat" icon="o-document-check" />
            <x-menu-item title="Pembayaran" link="/training.pembayaran" icon="o-currency-dollar" />

            <x-menu-separator />
            <x-list-item :item="$user" no-separator no-hover class="pt-2">
                <x-slot:actions>
                    <x-button icon="o-power" class="btn-circle btn-ghost btn-xs" tooltip-left="logoff"
                        no-wire-navigate link="/logout" />
                </x-slot>
            </x-list-item>
        </x-menu>

    </x-slot:sidebar>
</div>

<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MenuItemSpd extends Component
{
    public function __construct(
        public ?string $link = null,
        public ?string $title = null,
    ) {}

    public function isActive(): bool
    {
        $link = trim($this->link ?? '', '/');

        if ($link === '') {
            // Khusus untuk halaman root "/"
            return request()->path() === '/' || request()->path() === '';
        }

        // Aktif jika cocok persis atau ada subpath (contoh: /tentang atau /tentang/team)
        return request()->is($link) || request()->is("$link/*");
    }

    public function render(): View|Closure|string
    {
        $isActive = $this->isActive() ? 'after:bg-gradient-to-r after:from-amber-500 after:to-orange-600 text-white font-semibold' : '';

        return <<<HTML
        <li class="relative rounded-md transition-all duration-300
            after:content-[''] after:absolute after:bottom-0 after:left-0
            after:w-full after:h-[6px] after:rounded-t-md
            hover:after:bg-gradient-to-r hover:after:from-yellow-400 hover:after:to-orange-500 $isActive"
            data-section="{$this->link}">

            <a href="{$this->link}" wire:navigate
                class="block px-2 py-4 no-underline outline-none uppercase
                hover:text-white active:text-white">

                <div class="text-sm uppercase">
                    {$this->title}
                </div>
            </a>
        </li>
        HTML;
    }
}

<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatPerform extends Component
{
    public string $uuid;

    public string $tooltipPosition = 'lg:tooltip-top';

    public function __construct(
        public ?string $value = null,
        public ?string $icon = null,
        public ?string $color = 'text-primary',
        public ?string $title = null,
        public ?string $link = null,
        public ?string $description = null,

    ) {
        $this->uuid = 'mary'.md5(serialize($this));
    }

    public function render(): View|Closure|string
    {
        return <<<'HTML'
                <div
                    {{ $attributes->class(["bg-base-100 rounded-lg px-5 py-4  w-full ", "hover:border-b-2 hover:border-b-primary" => $link]) }}
                >
                    @if($link)
                        <a href="{{ $link }}" wire:navigate>
                    @endif
                        <div class="flex items-center gap-3">
                            @if($icon)
                                <div class="  {{ $color }}">
                                    <x-mary-icon :name="$icon" class="w-6 h-6 md:w-9 md:h-9" />
                                </div>
                            @endif

                            <div class="text-left rtl:text-right">
                                @if($title)
                                    <div class="text-sm md:text-base font-medium text-gray-400 whitespace-nowrap">{{ $title }}</div>
                                @endif

                                <div class="font-black text-xl">{{ $value ?? $slot }}</div>

                                @if($description)
                                    <div class="stat-desc">{{ $description }}</div>
                                @endif
                            </div>
                        </div>
                    @if($link)
                        </a>
                    @endif
                </div>
            HTML;
    }
}

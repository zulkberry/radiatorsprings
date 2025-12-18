<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class IconMd extends Component
{
    public string $uuid;

    public function __construct(
        public string $name,
        public ?string $label = null
    ) {
        $this->uuid = "mary" . md5(serialize($this));
    }

    public function icon(): string
    {
        return 'heroicon-' . Str::of($this->name)->replace('.', '-')->value();
    }

    public function labelClasses(): ?string
    {
        return Str::replaceMatches('/(w-\w*)|(h-\w*)/', '', optional($this->attributes)->get('class', ''));
    }

    public function render(): View|Closure|string
    {
        return <<<'HTML'
            <x-svg
                :name="$icon()"
                {{ $attributes->merge([
                    'class' => 'w-6 h-6'
                ]) }}
            />
        HTML;
    }
}

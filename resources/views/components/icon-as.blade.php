@if(strlen($label ?? '') > 0)
    <div class="inline-flex items-center gap-1">
@endif
        {!! $iconSvg !!}
@if(strlen($label ?? '') > 0)
        <div class="{{ $labelClasses }}">
            {{ $label }}
        </div>
    </div>
@endif

@props(['value'])

<label {{ $attributes->merge(['class' => 'col-sm-3 text-right control-label col-form-label']) }}>
    {{ $value ?? $slot }}
</label>

@props(['label', 'name', 'type'=> 'text'])

<div class="space-y-2">
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <input type="{{ $type }}" class="input" id="{{ $name }}" value="{{ old($name) }}" name="{{ $name }}">
    <x-form.error name="{{ $name }}" />
</div>

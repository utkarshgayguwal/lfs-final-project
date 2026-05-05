@props(['label', 'name', 'type' => 'text'])

<div class="space-y-2">
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" class="textarea" {{ $attributes }} >{{ old($name) }}</textarea>
    @else
        <input type="{{ $type }}" class="input" id="{{ $name }}" value="{{ old($name) }}"
            name="{{ $name }}"  {{ $attributes }} >
    @endif
    <x-form.error name="{{ $name }}" />

</div>

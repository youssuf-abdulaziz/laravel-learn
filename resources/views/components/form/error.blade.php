@props([
    'field' => 'required',
])

@error($field)
    <p class="text-error">{{ $message }}</p>
@else
    {{ $slot }}
@enderror

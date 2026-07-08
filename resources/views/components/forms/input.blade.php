@props(['label', 'name', 'type' => 'text'])

@php
    $defaults = [
        'type' => $type,
        'id' => $name,
        'name' => $name,
        'class' => 'rounded-xl bg-white/10 border border-white/10 px-5 py-4 w-full',
        'value' => old($name)
    ];

    if ($type === 'file') {
        $defaults['accept'] = 'image/*';
        $defaults['class'] .= ' file:rounded-xl file:bg-white/10 file:border file:border-white/10 file:px-3 file:py-2 file:mr-4 file:cursor-pointer';
    }
@endphp

<x-forms.field :$label :$name>
    <input {{ $attributes($defaults) }}>
</x-forms.field>
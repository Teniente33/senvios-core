@props(['messages', 'for' => null])

@if ($messages)
    <ul
        @if ($for) id="{{ $for }}-error" @endif
        {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}
        role="alert"
    >
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
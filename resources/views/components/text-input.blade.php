@props(['disabled' => false])

@php
    $fieldName = $attributes->get('name');
    $hasError = $fieldName && isset($errors) && $errors->has($fieldName);
    $ariaInvalid = $hasError ? 'true' : null;
    $ariaDescribedBy = $hasError && $fieldName ? $fieldName . '-error' : null;
@endphp

<input
    @disabled($disabled)
    @if ($ariaInvalid) aria-invalid="{{ $ariaInvalid }}" @endif
    @if ($ariaDescribedBy) aria-describedby="{{ $ariaDescribedBy }}" @endif
    {{ $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) }}
>
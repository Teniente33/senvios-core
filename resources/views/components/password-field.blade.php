@props([
    'name' => 'password',
    'id' => null,
    'label' => 'Contraseña',
    'autocomplete' => 'new-password',
    'required' => true,
    'strength' => false,
    'checklist' => false,
    'value' => '',
])

@php
    $fieldId = $id ?: $name;
    $hasError = isset($errors) && $errors->has($name);
    $errorId = $fieldId . '-error';
@endphp

<div class="sp-field" data-sp-field>
    <div class="sp-control">
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="password"
            class="sp-input"
            value="{{ $value }}"
            autocomplete="{{ $autocomplete }}"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
            data-sp-input
        >
        <button type="button" class="sp-eye" data-sp-eye aria-label="Mostrar contraseña" aria-pressed="false">
            <i aria-hidden="true" class="fa-regular fa-eye"></i>
        </button>
        <label for="{{ $fieldId }}" class="sp-label">{{ $label }}</label>
    </div>

    @if ($strength)
        <div class="sp-meter" data-sp-meter data-level="0">
            <div class="sp-meter-head">
                <span>Seguridad de la contraseña</span>
                <strong data-sp-meter-label>Escribe una contraseña</strong>
            </div>
            <div class="sp-meter-track">
                <span class="sp-meter-fill" data-sp-meter-fill></span>
            </div>
            @if ($checklist)
                <ul class="sp-checks">
                    <li data-check="length"><span class="sp-dot"><i class="fa-solid fa-check" aria-hidden="true"></i></span> 8 caracteres</li>
                    <li data-check="upper"><span class="sp-dot"><i class="fa-solid fa-check" aria-hidden="true"></i></span> A-Z</li>
                    <li data-check="lower"><span class="sp-dot"><i class="fa-solid fa-check" aria-hidden="true"></i></span> a-z</li>
                    <li data-check="number"><span class="sp-dot"><i class="fa-solid fa-check" aria-hidden="true"></i></span> 123</li>
                    <li data-check="symbol"><span class="sp-dot"><i class="fa-solid fa-check" aria-hidden="true"></i></span> @#$</li>
                </ul>
            @endif
        </div>
    @endif

    @if ($hasError)
        <p class="sp-error" id="{{ $errorId }}">{{ $errors->first($name) }}</p>
    @endif
</div>

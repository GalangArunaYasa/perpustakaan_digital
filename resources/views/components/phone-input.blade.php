@php
    $inputId = $id ?? 'telepon';
    $inputName = $name ?? 'telepon';
    $codeInputName = $codeName ?? 'kode_negara';
    $inputLabel = $label ?? 'Telepon';
    $inputValue = $value ?? '';
    $hasError = $hasError ?? false;
    $errorMessage = $errorMessage ?? null;

    $countries = config('phone_countries.countries');
    if (!is_array($countries) || empty($countries)) {
        $countries = [
            '+62' => ['iso' => 'ID', 'name' => 'Indonesia', 'min' => 9, 'max' => 13, 'placeholder' => '81234567890'],
            '+60' => ['iso' => 'MY', 'name' => 'Malaysia', 'min' => 9, 'max' => 10, 'placeholder' => '123456789'],
            '+65' => ['iso' => 'SG', 'name' => 'Singapura', 'min' => 8, 'max' => 8, 'placeholder' => '81234567'],
            '+1'  => ['iso' => 'US', 'name' => 'Amerika Serikat', 'min' => 10, 'max' => 10, 'placeholder' => '2025550123'],
            '+44' => ['iso' => 'GB', 'name' => 'Inggris', 'min' => 10, 'max' => 10, 'placeholder' => '7911123456'],
            '+81' => ['iso' => 'JP', 'name' => 'Jepang', 'min' => 10, 'max' => 10, 'placeholder' => '9012345678'],
        ];
    }

    $defaultCode = trim((string) ($selectedCode ?? config('phone_countries.default', '+62')));
    if (!array_key_exists($defaultCode, $countries)) {
        $defaultCode = '+62';
    }

    $activeCountry = $countries[$defaultCode] ?? reset($countries);
    $hintId = 'hint-' . $inputId;
@endphp

<div>
    <label for="{{ $inputId }}" class="form-label">{{ $inputLabel }}</label>

    <div class="input-group has-validation">
        <select class="form-select flex-grow-0 country-code-select"
                style="min-width: 115px; max-width: 130px;"
                name="{{ $codeInputName }}"
                data-target="{{ $inputId }}"
                data-hint="{{ $hintId }}">
            @foreach ($countries as $code => $item)
                @php
                    $codeStr = (string) $code;
                    $isoLabel = $item['iso'] ?? ($item['flag'] ?? '');
                @endphp
                <option value="{{ $codeStr }}"
                        data-min="{{ $item['min'] ?? 8 }}"
                        data-max="{{ $item['max'] ?? 15 }}"
                        data-placeholder="{{ $item['placeholder'] ?? '' }}"
                        @selected($defaultCode === $codeStr)>
                    {{ $isoLabel }} {{ $codeStr }}
                </option>
            @endforeach
        </select>

        <input type="tel"
               name="{{ $inputName }}"
               id="{{ $inputId }}"
               class="form-control {{ $hasError ? 'is-invalid' : '' }}"
               value="{{ $inputValue }}"
               placeholder="{{ $activeCountry['placeholder'] ?? '' }}"
               maxlength="{{ $activeCountry['max'] ?? 15 }}"
               inputmode="numeric">

        @if ($hasError && $errorMessage)
            <div class="invalid-feedback">{{ $errorMessage }}</div>
        @endif
    </div>

    <small id="{{ $hintId }}" class="form-text text-muted">
        @if (($activeCountry['min'] ?? 0) === ($activeCountry['max'] ?? 0))
            Format: harus {{ $activeCountry['min'] }} digit angka
        @else
            Format: {{ $activeCountry['min'] }}–{{ $activeCountry['max'] }} digit angka
        @endif
    </small>
</div>
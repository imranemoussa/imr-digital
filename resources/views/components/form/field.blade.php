@props(['name', 'label', 'type' => 'text', 'required' => false, 'full' => false, 'options' => null, 'value' => null, 'placeholder' => null, 'autocomplete' => null])
<div @class(['field', 'is-full' => $full, 'has-error' => $errors->has($name)])>
    <label for="f-{{ $name }}">{{ $label }} @if ($required)<span class="req" aria-hidden="true">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="f-{{ $name }}" name="{{ $name }}" @required($required) placeholder="{{ $placeholder }}" @error($name) aria-invalid="true" aria-describedby="e-{{ $name }}" @enderror>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="f-{{ $name }}" name="{{ $name }}" @required($required) @error($name) aria-invalid="true" aria-describedby="e-{{ $name }}" @enderror>
            <option value="">{{ $placeholder ?? 'Sélectionner…' }}</option>
            @foreach ($options as $key => $optionLabel)
                <option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="f-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @required($required) placeholder="{{ $placeholder }}" @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @error($name) aria-invalid="true" aria-describedby="e-{{ $name }}" @enderror>
    @endif
    @error($name)<p class="field__error" id="e-{{ $name }}">{{ $message }}</p>@enderror
</div>

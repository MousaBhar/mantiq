@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false, 'autocomplete' => null, 'placeholder' => null])
<div class="field">
    <label class="label" for="{{ $name }}">{{ $label }}@if ($required) <span style="color:var(--bad)">*</span>@endif</label>
    @if ($type === 'password')
        <div class="pw">
            <input class="input" id="{{ $name }}" name="{{ $name }}" type="password" @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @required($required) placeholder="{{ $placeholder }}">
            <button type="button" data-toggle-password="{{ $name }}" aria-label="{{ __('Show password') }}">👁</button>
        </div>
    @elseif ($type === 'textarea')
        <textarea class="textarea" id="{{ $name }}" name="{{ $name }}" @required($required) placeholder="{{ $placeholder }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @else
        <input class="input" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @required($required) placeholder="{{ $placeholder }}" {{ $attributes }}>
    @endif
    @if ($hint)<div class="hint">{{ $hint }}</div>@endif
    @error($name)<div class="err">{{ $message }}</div>@enderror
</div>

@php $c = $category ?? null; @endphp
<div class="grid-2" style="gap:1rem">
    <x-field name="name" :label="__('Name (English)')" :value="$c?->name" required />
    <x-field name="name_ar" :label="__('Name (Arabic)')" :value="$c?->name_ar" required />
</div>
<div class="grid-2" style="gap:1rem">
    <div class="field"><label class="label">{{ __('Track') }}</label><select class="select" name="track" required>@foreach (['tech' => __('Tech'), 'business' => __('Business')] as $k => $l)<option value="{{ $k }}" @selected(old('track', $c?->track) === $k)>{{ $l }}</option>@endforeach</select>@error('track')<div class="err">{{ $message }}</div>@enderror</div>
    <x-field name="sort_order" type="number" :label="__('Order')" :value="$c?->sort_order ?? 0" required min="0" />
</div>
<x-field name="description" type="textarea" :label="__('Description')" :value="$c?->description" rows="3" />
<x-field name="image" :label="__('Image URL')" :value="$c?->image" />
<div class="field"><label class="label">{{ __('Status') }}</label><select class="select" name="is_active"><option value="1" @selected(old('is_active', $c?->is_active ?? 1))>{{ __('Active') }}</option><option value="0" @selected(! old('is_active', $c?->is_active ?? 1))>{{ __('Inactive') }}</option></select></div>

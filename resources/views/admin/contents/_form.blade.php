@php
    $c = $content ?? null;
    $cats = $availableCategories ?? $categories;
    $cfg = [
        'track' => old('track', $c?->track),
        'type' => old('type', $c?->type),
        'trackTypes' => $trackTypes,
        'standalone' => array_values($standaloneTypes),
        'categories' => $cats->map(fn ($x) => ['id' => $x->id, 'name' => $x->name, 'track' => $x->track])->values(),
    ];
@endphp
<div x-data="contentForm({{ \Illuminate\Support\Js::from($cfg) }})" class="stack">
    <div class="card card-pad">
        <h3 class="bold mb-4">{{ __('Basic information') }}</h3>
        <div class="grid-2" style="gap:1rem">
            <x-field name="title" :label="__('Title (English)')" :value="$c?->title" required />
            <x-field name="title_ar" :label="__('Title (Arabic)')" :value="$c?->title_ar" dir="rtl" />
        </div>
        <div class="grid-2" style="gap:1rem">
            <x-field name="description" type="textarea" :label="__('Description (English)')" :value="$c?->description" rows="4" />
            <x-field name="description_ar" type="textarea" :label="__('Description (Arabic)')" :value="$c?->description_ar" rows="4" dir="rtl" />
        </div>
    </div>

    <div class="card card-pad">
        <h3 class="bold mb-4">{{ __('Classification') }}</h3>
        <div class="grid-3" style="gap:1rem">
            <div class="field"><label class="label">{{ __('Track') }}</label>
                <select class="select" name="track" x-model="track" @change="syncType()"><option value="">{{ __('None (standalone)') }}</option><option value="tech">{{ __('Tech') }}</option><option value="business">{{ __('Business') }}</option></select></div>
            <div class="field"><label class="label">{{ __('Type') }}</label>
                <select class="select" name="type" x-model="type" required><template x-for="t in types" :key="t"><option :value="t" x-text="t" :selected="t === type"></option></template></select></div>
            <div class="field"><label class="label">{{ __('Category') }}</label>
                <select class="select" name="category_id"><option value="">—</option><template x-for="k in cats" :key="k.id"><option :value="k.id" x-text="k.name" :selected="k.id == {{ (int) old('category_id', $c?->category_id) }}"></option></template></select></div>
        </div>
        <div class="grid-3" style="gap:1rem">
            <div class="field"><label class="label">{{ __('Status') }}</label><select class="select" name="status">@foreach (['draft', 'published', 'archived'] as $s)<option value="{{ $s }}" @selected(old('status', $c?->status ?? 'draft') === $s)>{{ __(ucfirst($s)) }}</option>@endforeach</select></div>
            <x-field name="price" type="number" :label="__('Price')" :value="$c?->price ?? 0" step="0.01" min="0" :hint="__('0 = free')" />
            <div class="field"><label class="label">{{ __('Instructor') }}</label><select class="select" name="instructor_id"><option value="">—</option>@foreach ($teachers as $t)<option value="{{ $t->id }}" @selected(old('instructor_id', $c?->instructor_id) == $t->id)>{{ $t->name }}</option>@endforeach</select></div>
        </div>
        <div class="grid-3" style="gap:1rem">
            <div class="field"><label class="label">{{ __('Level') }}</label><select class="select" name="level"><option value="">—</option>@foreach (['beginner', 'intermediate', 'advanced'] as $l)<option value="{{ $l }}" @selected(old('level', $c?->level) === $l)>{{ __(ucfirst($l)) }}</option>@endforeach</select></div>
            <x-field name="duration_minutes" type="number" :label="__('Duration (minutes)')" :value="$c?->duration_minutes" min="1" />
            <div class="field"><label class="label">&nbsp;</label><input type="hidden" name="is_featured" value="0"><label class="check" style="padding-top:.7rem"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $c?->is_featured))> {{ __('Featured on home page') }}</label></div>
        </div>
    </div>

    <div class="card card-pad">
        <h3 class="bold mb-4">{{ __('Media') }}</h3>
        <x-field name="cover" :label="__('Cover image URL')" :value="$c?->cover" dir="ltr" :hint="__('Tip: a YouTube thumbnail works well, e.g. https://img.youtube.com/vi/VIDEO_ID/hqdefault.jpg')" />
        <x-field name="media_url" type="url" :label="__('Media URL (podcast video / audio)')" :value="$c?->media_url" dir="ltr" />
        <div class="grid-3" style="gap:1rem" x-show="['book','article'].includes(type)" x-cloak>
            <x-field name="pages" type="number" :label="__('Pages')" :value="$c?->pages" min="1" />
            <x-field name="read_minutes" type="number" :label="__('Reading time (min)')" :value="$c?->read_minutes" min="1" />
            <x-field name="file_path" :label="__('File path / link')" :value="$c?->file_path" dir="ltr" />
        </div>
    </div>
    <div><button class="btn btn-primary btn-lg">{{ __('Save') }}</button> <a class="btn btn-ghost btn-lg" href="{{ route('admin.contents.index') }}">{{ __('Cancel') }}</a></div>
</div>

@php $l = $lesson ?? null; @endphp
<div class="card card-pad">
    <div class="grid-2" style="gap:1rem">
        <x-field name="title" :label="__('Title (English)')" :value="$l?->title" required />
        <x-field name="title_ar" :label="__('Title (Arabic)')" :value="$l?->title_ar" dir="rtl" />
    </div>
    <div class="grid-2" style="gap:1rem">
        <x-field name="description" type="textarea" :label="__('Description (English)')" :value="$l?->description" rows="3" />
        <x-field name="description_ar" type="textarea" :label="__('Description (Arabic)')" :value="$l?->description_ar" rows="3" dir="rtl" />
    </div>
    <x-field name="video_url" type="url" :label="__('Video URL')" :value="$l?->video_url" dir="ltr" :hint="__('YouTube / Vimeo link or a YouTube playlist link.')" />
    <x-field name="media_url" type="url" :label="__('Extra media URL (optional)')" :value="$l?->media_url" dir="ltr" />
    <div class="grid-2" style="gap:1rem">
        <x-field name="body" type="textarea" :label="__('Notes (English, Markdown)')" :value="$l?->body" rows="8" dir="ltr" />
        <x-field name="body_ar" type="textarea" :label="__('Notes (Arabic, Markdown)')" :value="$l?->body_ar" rows="8" dir="rtl" />
    </div>
    <div class="grid-2" style="gap:1rem">
        <x-field name="duration_minutes" type="number" :label="__('Duration (minutes)')" :value="$l?->duration_minutes" min="1" />
        <div class="field"><label class="label">&nbsp;</label><input type="hidden" name="is_preview" value="0"><label class="check" style="padding-top:.7rem"><input type="checkbox" name="is_preview" value="1" @checked(old('is_preview', $l?->is_preview))> {{ __('Free preview (visible to everyone)') }}</label></div>
    </div>
    <button class="btn btn-primary btn-lg">{{ __('Save') }}</button> <a class="btn btn-ghost btn-lg" href="{{ route('admin.contents.lessons.index', $content) }}">{{ __('Cancel') }}</a>
</div>

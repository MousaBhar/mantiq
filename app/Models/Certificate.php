<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = ['user_id', 'content_id', 'code', 'issued_at', 'recipient_name', 'course_title'];

    protected function casts(): array
    {
        return ['issued_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }

    public function verifyUrl(): string
    {
        return route('certificates.verify', $this->code);
    }

    public function getRecipientAttribute(): string
    {
        return $this->recipient_name ?: ($this->user?->name ?? '');
    }

    /** Course title in the current UI language (the snapshot is the fallback). */
    public function getDisplayCourseAttribute(): string
    {
        if (app()->getLocale() === 'ar' && filled($this->content?->title_ar)) {
            return $this->content->title_ar;
        }

        return $this->course_title ?: ($this->content?->title ?? '');
    }
}

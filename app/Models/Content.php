<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Content extends Model
{
    protected $fillable = [
        'type',
        'track',
        'category_id',
        'created_by',
        'instructor_id',
        'title',
        'title_ar',
        'description',
        'description_ar',
        'cover',
        'price',
        'status',
        'published_at',
        'is_featured',
        'views_count',
        'level',
        'pages',
        'read_minutes',
        'duration_minutes',
        'media_url',
        'file_path',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
            'pages' => 'integer',
            'read_minutes' => 'integer',
            'duration_minutes' => 'integer',
        ];
    }

    /**
     * Content category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * User who created the content.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Content lessons.
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * Additional article details.
     */
    public function articleDetail(): HasOne
    {
        return $this->hasOne(ArticleDetail::class);
    }

    /**
     * Users enrolled in this course.
     */
    public function courseEnrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    /**
     * The teacher responsible for this course.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(CourseInvitation::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Title in the current UI language (falls back to the default title). */
    public function getDisplayTitleAttribute(): string
    {
        return localized($this->title, $this->title_ar);
    }

    public function getDisplayDescriptionAttribute(): ?string
    {
        return localized($this->description, $this->description_ar);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (blank($this->cover)) {
            return null;
        }

        return preg_match('#^https?://#i', $this->cover)
            ? $this->cover
            : asset('storage/' . ltrim($this->cover, '/'));
    }

    public function getIsFreeAttribute(): bool
    {
        return (float) $this->price <= 0;
    }
}

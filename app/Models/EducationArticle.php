<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class EducationArticle extends Model
{
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_DRAFT = 'draft';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'topic',
        'excerpt',
        'fruit_guide',
        'nutrition_info',
        'selection_tips',
        'content',
        'thumbnail',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public static function topics(): array
    {
        return [
            'Panduan Jenis Buah',
            'Kandungan Gizi',
            'Tips Pemilihan Buah',
            'Penyimpanan & Kesegaran',
            'Hemat Mahasiswa',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PUBLISHED => 'Dipublikasikan',
            self::STATUS_DRAFT => 'Draft',
        ];
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $base = $base !== '' ? $base : 'artikel-edukasi';
        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'education_article_product')
            ->withTimestamps();
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'bg-green-100 text-green-800',
            default => 'bg-amber-100 text-amber-800',
        };
    }

    public function getDisplayDateAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at;

        return $date ? $date->translatedFormat('d M Y') : '-';
    }

    public function getReadTimeMinutesAttribute(): int
    {
        $combined = trim(implode(' ', array_filter([
            $this->excerpt,
            $this->fruit_guide,
            $this->nutrition_info,
            $this->selection_tips,
            $this->content,
        ])));

        $words = str_word_count(strip_tags($combined));

        return max(1, (int) ceil($words / 180));
    }

    public function getNutritionItemsAttribute(): array
    {
        return $this->splitLines($this->nutrition_info);
    }

    public function getSelectionTipItemsAttribute(): array
    {
        return $this->splitLines($this->selection_tips);
    }

    public function getSummaryExcerptAttribute(): string
    {
        if (filled($this->excerpt)) {
            return trim($this->excerpt);
        }

        return Str::limit(strip_tags((string) $this->content), 150);
    }

    private function splitLines(?string $text): array
    {
        if (! filled($text)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];

        return array_values(array_filter(array_map(
            fn (string $line) => ltrim(trim($line), "-•* \t"),
            $lines
        )));
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ScraperFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('url', 'scraper_typ_id', 'scraper_status_id', 'scraped_at')]
class Scraper extends Model
{
    /** @use HasFactory<ScraperFactory> */
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (Scraper $scraper): void {
            $scraper->scraper_status_id ??= ScraperStatus::query()
                ->where('name', 'pending')
                ->firstOrFail()
                ->id;
        });
    }

    /**
     * @return BelongsTo<ScraperTyp, $this>
     */
    public function scraperTyp(): BelongsTo
    {
        return $this->belongsTo(ScraperTyp::class);
    }

    /**
     * @return BelongsTo<ScraperStatus, $this>
     */
    public function scraperStatus(): BelongsTo
    {
        return $this->belongsTo(ScraperStatus::class);
    }

    /**
     * @return HasMany<ScraperSelector, $this>
     */
    public function scraperSelectors(): HasMany
    {
        return $this->hasMany(ScraperSelector::class);
    }
}

<?php

namespace App\Models;

use Database\Factories\ScraperFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('url', 'scraper_typ_id', 'scraper_status_id')]
class Scraper extends Model
{
    /** @use HasFactory<ScraperFactory> */
    use HasFactory;
    use SoftDeletes;
    use HasUuids;

    /**
     * @return HasMany<ScraperTyp, $this>
     */
    public function scraperTyps(): HasMany
    {
        return $this->hasMany(ScraperTyp::class);
    }

    /**
     * @return HasMany<ScraperStatus, $this>
     */
    public function scraperStatus(): HasMany
    {
        return $this->hasMany(ScraperStatus::class);
    }
}

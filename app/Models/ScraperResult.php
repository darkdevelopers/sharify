<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('result')]
class ScraperResult extends Model
{
    use SoftDeletes;
    use HasUuids;
    
    /**
     * @return BelongsTo<Scraper, $this>
     */
    public function scraper(): BelongsTo
    {
        return $this->belongsTo(Scraper::class);
    }
}

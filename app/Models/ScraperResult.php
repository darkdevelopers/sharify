<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ScraperResultFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('result', 'scraper_id')]
class ScraperResult extends Model
{
    /** @use HasFactory<ScraperResultFactory> */
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    /**
     * @return BelongsTo<Scraper, $this>
     */
    public function scraper(): BelongsTo
    {
        return $this->belongsTo(Scraper::class);
    }

    protected function casts(): array
    {
        return [
            'result' => 'array',
        ];
    }
}

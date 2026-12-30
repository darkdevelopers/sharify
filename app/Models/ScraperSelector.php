<?php

namespace App\Models;

use Database\Factories\ScraperSelectorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('selector', 'name', 'scraper_id')]
class ScraperSelector extends Model
{
    /** @use HasFactory<ScraperSelectorFactory> */
    use HasFactory;
    use SoftDeletes;
    use HasUuids;
}

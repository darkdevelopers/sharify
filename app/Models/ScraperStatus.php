<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ScraperStatusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name'])]
class ScraperStatus extends Model
{
    /** @use HasFactory<ScraperStatusFactory> */
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    //
}

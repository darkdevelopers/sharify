<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scrapers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('url');
            $table->foreignUuid('scraper_typ_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('scraper_status_id')->constrained()->cascadeOnDelete();
            $table->dateTime('scraped_at')->nullable(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scrapers');
    }
};

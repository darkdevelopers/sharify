<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\HttpScraperJob;
use App\Models\Scraper;
use App\Models\ScraperStatus;
use App\Models\ScraperTyp;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sharify:http-scraper')]
#[Description('Scraped all urls with scrape typ http')]
class HttpScraperCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        /**
         * @var int|null $scraperTypId
         */
        $scraperTypId = ScraperTyp::where('name', 'http')->first()?->id;
        if ($scraperTypId === null) {
            return;
        }

        /**
         * @var int|null $scraperStatusId
         */
        $scraperStatusId = ScraperStatus::where('name', 'pending')->first()?->id;
        $scraperStatusDoneId = ScraperStatus::where('name', 'done')->first()?->id;
        $scraperStatusErrorId = ScraperStatus::where('name', 'error')->first()?->id;
        if ($scraperStatusId === null || $scraperStatusDoneId === null || $scraperStatusErrorId === null) {
            return;
        }

        /**
         * @var Scraper $scrapers
         */
        $scrapers = Scraper::with(['scraperSelectors'])->where('scraper_status_id', $scraperStatusId)->where('scraper_typ_id', $scraperTypId)->whereNull('scraped_at');

        foreach ($scrapers->lazy() as $scraper) {
            $this->info($scraper->url);
            HttpScraperJob::dispatch($scraper, $scraperStatusDoneId, $scraperStatusErrorId)->onQueue('http-scraper');
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Scraper;
use App\Models\ScraperResult;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Log;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;

class HttpScraperJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private Scraper $scraper, private string $statusDoneId, private string $statusErrorId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $result = [];

        $httpClientInterface = HttpClient::createForBaseUri($this->scraper->url);
        $response = $httpClientInterface->request('GET', $this->scraper->url);
        if ($response->getStatusCode() != 200) {
            Log::error(sprintf('[%s] Can\'t get crawled StatusCode: %d', $this->scraper->url, $response->getStatusCode()));

            $this->scraper->update([
                'scraper_status_id' => $this->statusErrorId,
            ]);

            return;
        }

        $crawler = new Crawler($response->getContent());

        foreach ($this->scraper->scraperSelectors as $selector) {
            Log::debug($selector);
            $result[$selector->name] = $crawler->filter($selector->selector)->text();
        }

        ScraperResult::create([
            'scraper_id' => $this->scraper->id,
            'result' => $result,
        ]);

        $this->scraper->update([
            'scraper_status_id' => $this->statusDoneId,
            'scraped_at' => Carbon::now(),
        ]);
    }
}

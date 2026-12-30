<?php

declare(strict_types=1);

namespace App\Filament\Concerns;

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

trait PicksSelectorTrait
{
    public function loadPreview(string $url): string
    {
        abort_unless(Str::isUrl($url, ['http', 'https']), 422);

        $html = Http::timeout(15)->get($url)->throw()->body();
        $doc = HTMLDocument::createFromString($html, LIBXML_NOERROR);

        foreach ($doc->querySelectorAll('script, base, meta[http-equiv]') as $node) {
            $node->remove();
        }

        // Damit Bilder und CSS weiter von der Originalseite laden
        $base = $doc->createElement('base');
        $base->setAttribute('href', $url);
        $doc->head?->prepend($base);

        $script = $doc->createElement('script');
        $script->textContent = (string) file_get_contents(resource_path('js/selector-picker.js'));
        $doc->body?->append($script);

        return $doc->saveHtml();
    }

    public function addSelector(string $selector, string $text): void
    {
        $selectors = $this->data['scraperSelectors'] ?? [];

        if (! is_array($selectors)) {
            $selectors = [];
        }

        $selectors[(string) Str::uuid()] = [
            'name' => Str::limit($text, 40),
            'selector' => $selector,
        ];

        $this->data['scraperSelectors'] = $selectors;
    }
}

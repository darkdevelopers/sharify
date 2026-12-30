<div
    wire:ignore
    x-data="{ loading: false }"
    x-on:message.window="
        if ($event.source === $refs.frame.contentWindow && $event.data?.selector) {
            $wire.addSelector($event.data.selector, $event.data.text)
        }
    "
>
    <x-filament::button
        x-bind:disabled="loading"
        x-on:click="
            loading = true;
            $wire.loadPreview($wire.data.url)
                .then(html => $refs.frame.srcdoc = html)
                .finally(() => loading = false)
        "
    >
        Seite laden
    </x-filament::button>

    <iframe
        x-ref="frame"
        sandbox="allow-scripts"
        style="width: 100%; height: 600px; margin-top: 1rem; border: 1px solid #ccc"
    ></iframe>
</div>
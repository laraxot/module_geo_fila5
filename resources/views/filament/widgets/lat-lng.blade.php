<?php

declare(strict_types=1);

?>
{{--
    Posizione del browser. Tutta la logica sta nel componente Alpine.

    La geolocalizzazione del browser funziona solo in un contesto sicuro (HTTPS o localhost): su HTTP il
    browser risponde con l'errore 1 «Only secure origins are allowed». Prima la pagina mostrava quel testo
    tecnico con lat/lng a 0; ora controlla `window.isSecureContext` prima di chiedere la posizione e spiega
    in chiaro perche' non puo' averla (#114). Gli errori del browser diventano messaggi tradotti.
--}}
<x-filament-widgets::widget>
    <div
        x-data="{
            loading: true,
            error: null,
            init() {
                if (! window.isSecureContext) {
                    this.error = 'insecure';
                    this.loading = false;

                    return;
                }
                if (! navigator.geolocation) {
                    this.error = 'unsupported';
                    this.loading = false;

                    return;
                }
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        $wire.set('lat', pos.coords.latitude);
                        $wire.set('lng', pos.coords.longitude);
                        this.loading = false;
                    },
                    (err) => {
                        this.error = { 1: 'denied', 2: 'unavailable', 3: 'timeout' }[err.code] ?? 'unavailable';
                        this.loading = false;
                    },
                );
            },
        }"
    >
        <div x-show="loading" class="flex items-center gap-2">
            <x-filament::loading-indicator class="h-5 w-5 text-primary-500" />
            <span class="text-sm">{{ __('geo::lat_lng.widget.locating.label') }}</span>
        </div>
        @foreach (['insecure', 'unsupported', 'denied', 'unavailable', 'timeout'] as $error)
            <p x-show="error === @js($error)" x-cloak role="alert" class="text-sm text-danger-600 dark:text-danger-400">
                {{ __('geo::lat_lng.widget.errors.'.$error) }}
            </p>
        @endforeach
        <div x-show="! loading && error === null" x-cloak>
            <p class="font-medium">{{ __('geo::lat_lng.widget.heading.title') }}</p>
            {{ __('geo::lat_lng.widget.latitude.label') }}: {{ $lat }}<br/>
            {{ __('geo::lat_lng.widget.longitude.label') }}: {{ $lng }}
        </div>
    </div>
</x-filament-widgets::widget>

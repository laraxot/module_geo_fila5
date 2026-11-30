<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Forms\Components;

use Modules\Xot\Filament\Forms\Components\XotBaseField;

/*
 * GateGuard: callers Geo forms address fields; unique AddressInput XotBaseField;
 * reads/writes string address state; user: "migliora qualità codice , fa tutto con bmad + second brain + filament blueprint"
 */

/**
 * Address input with geolocation — extends {@see XotBaseField} (mai Field diretto).
 *
 * Why Geo: geocoding / reverse geocoding. Usage: `AddressInput::make('address')`
 * senza `->label()` hardcoded (traduzioni modulo).
 *
 * @see Modules/Geo/resources/views/filament/forms/components/address-input.blade.php
 */
class AddressInput extends XotBaseField
{
    protected string $view = 'geo::filament.forms.components.address-input';

<<<<<<< HEAD
    /** Path to the SVG sprite for icons */
    protected string $spritePath = '/themes/Sixteen/design-comuni/assets/bootstrap-italia/dist/svg/sprites.svg';
=======
    /** Path to the SVG sprite for icons; null = resolve from active theme */
    protected ?string $spritePath = null;
>>>>>>> laraxot/dev

    protected function setUp(): void
    {
        parent::setUp();

        $this->afterStateHydrated(function (AddressInput $component, mixed $state): void {
            // Ensure state is a string
            if (! is_string($state)) {
                $component->state('');
            }
        });
    }

    /**
     * Set the SVG sprite path for the geolocation icon.
     */
    public function spritePath(string $path): static
    {
        $this->spritePath = $path;

        return $this;
    }

<<<<<<< HEAD
    public function getSpritePath(): string
    {
        return $this->spritePath;
=======
    /**
     * Sprite SVG dell'icona di geolocalizzazione: quello impostato, altrimenti quello del tema attivo (xra.pub_theme).
     *
     * `xra.pub_theme` deve essere una stringa: un valore non stringa lancia InvalidArgumentException invece di
     * produrre un URL senza tema.
     *
     * @see Modules/Geo/docs/components/index.md componente AddressInput
     * @see Modules/Xot/docs/stories/phpstan-modules-zero-remediation.story.md perche' config()->string()
     */
    public function getSpritePath(): string
    {
        // Il tema pubblicato e' configurabile per tenant (xra.pub_theme).
        return $this->spritePath
            ?? '/themes/'.config()->string('xra.pub_theme', 'Sixteen').'/design-comuni/assets/bootstrap-italia/dist/svg/sprites.svg';
>>>>>>> laraxot/dev
    }
}

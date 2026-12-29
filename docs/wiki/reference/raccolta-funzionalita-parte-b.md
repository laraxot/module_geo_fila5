---
title: "Geo · Funzionalita parte b"
type: reference
qmd: "Geo Funzionalita parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Geo · Funzionalita parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [hasaddress implementation](#hasaddress-implementation-de0bd79524) · `traits/hasaddress-implementation.md`
- [translation](#translation-fc71919ba9) · `translation.md`
- [Refactoring Update Coordinates Bulk Action](#update-coordinates-refactoring-completed-f71923c60b) · `update-coordinates-refactoring-completed.md` · stato draft
- [Script PHP di Utilità](#readme-02c82d417b) · `utils/php/README.md` · stato draft
- [Verification Report - Compliance and XotBase Refactoring](#verification-report-3ff5251f39) · `verification-report.md` · stato draft
- [verification report](#verification-report-8cdc88fe24) · `verification_report.md`
- [Regole per gli Enum nel Modulo Geo (Windsurf)](#windsurf-enums-72e6eef706) · `windsurf-enums.md` · stato draft
- [windsurf rules update](#windsurf-rules-update-aacef88605) · `windsurf-rules-update.md`
- [Entità Geografiche - Windsurf](#windsurf-eb3eeb79a2) · `windsurf.md` · stato draft

<a id="hasaddress-implementation-de0bd79524"></a>

## hasaddress implementation

Fonte `traits/hasaddress-implementation.md`

# Trait HasAddress

## Panoramica

Il trait `HasAddress` implementa un pattern di progettazione per gestire la relazione polimorfa con gli indirizzi in modo standardizzato e riutilizzabile. Questo trait permette a qualsiasi modello Eloquent di avere uno o più indirizzi associati, con funzionalità complete per la gestione, la ricerca e l'interrogazione degli indirizzi.

## Implementazione

```php
<?php

declare(strict_types=1);

namespace Modules\Geo\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Geo\Models\Address;

trait HasAddress
{
    // Implementazione del trait...
}
```

## Relazioni

Il trait `HasAddress` definisce la relazione polimorfa con il modello `Address`:

```php
/**
 * Relazione con gli indirizzi associati a questo modello.
 */
public function addresses(): MorphMany
{
    return $this->morphMany(Address::class, 'model');
}

/**
 * Ottiene l'indirizzo principale.
 */
public function primaryAddress(): ?Address
{
    return $this->addresses()->where('is_primary', true)->first();
}
```

## Metodi di Utilità

### Gestione degli Indirizzi

```php
/**
 * Aggiunge un nuovo indirizzo.
 */
public function addAddress(array $attributes): Address
{
    // Se l'indirizzo è impostato come principale, rimuove questo attributo dagli altri
    if (isset($attributes['is_primary']) && $attributes['is_primary']) {
        $this->addresses()->update(['is_primary' => false]);
    }

    return $this->addresses()->create($attributes);
}

/**
 * Imposta un indirizzo come principale.
 */
public function setAsPrimaryAddress(Address $address): void
{
    // Verifica che l'indirizzo appartenga a questo modello
    if ($address->model_id !== $this->id || $address->model_type !== get_class($this)) {
        throw new \InvalidArgumentException('L\'indirizzo non appartiene a questo modello');
    }

    // Rimuove l'attributo principale da tutti gli altri indirizzi
    $this->addresses()->where('id', '!=', $address->id)->update(['is_primary' => false]);

    // Imposta questo indirizzo come principale
    $address->update(['is_primary' => true]);
}

/**
 * Aggiorna l'indirizzo principale.
 */
public function updatePrimaryAddress(array $attributes): ?Address
{
    $address = $this->primaryAddress();

    if ($address) {
        $address->update($attributes);
        return $address->fresh();
    }

    // Se non esiste un indirizzo principale, ne crea uno nuovo
    $attributes['is_primary'] = true;
    return $this->addAddress($attributes);
}
```

### Accesso ai Dati degli Indirizzi

```php
/**
 * Ottiene l'indirizzo completo formattato.
 */
public function getFullAddress(): ?string
{
    $address = $this->primaryAddress();
    return $address ? $address->getFullAddressAttribute() : null;
}

/**
 * Ottiene la città dell'indirizzo principale.
 */
public function getCity(): ?string
{
    $address = $this->primaryAddress();
    return $address ? $address->locality : null;
}

/**
 * Ottiene il CAP dell'indirizzo principale.
 */
public function getPostalCode(): ?string
{
    $address = $this->primaryAddress();
    return $address ? $address->postal_code : null;
}

/**
 * Ottiene la provincia dell'indirizzo principale.
 */
public function getProvince(): ?string
{
    $address = $this->primaryAddress();
    return $address ? $address->administrative_area_level_3 : null;
}

/**
 * Ottiene la regione dell'indirizzo principale.
 */
public function getRegion(): ?string
{
    $address = $this->primaryAddress();
    return $address ? $address->administrative_area_level_2 : null;
}

/**
 * Ottiene lo stato/paese dell'indirizzo principale.
 */
public function getCountry(): ?string
{
    $address = $this->primaryAddress();
    return $address ? $address->country : null;
}
```

## Query Scope

Il trait `HasAddress` implementa scope locali che permettono di filtrare i modelli in base alle proprietà degli indirizzi associati:

```php
/**
 * Scope per filtrare i modelli per città.
 */
public function scopeInCity(Builder $query, string $city): Builder
{
    return $query->whereHas('addresses', function (Builder $query) use ($city) {
        $query->where('locality', $city);
    });
}

/**
 * Scope per filtrare i modelli per provincia.
 */
public function scopeInProvince(Builder $query, string $province): Builder
{
    return $query->whereHas('addresses', function (Builder $query) use ($province) {
        $query->where('administrative_area_level_3', $province);
    });
}

/**
 * Scope per filtrare i modelli per regione.
 */
public function scopeInRegion(Builder $query, string $region): Builder
{
    return $query->whereHas('addresses', function (Builder $query) use ($region) {
        $query->where('administrative_area_level_2', $region);
    });
}

/**
 * Scope per filtrare i modelli per CAP.
 */
public function scopeInPostalCode(Builder $query, string $postalCode): Builder
{
    return $query->whereHas('addresses', function (Builder $query) use ($postalCode) {
        $query->where('postal_code', $postalCode);
    });
}

/**
 * Scope per filtrare i modelli per indirizzi nelle vicinanze.
 */
public function scopeNearby(Builder $query, float $latitude, float $longitude, float $radiusKm = 10): Builder
{
    return $query->whereHas('addresses', function (Builder $query) use ($latitude, $longitude, $radiusKm) {
        $query->nearby($latitude, $longitude, $radiusKm);
    });
}
```

## Utilizzo in Filament

Il trait `HasAddress` è progettato per funzionare perfettamente con Filament. Per standardizzare i form degli indirizzi in tutta l'applicazione, è consigliato utilizzare il form schema predefinito di `AddressResource`:

```php
use Modules\Geo\Filament\Resources\AddressResource;

// Utilizzo in una risorsa Filament
public static function getFormSchema(): array
{
    return [
        // ... altri campi

        'addresses' => Forms\Components\Repeater::make('addresses')
            ->relationship('addresses')
            ->schema(AddressResource::getFormSchema()),
    ];
}
```

## Testing

Il trait `HasAddress` include test unitari completi per verificare tutte le funzionalità:

```php
// Verifica la relazione con gli indirizzi
public function test_it_can_have_multiple_addresses()
{
    // ...
}

// Verifica la gestione dell'indirizzo principale
public function test_it_can_get_primary_address()
{
    // ...
}

// Verifica l'impostazione dell'indirizzo principale
public function test_it_can_set_primary_address()
{
    // ...
}

// Verifica il filtro per città
public function test_it_can_filter_models_by_city()
{
    // ...
}
```

## Best Practices

1. **Utilizza il trait in modelli appropriati**: Non tutti i modelli necessitano di indirizzi. Utilizza il trait solo dove ha senso.

2. **Gestisci correttamente gli indirizzi principali**: Ogni entità dovrebbe avere al massimo un indirizzo principale. Utilizza sempre i metodi dedicati (`setAsPrimaryAddress`) per gestire questa logica.

3. **Sfrutta gli scope di query**: Gli scope di query forniti dal trait permettono di effettuare ricerche avanzate. Utilizzali invece di implementare logiche personalizzate.

4. **Utilizza il form schema standard**: Per mantenere coerenza nell'UI, utilizza sempre il form schema fornito da `AddressResource` per i form Filament.

5. **Estendi le funzionalità**: Se necessario, estendi il trait con metodi specifici per il tuo dominio, mantenendo la compatibilità con le funzionalità base.

## Riferimenti

- [Modello Address](raccolta-architettura-parte-a.md#address-e9885ff4f1)
- [Documentazione Laravel Eloquent Traits](https://laravel.com/docs/10.x/eloquent-traits)
- [Pattern Relazioni Polimorfe](raccolta-architettura-parte-a.md#morphs-relationship-patterns-0dee430a1a)
- [Risorsa Filament per Address](raccolta-interfaccia.md#address-resource-a220b4c29b)


<a id="translation-fc71919ba9"></a>

## translation

Fonte `translation.md`

# Translation Audit Report - [DATE]

## Executive Summary

Comprehensive translation audit conducted on <nome progetto> project, focusing on the User module's LoginWidget component. Identified and resolved missing translation files that were causing potential runtime errors.

## Key Findings

### Critical Issue Resolved
- **Missing Translation Files**: `Modules/User/lang/{locale}/messages.php`
- **Impact**: LoginWidget using undefined translation keys
- **Affected Languages**: Italian, English, German
- **Resolution**: Complete translation files created for all supported languages

### Translation Usage Analysis
The LoginWidget component relies on the following translation keys:
```php
'user::messages.credentials_incorrect'
'user::messages.login_success'
'user::messages.validation_error'
'user::messages.login_error'
```

## Files Created

### New Translation Files
1. `laravel/Modules/User/lang/it/messages.php` - Italian translations
2. `laravel/Modules/User/lang/en/messages.php` - English translations
3. `laravel/Modules/User/lang/de/messages.php` - German translations

### Documentation Updates
1. `laravel/Modules/User/docs/login-widget-translation-audit.md` - Detailed audit report
2. `docs/translation-audit-[DATE].md` - This global summary

## Translation Architecture

### Namespace Strategy
The User module employs a modular translation namespace approach:

- `user::auth.*` - General authentication translations
- `user::messages.*` - Widget-specific messages (NEW)
- `user::fields.*` - Form field labels
- `user::actions.*` - Action button labels

This separation provides:
- **Isolation**: Changes don't affect other components
- **Clarity**: Purpose-specific translation grouping
- **Maintainability**: Easier to locate and update specific translations

### Complete Translation Structure
Each `messages.php` file includes:
- Core authentication messages (required by LoginWidget)
- Session management messages
- Security-related messages
- System error messages
- Password management messages
- Email verification messages
- Profile management messages
- Generic success/error/warning messages
- Validation messages

## Quality Assurance Process

### Multi-Language Consistency
All translation files maintain:
- Identical key structure across languages
- Appropriate cultural adaptations
- Consistent tone and terminology
- Professional medical context awareness

### Robustness Features
Translation files include extra messages beyond immediate needs to:
- Prevent future missing translation errors
- Support planned feature expansions
- Provide comprehensive message coverage
- Enable rapid development of new features

## Integration Points

### Module Documentation
- **Primary**: [User Module Login Widget Audit](../../../../User/docs/wiki/reference/raccolta-verifiche.md#login-widget-translation-audit-bb9e15418f)
- **Supporting**: [Widget Translation Rules](../../../../User/docs/wiki/reference/raccolta-interfaccia.md#widget-translation-rules-b811beb475)
- **Architecture**: [User Authentication Documentation](../../../../User/docs/wiki/reference/raccolta-strumenti.md#authentication-f89a2e8f1e)

### Development Standards
This audit reinforces the following project standards:
- **Never use hardcoded strings** in widgets or components
- **Always check translation file existence** before using translation keys
- **Create translations for all supported languages** simultaneously
- **Document translation decisions** in module-specific docs
- **Maintain bidirectional documentation links**

## Prevention Strategies

### Automated Checks
Recommendations for preventing similar issues:
1. **Linting Rules**: Implement checks for undefined translation keys
2. **CI/CD Integration**: Verify translation completeness in deployment pipeline
3. **Developer Guidelines**: Clear namespace conventions and usage patterns
4. **Template System**: Standardized translation file templates for new components

### Documentation Standards
- **Module Memory**: Docs folders serve as project memory and must be updated
- **Systematic Auditing**: Complete analysis rather than partial fixes
- **Cross-Linking**: Maintain bidirectional documentation relationships
- **Pattern Recognition**: Document patterns for future reference

## Impact Assessment

### Immediate Benefits
- ✅ Eliminated potential runtime translation errors
- ✅ Improved LoginWidget reliability across languages
- ✅ Enhanced user experience consistency
- ✅ Strengthened project documentation

### Long-term Benefits
- 🚀 Foundation for robust multi-language support
- 🚀 Reduced future development time for translation features
- 🚀 Improved maintainability of authentication components
- 🚀 Enhanced developer experience with clear translation patterns

## Philosophical Approach

### Documentation as Memory
This audit exemplifies the project philosophy that:
- **Documentation folders are the project's memory**
- **Systematic analysis prevents recurring issues**
- **Complete solutions are better than partial fixes**
- **Knowledge sharing enables team effectiveness**

### Quality Over Speed
The comprehensive approach taken demonstrates:
- **Thoroughness in problem resolution**
- **Attention to multi-language requirements**
- **Commitment to code quality and reliability**
- **Investment in long-term maintainability**

## Related Documentation

### Module Level
- [User Module Translation Guidelines](../../../../User/docs/wiki/reference/raccolta-interfaccia.md#widget-translation-rules-b811beb475)
- [User Module Authentication](../../../../User/docs/wiki/reference/raccolta-strumenti.md#authentication-f89a2e8f1e)
- [Widget Development Standards](../../../../User/docs/widgets)

### Project Level
- [Translation Standards](translation-standards.md)
- [Code Quality Guidelines](code-quality-guidelines.md)
- [Development Best Practices](development-best-practices.md)

## Conclusion

This translation audit successfully resolved critical missing translation files while establishing robust patterns for future development. The comprehensive approach ensures long-term project health and demonstrates the value of systematic analysis and documentation.

The audit serves as a template for future translation audits and reinforces the importance of maintaining the documentation folders as the project's institutional memory.

*Audit conducted: [DATE]*
*Next review: As needed for new components*


<a id="update-coordinates-refactoring-completed-f71923c60b"></a>

## Refactoring Update Coordinates Bulk Action

Fonte `update-coordinates-refactoring-completed.md` · stato draft

**Date**: 18 Dicembre 2025
**Status**: ✅ Completed
**Module**: TechPlanner → Geo
**Refactoring Type**: Clean Code Architecture Improvement

#### Problem Identified

The `ListClients` page in the TechPlanner module had an inline bulk action `updateCoordinates` that violated clean code principles:

1. **Tight Coupling**: Business logic was embedded directly in the UI layer
2. **No Reusability**: The action could not be reused across different resources
3. **Architecture Violation**: Mixed concerns between UI presentation and business logic
4. **Maintenance Issues**: Changes required modifying the resource file directly

#### Solution Implemented

Applied the proper Laraxot architecture pattern using:

##### Components Created

1. **QueueableAction**: `Modules\Geo\Actions\UpdateClientCoordinatesBulkAction`
   - Contains the core business logic for updating client coordinates
   - Uses Spatie QueueableAction pattern for proper business logic separation
   - Handles collections of Client models efficiently
   - Manages database transactions and error handling

2. **FilamentAction**: `Modules\Geo\Filament\Actions\UpdateClientCoordinatesBulkAction`
   - Provides the UI integration for Filament bulk actions
   - Follows XotBase extension pattern
   - Calls the QueueableAction for business logic
   - Handles user notifications and feedback

3. **Refactored Resource**: `Modules\TechPlanner\app\Filament\Resources\ClientResource\Pages\ListClients.php`
   - Replaced inline bulk action with reusable Filament action
   - Maintains the same user experience
   - Follows clean code principles

#### Benefits Achieved

##### 1. **Separation of Concerns**
- UI logic handled by Filament Action
- Business logic handled by QueueableAction
- Clear responsibility boundaries

##### 2. **Reusability**
- Same action can be used across different resources
- Consistent behavior throughout the application
- Reduced code duplication

##### 3. **Maintainability**
- Business logic changes only require updating one file
- Easier to test individual components
- Cleaner resource files

##### 4. **Scalability**
- Action can be queued for large datasets
- Proper error handling and transaction management
- Follows established architectural patterns

##### 5. **Testability**
- Each component can be tested independently
- Mocking dependencies is easier
- Clear input/output contracts

#### Code Quality Verification

✅ **PHPStan Level 10**: All files pass static analysis
✅ **Type Safety**: Proper return types and parameter validation
✅ **Architecture Compliance**: Follows XotBase extension rules
✅ **Documentation**: Updated with new architecture patterns

#### Usage Pattern

After refactoring, the action can be used in any resource:

```php
use Modules\Geo\Filament\Actions\UpdateClientCoordinatesBulkAction;

public function getTableBulkActions(): array
{
    return [
        UpdateClientCoordinatesBulkAction::make(),
    ];
}
```

#### Files Modified/Added

##### Added:
- `Modules/Geo/Actions/UpdateClientCoordinatesBulkAction.php` - QueueableAction
- `Modules/Geo/Filament/Actions/UpdateClientCoordinatesBulkAction.php` - Filament Action
- `Modules/Geo/docs/bulk-coordinate-updates.md` - Architecture documentation

##### Modified:
- `Modules/TechPlanner/app/Filament/Resources/ClientResource/Pages/ListClients.php` - Refactored to use new action
- `Modules/Geo/docs/00-index.md` - Updated documentation index

#### Architecture Compliance

This refactoring aligns with:
- **Laraxot Philosophy**: Proper separation of concerns
- **Clean Code Principles**: Single responsibility, reusability
- **DRY + KISS**: Elimination of duplicate code patterns
- **Spatie QueueableAction Pattern**: Proper business logic implementation
- **Filament Best Practices**: XotBase extension pattern

#### Future Considerations

- The action can be extended for other model types (not just Client)
- Queueing capabilities available for large bulk operations
- Error reporting can be enhanced with more detailed logging
- Action can be configured with additional options for different use cases

---

title: "update coordinates refactoring completed"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "update coordinates refactoring completed"
issues: []
discussions: []
*Documento conforme agli standard Laraxot - DRY + KISS + SOLID*

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Refactoring Update Coordinates Bulk Action
2. **FilamentAction**: `Modules\Geo\Filament\Actions\UpdateCoordinatesBulkAction`
   - Follows XotBase extension pattern (extends `XotBaseBulkAction`)
   - Delegates per-record logic to `Modules\Geo\Actions\UpdateCoordinatesAction` (nothing in the repo calls `UpdateClientCoordinatesBulkAction` today)
        'updateCoordinates' => UpdateCoordinatesBulkAction::make('updateCoordinates'),
- `Modules/Geo/app/Actions/UpdateClientCoordinatesBulkAction.php` - QueueableAction
- `Modules/Geo/app/Filament/Actions/UpdateCoordinatesBulkAction.php` - Filament Action
~~~~~~

</details>


<a id="readme-02c82d417b"></a>

## Script PHP di Utilità

Fonte `utils/php/README.md` · stato draft

Questa directory contiene script PHP di utilità per il progetto.

#### Script Disponibili

##### add_strict_types.php

Questo script aggiunge automaticamente la dichiarazione `declare(strict_types=1);` a tutti i file PHP del progetto che non la contengono già.

###### Utilizzo
```bash
php add_strict_types.php
```

###### Funzionalità
- Cerca ricorsivamente tutti i file PHP nel progetto
- Aggiunge `declare(strict_types=1);` dopo il tag `<?php` se non è già presente
- Esclude automaticamente le directory:
  - vendor
  - node_modules
  - storage
  - bootstrap/cache

###### Best Practices
- Eseguire questo script dopo aver aggiunto nuovi file PHP
- Mantenere `declare(strict_types=1);` in tutti i file PHP del progetto
- Non modificare manualmente i file nella directory vendor

#### Regole Generali per gli Script PHP

1. Tutti gli script PHP devono:
   - Iniziare con `declare(strict_types=1);`
   - Seguire le PSR-12 coding standards
   - Includere commenti appropriati
   - Essere collocati in questa directory

2. Struttura delle Directory:
   - `/bashscripts/utils/php/` - Script PHP di utilità
   - `/bashscripts/utils/php/tests/` - Test per gli script
   - `/bashscripts/utils/php/docs/` - Documentazione aggiuntiva

3. Convenzioni di Denominazione:
   - Nomi file: snake_case.php
   - Nomi classi: PascalCase
   - Nomi funzioni: camelCase

4. Documentazione:
   - Ogni script deve avere un commento di intestazione che ne descrive lo scopo
   - Includere esempi di utilizzo nel README
   - Documentare eventuali dipendenze


<a id="verification-report-3ff5251f39"></a>

## Verification Report - Compliance and XotBase Refactoring

Fonte `verification-report.md` · stato draft

Testo uguale o quasi a [verification report](#verification-report-8cdc88fe24), [GSD (Get Shit Done) Integration Guide](raccolta-funzionalita.md#readme-c6d2e26c4b). Originale: `git cat-file -p cdca5bc06178558c9a9351da5a6375870f589345`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Geo/docs/wiki/reference/raccolta-funzionalita-parte-b.md`.


<a id="verification-report-8cdc88fe24"></a>

## verification report

Fonte `verification_report.md`

# Verification Report - Compliance and XotBase Refactoring

**Date**: 2025-12-18
**Modules**: Geo, Notify
**Status**: ✅ Verified and Compliant

## Overview

This report verifies the compliance of Bulk Actions with strict Filament extension rules and clean code standards.

## Refactoring Actions

### ✅ UpdateCoordinatesBulkAction (Modules/Geo)
-   **Inheritance**: Now extends `Modules\Xot\Filament\Tables\Actions\XotBaseBulkAction` (was `Filament\Actions\BulkAction`).
-   **Method Conflict**: Renamed internal notification methods to `dispatchSuccessNotification` / `dispatchErrorNotification` to avoid conflict with public `Action::sendSuccessNotification`.
-   **Strict Typing**: Verified array return types and absence of `mixed`.
-   **Documentation**: Created `FILAMENT_EXTENSION_RULES.md` in `Modules/Geo/docs` and `Modules/Notify/docs`.

### ✅ SendRecordsNotificationBulkAction (Modules/Notify)
-   **Inheritance**: Already compliant (`XotBaseBulkAction`).
-   **Naming**: Plural naming convention verified.
-   **Delegation**: Logic delegated to `SendRecordNotificationAction`.

## Quality Gates

### ✅ PHPStan Level 10
-   **Result**: 0 Errors.
-   **Scope**: `Modules/Geo`, `Modules/Notify`.
-   **Note**: Resolved type inference issue by ensuring fluent chain includes `label()`.

### ✅ Architecture Principles
-   **DRY**: Common logic reused.
-   **KISS**: Simplified Actions.
-   **LaraXot**: Proper use of Base classes.

## Conclusion

All active Bulk Actions in the scope are now compliant with the strict architectural rules imposed.

---
title: "verification report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "verification report"
issues: []
discussions: []
**Verified by**: iFlow CLI


<a id="windsurf-enums-72e6eef706"></a>

## Regole per gli Enum nel Modulo Geo (Windsurf)

Fonte `windsurf-enums.md` · stato draft

#### Obiettivo
Utilizzare SEMPRE enum PHP 8.1+ per tutti i campi "tipo" e "stato" (es. ComuneTypeEnum, ProvinciaTypeEnum, ecc.), MAI costanti stringa o integer.

#### Definizione
```php
namespace Modules\Geo\Enums;

use Filament\Support\Contracts\HasLabel;

enum ComuneTypeEnum: string implements HasLabel
{
    case CAPOLUOGO = 'capoluogo';
    case COMUNE = 'comune';
    case FRAZIONE = 'frazione';

    public function getLabel(): string
    {
        return match($this) {
            self::CAPOLUOGO => 'Capoluogo',
            self::COMUNE => 'Comune',
            self::FRAZIONE => 'Frazione',
        };
    }
}
```

#### Regole
- Usare SEMPRE l'enum per i campi tipo/stato nei modelli
- Cast automatico Eloquent:
  ```php
  protected $casts = [
      'type' => ComuneTypeEnum::class,
  ];
  ```
- In Filament, usare l'enum per:
  - Opzioni Select, Radio, CheckboxList
  - Colonne Table/Badge (label e colore)
  - Policies e scoping
- MAI usare costanti tipo `public const TYPE_CAPOLUOGO = 'capoluogo'` (deprecato)
- Documentare sempre l'uso dell'enum in ogni modulo

#### Best Practice Filament
- Implementare HasLabel per label UI
- Usare l'enum direttamente in Select/Radio/Badge:
  ```php
  Select::make('type')->options(ComuneTypeEnum::class)
  ```
- Vedi: [Filament Enums Docs](mdc:https:/filamentphp.com/docs/3.x/support/enums)

#### Collegamenti
- [Implementazione Enum](mdc:enums-implementation.md)
- [Best Practices Enum](mdc:enums-best-practices.md)
- [Filament Enums](mdc:https:/filamentphp.com/docs/3.x/support/enums)

---
**Questa regola è OBBLIGATORIA per tutti i moduli che gestiscono tipi o stati.**


<a id="windsurf-rules-update-aacef88605"></a>

## windsurf rules update

Fonte `windsurf-rules-update.md`

# Windsurf Rules Update - Forbidden Documentation Directories

## Rule to Add to .windsurf/rules/

```mdc
# Forbidden Documentation Directories Rule

## Critical Rule
The following documentation directories are ABSOLUTELY FORBIDDEN in Laraxot projects:
- `/var/www/html/_bases/base_*/docs`
- `/var/www/html/_bases/base_*/laravel/docs`

## Mandatory Rules
- Documentation belongs ONLY in docs_project/ folder at project root
- Laravel framework documentation should not be duplicated in projects
- Module-specific documentation belongs in Modules/{ModuleName}/docs/
- Never create docs/ folders in project root or laravel/ directory

## Correct Structure
✅ /var/www/html/_bases/base_*/docs_project/ (project documentation)
✅ /var/www/html/_bases/base_*/laravel/Modules/{Module}/docs/ (module documentation)
❌ /var/www/html/_bases/base_*/docs (FORBIDDEN)
❌ /var/www/html/_bases/base_*/laravel/docs (FORBIDDEN)

## Priority
ABSOLUTE CRITICAL - Documentation organization is fundamental
```

## Actions Completed

1. ✅ Removed forbidden `../docs` directory
2. ✅ Removed forbidden `../laravel/docs` directory
3. ✅ Moved all content to appropriate location in `docs_project/`
4. ✅ Created rule documentation
5. ✅ Updated AI memories with this critical rule

## Validation

```bash
# Verify forbidden directories are removed
ls -la ../docs          # Should not exist
ls -la ../laravel/docs  # Should not exist

# Verify content moved to correct location
ls -la ../docs_project/ # Should contain moved files
```

The forbidden documentation directories have been successfully removed and the rule has been documented and implemented.


<a id="windsurf-eb3eeb79a2"></a>

## Entità Geografiche - Windsurf

Fonte `windsurf.md` · stato draft

#### Overview
Le entità geografiche sono state centralizzate nel modulo Geo per seguire i principi di DRY e Single Responsibility. Questo documento descrive come utilizzare queste entità in Windsurf.

#### Modelli

##### Region
```php
use Modules\Geo\Models\Region;

// Recupero di una regione
$region = Region::find(1);

// Recupero con relazioni
$region = Region::with('provinces.cities.caps')->find(1);

// Creazione
$region = Region::create([
    'name' => 'Lombardia',
    'code' => 'LO'
]);
```

##### Province
```php
use Modules\Geo\Models\Province;

// Recupero di una provincia
$province = Province::find(1);

// Recupero con relazioni
$province = Province::with('region', 'cities.caps')->find(1);

// Creazione
$province = Province::create([
    'name' => 'Milano',
    'code' => 'MI',
    'region_id' => 1
]);
```

##### City
```php
use Modules\Geo\Models\City;

// Recupero di una città
$city = City::find(1);

// Recupero con relazioni
$city = City::with('province.region', 'caps')->find(1);

// Creazione
$city = City::create([
    'name' => 'Milano',
    'province_id' => 1
]);
```

##### Cap
```php
use Modules\Geo\Models\Cap;

// Recupero di un CAP
$cap = Cap::find(1);

// Recupero con relazioni
$cap = Cap::with('city.province.region')->find(1);

// Creazione
$cap = Cap::create([
    'code' => '20100',
    'city_id' => 1
]);
```

#### Query Builder

##### Ricerca per Nome
```php
$regions = Region::where('name', 'like', '%Lomb%')->get();
$provinces = Province::where('name', 'like', '%Mil%')->get();
$cities = City::where('name', 'like', '%Mil%')->get();
```

##### Ricerca per Codice
```php
$region = Region::where('code', 'LO')->first();
$province = Province::where('code', 'MI')->first();
$cap = Cap::where('code', '20100')->first();
```

##### Ricerca Gerarchica
```php
// Trova tutte le città di una regione
$cities = City::whereHas('province.region', function($query) {
    $query->where('code', 'LO');
})->get();

// Trova tutti i CAP di una provincia
$caps = Cap::whereHas('city.province', function($query) {
    $query->where('code', 'MI');
})->get();
```

#### Relazioni

##### One-to-Many
```php
// Da Region a Province
$provinces = $region->provinces;

// Da Province a City
$cities = $province->cities;

// Da City a Cap
$caps = $city->caps;
```

##### Belongs-To
```php
// Da Province a Region
$region = $province->region;

// Da City a Province
$province = $city->province;

// Da Cap a City
$city = $cap->city;
```

#### Eager Loading

##### Caricamento Completo
```php
$regions = Region::with([
    'provinces.cities.caps',
    'provinces.cities' => function($query) {
        $query->orderBy('name');
    }
])->get();
```

##### Caricamento Condizionale
```php
$regions = Region::with(['provinces' => function($query) {
    $query->where('code', 'MI');
}])->get();
```

#### Validazione

##### Rules
```php
$rules = [
    'name' => 'required|string|max:255',
    'code' => 'required|string|size:2|unique:regions,code',
    'region_id' => 'required|exists:regions,id'
];
```

##### Custom Validation
```php
use Illuminate\Validation\Rule;

$rules = [
    'code' => [
        'required',
        'string',
        'size:2',
        Rule::unique('provinces')->where(function ($query) {
            return $query->where('region_id', $this->region_id);
        })
    ]
];
```

#### Eventi

##### Model Events
```php
Region::creating(function($region) {
    $region->code = strtoupper($region->code);
});

Province::saving(function($province) {
    $province->code = strtoupper($province->code);
});
```

##### Observers
```php
class RegionObserver
{
    public function creating(Region $region)
    {
        $region->code = strtoupper($region->code);
    }
}
```

#### Scopes

##### Local Scopes
```php
public function scopeInRegion($query, $regionCode)
{
    return $query->whereHas('region', function($q) use ($regionCode) {
        $q->where('code', $regionCode);
    });
}
```

##### Global Scopes
```php
protected static function booted()
{
    static::addGlobalScope('active', function ($query) {
        $query->where('active', true);
    });
}
```

#### Collections

##### Filtering
```php
$regions = Region::all()->filter(function($region) {
    return $region->provinces->count() > 5;
});
```

##### Mapping
```php
$regionNames = Region::all()->map(function($region) {
    return [
        'id' => $region->id,
        'name' => $region->name,
        'province_count' => $region->provinces->count()
    ];
});
```

#### API Resources

##### Single Resource
```php
class RegionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'provinces' => ProvinceResource::collection($this->provinces)
        ];
    }
}
```

##### Collection Resource
```php
class RegionCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection,
            'meta' => [
                'total' => $this->collection->count()
            ]
        ];
    }
}
```

#### Testing

##### Unit Tests
```php
public function test_region_has_provinces()
{
    $region = Region::factory()->create();
    $province = Province::factory()->create(['region_id' => $region->id]);
    
    $this->assertTrue($region->provinces->contains($province));
}
```

##### Feature Tests
```php
public function test_can_create_region_with_province()
{
    $response = $this->postJson('/api/regions', [
        'name' => 'Lombardia',
        'code' => 'LO',
        'provinces' => [
            ['name' => 'Milano', 'code' => 'MI']
        ]
    ]);
    
    $response->assertStatus(201);
    $this->assertDatabaseHas('regions', ['code' => 'LO']);
    $this->assertDatabaseHas('provinces', ['code' => 'MI']);
}
```

#### Performance

##### Indici
```php
Schema::table('provinces', function (Blueprint $table) {
    $table->index(['region_id', 'code']);
});
```

##### Caching
```php
$regions = Cache::remember('regions', 3600, function () {
    return Region::with('provinces')->get();
});
```

##### Chunking
```php
Region::chunk(100, function ($regions) {
    foreach ($regions as $region) {
        // Process
    }
});
```

#### Security

##### Mass Assignment
```php
protected $fillable = [
    'name',
    'code',
    'region_id'
];
```

##### Hidden Attributes
```php
protected $hidden = [
    'created_at',
    'updated_at'
];
```

##### Accessors & Mutators
```php
public function getFullNameAttribute()
{
    return "{$this->name} ({$this->code})";
}

public function setCodeAttribute($value)
{
    $this->attributes['code'] = strtoupper($value);
}
```

<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// @phpstan-ignore trait.unused (supporto test Geo usato da TerritorialLevelTest, PHPStan non vede il consumer Pest)
trait EnsuresGeoDatabaseSchema
{
    protected static bool $geoSchemaBootstrapped = false;

    protected function ensureGeoSchema(): void
    {
        if (self::$geoSchemaBootstrapped) {
            return;
        }

        $schema = Schema::connection('geo');

        if (! $schema->hasTable('states')) {
            $schema->create('states', function (Blueprint $table): void {
                $table->id();
                $table->string('state');
                $table->string('state_code', 10);
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('counties')) {
            $schema->create('counties', function (Blueprint $table): void {
                $table->id();
                $table->string('county');
                $table->string('county_code', 10)->nullable();
                $table->foreignId('state_id')->nullable()->constrained('states')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('localities')) {
            $schema->create('localities', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('slug')->nullable();
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->string('postal_code', 20)->nullable();
                $table->foreignId('county_id')->nullable()->constrained('counties')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('place_types')) {
            $schema->create('place_types', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('places')) {
            $schema->create('places', function (Blueprint $table): void {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->text('description')->nullable();
                $table->foreignId('place_type_id')->nullable()->constrained('place_types')->nullOnDelete();
                $table->foreignId('locality_id')->nullable()->constrained('localities')->nullOnDelete();
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->string('address')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('website')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        } else {
            $schema->table('places', function (Blueprint $table) use ($schema): void {
                if (! $schema->hasColumn('places', 'name')) {
                    $table->string('name')->nullable();
                }
                if (! $schema->hasColumn('places', 'slug')) {
                    $table->string('slug')->nullable();
                }
                if (! $schema->hasColumn('places', 'description')) {
                    $table->text('description')->nullable();
                }
                if (! $schema->hasColumn('places', 'place_type_id')) {
                    // La migrazione vera crea `place_types.id` con increments(): la chiave esterna deve avere lo stesso tipo.
                    $table->unsignedInteger('place_type_id')->nullable();
                    $table->foreign('place_type_id')->references('id')->on('place_types')->nullOnDelete();
                }
            });
        }

        if (! $schema->hasTable('addresses')) {
            $schema->create('addresses', function (Blueprint $table): void {
                $table->id();
                $table->morphs('model');
                $table->string('name')->nullable();
                $table->text('description')->nullable();
                $table->string('route')->nullable();
                $table->string('street_number')->nullable();
                $table->string('postal_code')->nullable();
                $table->string('locality')->nullable();
                $table->string('administrative_area_level_1')->nullable();
                $table->string('country', 2)->default('IT');
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->text('formatted_address')->nullable();
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('territorial_levels')) {
            $schema->create('territorial_levels', function (Blueprint $table): void {
                $table->id();
                $table->string('type', 32);
                $table->string('code');
                $table->string('name');
                $table->string('source')->nullable();
                $table->date('valid_from');
                $table->date('valid_to')->nullable();
                $table->unique(['type', 'code', 'valid_from'], 'territorial_levels_type_code_from_unique');
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('territorial_level_members')) {
            $schema->create('territorial_level_members', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('territorial_level_id')->constrained('territorial_levels');
                $table->string('comune_code', 6);
                $table->string('source')->nullable();
                $table->date('valid_from');
                $table->date('valid_to')->nullable();
                $table->unique(['territorial_level_id', 'comune_code', 'valid_from'], 'territorial_level_members_level_comune_from_unique');
                $table->timestamps();
            });
        }

        if ($schema->hasTable('territorial_levels') && ! $schema->hasColumn('territorial_levels', 'source')) {
            $schema->table('territorial_levels', function (Blueprint $table): void {
                $table->string('source')->nullable();
            });
        }

        if ($schema->hasTable('territorial_level_members') && ! $schema->hasColumn('territorial_level_members', 'source')) {
            $schema->table('territorial_level_members', function (Blueprint $table): void {
                $table->string('source')->nullable();
            });
        }

        self::$geoSchemaBootstrapped = true;
    }
}

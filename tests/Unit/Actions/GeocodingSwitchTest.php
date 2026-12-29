<?php

declare(strict_types=1);

use Modules\Geo\Actions\GetAddressDataFromFullAddressAction;
use Modules\Geo\Tests\TestCase;
use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('spenta nelle impostazioni, la ricerca non chiama fornitori e dice perche', function (): void {
    $this->mock(GetTenantConfigArrayAction::class)->shouldReceive('execute')->with('geo')->andReturn(['enabled' => false]);
    $action = new GetAddressDataFromFullAddressAction;

    Assert::assertNull($action->execute('Via Roma 1, Milano'));
    Assert::assertSame([__('geo::setting.fields.enabled.disabled_error')], $action->getErrors()->all());
});

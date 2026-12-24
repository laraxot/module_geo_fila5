<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Fixtures\Traits;

use Modules\Geo\Models\BaseModel;
use Modules\Geo\Models\Traits\HasAddress;

/**
 * Model fixture for the HasAddress contract.
 */
final class HasAddressesTestModel extends BaseModel
{
    /** @use HasAddress<self> */
    use HasAddress;

    protected $table = 'test_models';

    public $timestamps = false;
}

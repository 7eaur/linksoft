<?php

namespace Facades\XContains\XContains\Enc;

use Illuminate\Support\Facades\Facade;

/**
 * @see \XContains\XContains\Enc\EN
 */
class EN extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'XContains\XContains\Enc\EN';
    }
}

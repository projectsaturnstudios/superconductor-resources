<?php

namespace Superconductor\Capabilities\Resources\Support\Facades;

use Illuminate\Support\Facades\Facade;
use Superconductor\Capabilities\Resources\ResourceRoute;
use Superconductor\Capabilities\Resources\ResourceRegistrar;

/**
 * @method static ResourceRoute resource(string $method, string $class)
 * @method static array getResources()
 * @see ResourceRegistrar
 */
class MCP extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'mcp-resources';
    }
}

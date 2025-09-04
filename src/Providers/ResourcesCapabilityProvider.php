<?php

namespace Superconductor\Capabilities\Resources\Providers;

use ProjectSaturnStudios\LaravelDesignPatterns\Providers\BaseServiceProvider;
use ReflectionClass;
use ReflectionException;
use Superconductor\Capabilities\Resources\ResourceRegistrar;
use Superconductor\Rpc\ProcedureRegistrar;


class ResourcesCapabilityProvider extends BaseServiceProvider
{
    protected array $config = [
        'mcp.capabilities.resources' => __DIR__ .'/../../config/resources.php',

    ];

    protected array $publishable_config = [
        ['key' => 'mcp.capabilities.resources', 'file_path' => 'superconductor.php', 'groups' => ['superconductor', 'superconductor.mcp', 'superconductor.capabilities', 'superconductor.capabilities.resources']],
    ];

    protected array $routes = [
        __DIR__.'/../../routes/procedures.php'
    ];

    protected array $commands = [];

    protected array $bootables = [];

    public function register(): void
    {
        $this->registerConfigs();
        ResourceRegistrar::boot();
    }

}

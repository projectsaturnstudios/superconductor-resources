<?php

namespace Superconductor\Capabilities\Resources;

use Illuminate\Container\Container;

use Illuminate\Container\Attributes\Singleton;
use Superconductor\Capabilities\Resources\Mcp\Capabilities\Resources\Resource;

#[Singleton]
class ResourceRegistrar
{
    protected array $capabilities = [];

    public function __construct(
        protected Container $app,
    ) {}

    public function resource(string $method, string $action): ResourceRoute
    {
        $capability = new ResourceRoute($method, $action, $this);

        $this->capabilities[$method] = $capability;
        return $capability;
    }

    public function getResources(): array
    {
        return $this->capabilities;
    }

    public function getResourcesByUri(): array
    {
        $results = [];

        foreach($this->capabilities as $name => $capability)
        {
            /** @var Resource $class */
            $class = $capability->class;
            $info = $class::getResourceInfo();
            $results[$info['uri']] = $capability;
        }

        return $results;
    }

    public function call($message)
    {

    }

    public static function boot(): void
    {
        app()->singleton('mcp-resources', fn(Container $app) => new static($app));
    }
}

<?php

namespace Superconductor\Capabilities\Resources\Mcp\Capabilities\Resources;

use ReflectionClass;
use Superconductor\Capabilities\Resources\Support\Attributes\ReadableResource;

abstract class Resource
{
    abstract public function handle(): array;

    public static function getResourceDefinition() : ?ReadableResource
    {
        $attribute = (new ReflectionClass(new static))->getAttributes(ReadableResource::class);
        return $attribute[0]->newInstance();
    }

    public static function getResourceInfo(): array
    {
        /** @var ReadableResource $attr */
        return (self::getResourceDefinition())->toDefinition();
    }

    public static function getInfo(): array
    {
        $results = static::getResourceInfo();
        return [
            'uri' => $results['uri'],
            'name' => $results['name'],
        ];
    }
}

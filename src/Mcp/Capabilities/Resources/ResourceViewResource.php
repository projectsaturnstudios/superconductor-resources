<?php

namespace Superconductor\Capabilities\Resources\Mcp\Capabilities\Resources;


abstract class ResourceViewResource extends Resource
{
    protected string $view;

    public function handle(): array
    {
        $details = self::getResourceInfo();
        return [
            'contents' => [
                [
                    'uri' => $details['uri'],
                    'mimeType' => $details['mimeType'],
                    'text' => view($this->view)->render(),
                ]
            ]
        ];
    }
}

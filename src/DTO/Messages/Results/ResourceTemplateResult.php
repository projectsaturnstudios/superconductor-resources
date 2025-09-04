<?php

namespace Superconductor\Capabilities\Resources\DTO\Messages\Results;

use Superconductor\Rpc\DTO\Messages\Outgoing\RpcResult;

class ResourceTemplateResult extends RpcResult
{
    public function toJsonRpc(bool $toString = false): array|string
    {
        $results = [
            "jsonrpc" => "2.0",
            'id' => $this->id,
            'result' => [
                'resourceTemplates' => []
            ]
        ];

        return $toString ? json_encode($results) : $results;
    }
}

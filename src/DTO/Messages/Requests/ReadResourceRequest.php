<?php

namespace Superconductor\Capabilities\Resources\DTO\Messages\Requests;

use Superconductor\Rpc\DTO\Messages\Incoming\RpcRequest;

class ReadResourceRequest extends RpcRequest
{
    public function __construct(
        int $id,
        public readonly string $uri,
        public readonly ?array $_meta = null, // 2025-03-26
    ) {
        parent::__construct(id: $id, method: 'resources/read', params: [
            'uri' => $uri,
        ]);
    }

    public function getUri(): string
    {
        return $this->uri;
    }


    public static function fromRpcRequest(RpcRequest $request): RpcRequest
    {
        return new self(
            $request->id,
            ...$request->params
        );
    }

}

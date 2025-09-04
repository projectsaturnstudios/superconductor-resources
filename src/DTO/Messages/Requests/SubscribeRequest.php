<?php

namespace Superconductor\Capabilities\Resources\DTO\Messages\Requests;

use Superconductor\Rpc\DTO\Messages\Incoming\RpcRequest;
use Superconductor\Rpc\Support\Attributes\UsesRpcRequest;


class SubscribeRequest extends RpcRequest
{
    public function __construct(
        int $id,
        public readonly string $uri,
    ) {
        parent::__construct(id: $id, method: 'resources/subscribe', params: [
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

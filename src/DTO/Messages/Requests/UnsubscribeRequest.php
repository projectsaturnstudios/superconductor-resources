<?php

namespace Superconductor\Capabilities\Resources\DTO\Messages\Requests;

use Superconductor\Rpc\DTO\Messages\Incoming\RpcRequest;

class UnsubscribeRequest extends RpcRequest
{
    public function __construct(
        int $id,
        public readonly string $uri,
    ) {
        parent::__construct(id: $id, method: 'resources/unsubscribe', params: [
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

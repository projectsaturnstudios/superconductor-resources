<?php

namespace Superconductor\Capabilities\Resources\DTO\Messages\Requests;

use Superconductor\Rpc\DTO\Messages\Incoming\RpcRequest;


class ListResourceTemplatesRequest extends RpcRequest
{
    public function __construct(
        int $id,
    ) {
        parent::__construct(id: $id, method: 'resources/templates/list');
    }

    public static function fromRpcRequest(RpcRequest $request): RpcRequest
    {
        return new self($request->id);
    }
}

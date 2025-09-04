<?php

namespace Superconductor\Capabilities\Resources\Rpc\Procedures;

use Superconductor\Rpc\DTO\Messages\Outgoing\RpcResult;
use Superconductor\Rpc\Rpc\Procedures\RpcProcedure;
use Superconductor\Rpc\Support\Attributes\UsesRpcRequest;
use Superconductor\Capabilities\Resources\DTO\Messages\Requests\UnsubscribeRequest;

#[UsesRpcRequest(UnsubscribeRequest::class)]
class UnsubscribeFromResourceProcedure extends RpcProcedure
{
    public function handle(UnsubscribeRequest $request): RpcResult
    {
        return new RpcResult($request->id, []);
    }
}

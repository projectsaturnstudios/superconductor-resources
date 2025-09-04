<?php

namespace Superconductor\Capabilities\Resources\Rpc\Procedures;

use Superconductor\Rpc\DTO\Messages\Outgoing\RpcResult;
use Superconductor\Rpc\Rpc\Procedures\RpcProcedure;
use Superconductor\Rpc\Support\Attributes\UsesRpcRequest;
use Superconductor\Capabilities\Resources\DTO\Messages\Requests\SubscribeRequest;

#[UsesRpcRequest(SubscribeRequest::class)]
class SubscribeToResourceProcedure extends RpcProcedure
{
    public function handle(SubscribeRequest $request): RpcResult
    {
        return new RpcResult($request->id, []);
    }
}

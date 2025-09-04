<?php

namespace Superconductor\Capabilities\Resources\Rpc\Procedures;

use Superconductor\Mcp\Rpc\Procedures\PingProcedure;
use Superconductor\Rpc\DTO\Messages\Incoming\RpcNotification;
use Superconductor\Rpc\Rpc\Procedures\RpcProcedure;
use Superconductor\Rpc\Support\Attributes\UsesRpcRequest;

#[UsesRpcRequest(RpcNotification::class)]
class ResourceListChangedProcedure extends RpcProcedure
{
    public function handle(RpcNotification $request): bool
    {
        return true;
    }
}

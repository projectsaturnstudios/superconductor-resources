<?php

namespace Superconductor\Capabilities\Resources\Rpc\Procedures;

use Superconductor\Capabilities\Resources\Support\Facades\MCP;
use Superconductor\Rpc\DTO\Messages\Outgoing\RpcError;
use Superconductor\Rpc\DTO\Messages\Outgoing\RpcResult;
use Superconductor\Rpc\Enums\RPCErrorCode;
use Superconductor\Rpc\Rpc\Procedures\RpcProcedure;
use Superconductor\Rpc\Support\Attributes\UsesRpcRequest;
use Superconductor\Capabilities\Resources\DTO\Messages\Requests\ReadResourceRequest;

#[UsesRpcRequest(ReadResourceRequest::class)]
class ReadResourceProcedure extends RpcProcedure
{
    public function handle(ReadResourceRequest $request): RpcResult|RpcError
    {
        $resources = MCP::getResourcesByUri();
        $resource = $request->getUri();
        if(!isset($resources[$resource])) return new RpcError($request->id,
            RPCErrorCode::SERVER_ERROR,
            'Resource not found: ' . $resource,
            $request->toJsonRpc()
        );
        $results = $resources[$resource]->execute();

        return new RpcResult($request->id, $results);
    }
}

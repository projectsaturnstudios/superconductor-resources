<?php

namespace Superconductor\Capabilities\Resources\Rpc\Procedures;

use stdClass;
use Superconductor\Capabilities\Resources\DTO\Messages\Requests\ListResourcesRequest;
use Superconductor\Mcp\Servers\MCPServer;
use Superconductor\Rpc\DTO\Messages\Outgoing\RpcError;
use Superconductor\Rpc\DTO\Messages\Outgoing\RpcResult;
use Superconductor\Rpc\Rpc\Procedures\RpcProcedure;
use Superconductor\Rpc\Support\Attributes\UsesRpcRequest;

#[UsesRpcRequest(ListResourcesRequest::class)]
class ListResourcesProcedure extends RpcProcedure
{
    public function handle(ListResourcesRequest $request): RpcResult|RpcError
    {
        $capabilities = [];
        /** @var MCPServer|null $server */
        $server = $request->getAdditionalData()['server'] ?? null;
        if($server) $capabilities = $server->getResources();

        return new RpcResult($request->id, [
            'resources' => empty($capabilities) ? [] : $capabilities,
        ]);
    }
}

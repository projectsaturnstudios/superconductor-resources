<?php

namespace Superconductor\Capabilities\Resources\Rpc\Procedures;

use Superconductor\Rpc\DTO\Messages\Outgoing\RpcError;
use Superconductor\Rpc\DTO\Messages\Outgoing\RpcResult;
use Superconductor\Rpc\Rpc\Procedures\RpcProcedure;
use Superconductor\Rpc\Support\Attributes\UsesRpcRequest;
use Superconductor\Capabilities\Resources\DTO\Messages\Results\ResourceTemplateResult;
use Superconductor\Capabilities\Resources\DTO\Messages\Requests\ListResourceTemplatesRequest;

#[UsesRpcRequest(ListResourceTemplatesRequest::class)]
class ListResourceTemplatesProcedure extends RpcProcedure
{
    public function handle(ListResourceTemplatesRequest $request): RpcResult|RpcError
    {
        return new ResourceTemplateResult($request->id, []);
    }
}

<?php

use Superconductor\Rpc\Support\Facades\RPC;

RPC::method('resources/list', \Superconductor\Capabilities\Resources\Rpc\Procedures\ListResourcesProcedure::class);
RPC::method('resources/read', \Superconductor\Capabilities\Resources\Rpc\Procedures\ReadResourceProcedure::class);
RPC::method('resources/subscribe', \Superconductor\Capabilities\Resources\Rpc\Procedures\SubscribeToResourceProcedure::class);
RPC::method('resources/unsubscribe', \Superconductor\Capabilities\Resources\Rpc\Procedures\UnsubscribeFromResourceProcedure::class);
RPC::method('resources/templates/list', \Superconductor\Capabilities\Resources\Rpc\Procedures\ListResourceTemplatesProcedure::class);
RPC::method('notifications/resources/list_changed', \Superconductor\Capabilities\Resources\Rpc\Procedures\ResourceListChangedProcedure::class);

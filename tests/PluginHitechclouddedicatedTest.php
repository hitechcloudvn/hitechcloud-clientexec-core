<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Tests;

use HiTechCloud\ClientExec\BaseServerPlugin;
use HiTechCloud\ClientExec\Testing\ServerPluginTestCase;

final class PluginHitechclouddedicated extends BaseServerPlugin
{
    public const GROUP = 'dedicated';
    public const TITLE = 'dedicated';
}

final class PluginHitechclouddedicatedTest extends ServerPluginTestCase
{
    protected function pluginClass(): string
    {
        return PluginHitechclouddedicated::class;
    }
}

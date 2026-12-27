<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Tests;

use HiTechCloud\ClientExec\BaseServerPlugin;
use HiTechCloud\ClientExec\Testing\ServerPluginTestCase;

final class PluginHitechcloudstorage extends BaseServerPlugin
{
    public const GROUP = 'storage';
    public const TITLE = 'storage';
}

final class PluginHitechcloudstorageTest extends ServerPluginTestCase
{
    protected function pluginClass(): string
    {
        return PluginHitechcloudstorage::class;
    }
}

<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Tests;

use HiTechCloud\ClientExec\BaseServerPlugin;
use HiTechCloud\ClientExec\Testing\ServerPluginTestCase;

final class PluginHitechcloudcloudserver extends BaseServerPlugin
{
    public const GROUP = 'cloudserver';
    public const TITLE = 'cloudserver';
}

final class PluginHitechcloudcloudserverTest extends ServerPluginTestCase
{
    protected function pluginClass(): string
    {
        return PluginHitechcloudcloudserver::class;
    }
}

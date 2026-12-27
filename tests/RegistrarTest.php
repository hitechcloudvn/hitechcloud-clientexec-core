<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Tests;

use HiTechCloud\ClientExec\BaseRegistrarPlugin;
use HiTechCloud\ClientExec\Testing\RegistrarPluginTestCase;

final class PluginHitechcloud extends BaseRegistrarPlugin
{
}

final class RegistrarTest extends RegistrarPluginTestCase
{
    protected function pluginClass(): string
    {
        return PluginHitechcloud::class;
    }
}

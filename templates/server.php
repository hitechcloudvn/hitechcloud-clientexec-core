<?php

/**
 * HiTechCloud {{TITLE}} for ClientExec — generated from hitechcloud/clientexec-core {{VERSION}}.
 */
if (!class_exists('ServerPlugin')) {
    require_once 'modules/admin/models/ServerPlugin.php';
}
require_once __DIR__ . '/vendor/autoload.php';

class {{CLASS}} extends \HiTechCloud\ClientExec\BaseServerPlugin
{
    public const GROUP = '{{GROUP}}';
    public const TITLE = '{{TITLE}}';
}

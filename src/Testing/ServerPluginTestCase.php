<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Testing;

use HiTechCloud\ClientExec\BaseServerPlugin;
use HiTechCloud\Reseller\Group\Group;
use PHPUnit\Framework\TestCase;

/** Shared tests for every generated ClientExec server plugin (mock HTTP, ClientExec stubbed). */
abstract class ServerPluginTestCase extends TestCase
{
    /** @return class-string<BaseServerPlugin> */
    abstract protected function pluginClass(): string;

    /** @param list<array{0: int, 1: array<mixed>}> $responses */
    protected function plugin(array $responses, ?MockApi &$mock = null, array $pkg = []): BaseServerPlugin
    {
        \UserPackage::$fields = [1 => ['Domain Name' => 'vm1.example.com']];
        $class = $this->pluginClass();
        $class::$params = ['server' => ['variables' => []], 'package' => ['variables' => $pkg + ['product_id' => '3028', 'cycle' => 'a', 'custom' => '{"3656":{"21223":1}}', 'suspend_mode' => 'api']]];
        $p = new $class();
        $mock = new MockApi($responses);
        $p->setApi($mock->api);

        return $p;
    }

    public function testVariablesUseClientExecConventions(): void
    {
        $vars = $this->plugin([])->getVariables();
        foreach (['Name', 'Description', 'API Token', 'Use OTE sandbox', 'Actions', 'package_vars_values'] as $k) {
            self::assertArrayHasKey($k, $vars);
        }
        self::assertTrue($vars['API Token']['encryptable']);
    }

    public function testCreateStoresIdAndPays(): void
    {
        $p = $this->plugin([[200, ['order_num' => 5, 'invoice_id' => 90, 'items' => [['id' => 700000106]]]], [200, ['success' => true]]], $api);
        self::assertStringContainsString('created', $p->doCreate(['userPackageId' => 1]));
        self::assertSame(['POST /order/3028', 'POST /invoice/90/credit'], $api->calls());
        self::assertSame('a', $api->body(0)['cycle']);
        self::assertSame('vm1.example.com', $api->body(0)['domain']);
        self::assertSame('700000106', \UserPackage::$fields[1]['Server Acct Properties']);
        $this->expectException(\CE_Exception::class);
        $p->doCreate(['userPackageId' => 1]);
    }

    public function testUnpaidCreateKeepsIdAndCanBePaidLater(): void
    {
        $p = $this->plugin([[200, ['order_num' => 5, 'invoice_id' => 90, 'items' => [['id' => 7]]]], [402, ['error' => ['not_enough_credit']]], [200, ['success' => true]]], $api);
        try {
            $p->doCreate(['userPackageId' => 1]);
            self::fail('unpaid must fail');
        } catch (\CE_Exception $e) {
            self::assertStringContainsString('not_enough_credit', $e->getMessage());
        }
        self::assertSame('7', \UserPackage::$fields[1]['Server Acct Properties']);
        $p->doPayUpstreamInvoice(['userPackageId' => 1]);
        self::assertSame('POST /invoice/90/credit', $api->calls()[2]);
    }

    public function testSuspendFollowsStrategy(): void
    {
        $p = $this->plugin([[200, ['vms' => [['id' => '1']]]], [200, ['success' => true]]], $api);
        \UserPackage::$fields[1]['Server Acct Properties'] = '55';
        if ($p->group()->suspendStrategy === Group::SUSPEND_UNSUPPORTED) {
            self::assertNotContains('Suspend', $p->getAvailableActions(new \UserPackage(1)));
            $this->expectException(\CE_Exception::class);
        }
        $p->doSuspend(['userPackageId' => 1]);
        self::assertContains($p->group()->suspendStrategy === Group::SUSPEND_VM ? 'POST /service/55/vms/1/suspend' : 'POST /service/55/poweroff', $api->calls());
    }

    public function testLocalSuspendMakesNoCall(): void
    {
        $p = $this->plugin([], $api, ['suspend_mode' => 'local']);
        \UserPackage::$fields[1]['Server Acct Properties'] = '55';
        $p->doSuspend(['userPackageId' => 1]);
        self::assertSame([], $api->calls());
    }

    public function testRenewDeleteAndUpgrade(): void
    {
        $p = $this->plugin([
            [200, ['success' => true, 'invoice_id' => 91]], [200, ['success' => true]],
            [200, ['success' => true, 'invoice_id' => 92]], [200, ['success' => true]],
            [200, ['service' => ['id' => 55, 'status' => 'Active']]], [200, ['success' => true]],
        ], $api, ['product_id' => '3029']);
        \UserPackage::$fields[1]['Server Acct Properties'] = '55';
        $p->doRenewUpstream(['userPackageId' => 1]);
        $p->update(['package' => ['ServerAcctProperties' => '55', 'variables' => ['product_id' => '3029', 'cycle' => 'm']], 'server' => ['variables' => []], 'changes' => ['package' => 'new']]);
        $p->doDelete(['userPackageId' => 1]);
        self::assertSame(['POST /service/55/renew', 'POST /invoice/91/credit', 'POST /service/55/upgrade', 'POST /invoice/92/credit', 'GET /service/55', 'POST /service/55/cancel'], $api->calls());
        self::assertSame('', \UserPackage::$fields[1]['Server Acct Properties']);
    }
}

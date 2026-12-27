<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Testing;

use HiTechCloud\ClientExec\BaseRegistrarPlugin;
use PHPUnit\Framework\TestCase;

/** Shared tests for the generated ClientExec registrar plugin. */
abstract class RegistrarPluginTestCase extends TestCase
{
    /** @return class-string<BaseRegistrarPlugin> */
    abstract protected function pluginClass(): string;

    /** @param list<array{0: int, 1: array<mixed>}> $responses */
    protected function plugin(array $responses, ?MockApi &$mock = null): BaseRegistrarPlugin
    {
        \UserPackage::$fields = [1 => ['Domain Name' => 'shop.vn']];
        $class = $this->pluginClass();
        $class::$params = ['sld' => 'shop', 'tld' => 'vn', 'NumYears' => 2, 'NS' => [['hostname' => 'ns1.a.net'], ['hostname' => 'ns2.a.net']],
            'RegistrantEmailAddress' => 'a@example.com', 'RegistrantFirstName' => 'A', 'RegistrantLastName' => 'B'];
        $p = new $class();
        $mock = new MockApi($responses);
        $p->setApi($mock->api);

        return $p;
    }

    public function testCheckDomain(): void
    {
        $p = $this->plugin([[200, ['available' => true, 'periods' => []]]]);
        self::assertSame(0, $p->checkDomain(['sld' => 'shop', 'tld' => 'vn'])['result'][0]['status']);
    }

    public function testRegisterCreatesContactAndPays(): void
    {
        $p = $this->plugin([[200, ['contact_id' => 11]], [200, ['available' => true, 'periods' => [['id' => '528', 'period' => '1']]]], [200, ['order_num' => 1, 'invoice_id' => 3, 'items' => [['id' => 9]]]], [200, ['success' => true]]], $api);
        $p->doRegister(['userPackageId' => 1]);
        self::assertSame(['POST /contact', 'POST /domain/lookup', 'POST /domain/order', 'POST /invoice/3/credit'], $api->calls());
        self::assertSame(['ns1.a.net', 'ns2.a.net'], $api->body(2)['nameservers']);
        self::assertSame(11, $api->body(2)['registrant']);
    }

    public function testRenewNsLockEpp(): void
    {
        $p = $this->plugin([
            [200, ['domains' => [['id' => 42, 'name' => 'shop.vn']]]], [200, ['success' => true, 'invoice_id' => 8]], [200, ['success' => true]],
            [200, ['success' => true]], [200, ['success' => true]], [200, ['epp_code' => 'ABC']],
        ], $api);
        $p->doRenew(['userPackageId' => 1]);
        $p->setNameServers(['domain' => 'shop.vn', 'ns' => ['ns1.b.net', '', 'ns2.b.net']]);
        $p->setRegistrarLock(['domain' => 'shop.vn', 'lock' => 0]);
        self::assertSame('EPP code: ABC', $p->doSendTransferKey(['userPackageId' => 1]));
        self::assertSame(['GET /domain/name/shop.vn', 'POST /domain/42/renew', 'POST /invoice/8/credit', 'PUT /domain/42/ns', 'PUT /domain/42/reglock', 'GET /domain/42/epp'], $api->calls());
        self::assertSame(2, (int) $api->body(1)['years']);
    }

    public function testDeleteIsRefused(): void
    {
        $this->expectException(\CE_Exception::class);
        $this->plugin([])->doDelete(['userPackageId' => 1]);
    }
}

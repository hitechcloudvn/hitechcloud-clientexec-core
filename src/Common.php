<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec;

use HiTechCloud\Reseller\Api;
use HiTechCloud\Reseller\Config;
use HiTechCloud\Reseller\Exception\ResellerException;
use HiTechCloud\Reseller\Provisioning\OrderResult;

/** Shared helpers for ClientExec server and registrar plugins. */
trait Common
{
    private ?Api $hcApi = null;

    public function setApi(Api $api): void
    {
        $this->hcApi = $api;
    }

    /** Plugin directory name, e.g. hitechcloudcloudserver; ClientExec prefixes variables with plugin_<dir>_. */
    protected function hcName(): string
    {
        return strtolower(substr((new \ReflectionClass(static::class))->getShortName(), 6));
    }

    /** @param array<string, mixed> $vars server or registrar variables */
    protected function hcVar(array $vars, string $name): mixed
    {
        return $vars['plugin_' . $this->hcName() . '_' . str_replace(' ', '_', $name)] ?? null;
    }

    /** @param array<string, mixed> $vars */
    public function hcApi(array $vars): Api
    {
        return $this->hcApi ??= new Api(Config::fromArray([
            'environment' => (string) $this->hcVar($vars, 'Use OTE sandbox') === '1' ? 'ote' : 'production',
            'token' => $this->hcVar($vars, 'API Token'),
            'pay_with_credit' => (string) ($this->hcVar($vars, 'Pay with credit') ?? '1') === '1',
            'user_agent' => 'hitechcloud-clientexec/' . $this->hcName() . ' 0.1.0',
        ]));
    }

    /** Common connection variables. @return array<string, array<string, mixed>> */
    protected function hcConnectionVariables(): array
    {
        return [
            'API Token' => ['type' => 'text', 'description' => 'my.hitechcloud.vn personal access token (hbuat_...)', 'value' => '', 'encryptable' => true],
            'Use OTE sandbox' => ['type' => 'yesno', 'description' => 'Use https://ote.hitechcloud.vn/api (writes are simulated). Turn off for production.', 'value' => '1'],
            'Pay with credit' => ['type' => 'yesno', 'description' => 'Pay upstream invoices from your HiTechCloud account credit.', 'value' => '1'],
        ];
    }

    protected function assertPaid(OrderResult $r, Api $api): void
    {
        if ($r->invoiceId !== null && !$r->invoicePaid && $api->config()->payWithCredit) {
            throw new ResellerException((string) $r->paymentNote);
        }
    }

    /** Wraps reseller errors as CE_Exception (what ClientExec shows to the admin). */
    protected function hcRun(callable $fn): mixed
    {
        try {
            return $fn();
        } catch (\CE_Exception $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new \CE_Exception('HiTechCloud: ' . $e->getMessage());
        }
    }
}

<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec;

use HiTechCloud\Reseller\Exception\ResellerException;
use HiTechCloud\Reseller\Group\Group;
use HiTechCloud\Reseller\Group\GroupRegistry;
use HiTechCloud\Reseller\Provisioning\OrderResult;
use HiTechCloud\Reseller\Provisioning\Provisioner;

/**
 * ClientExec server plugin for one HiTechCloud service group. A generated plugin only sets GROUP and TITLE.
 * The upstream service id is stored in the package's "Server Acct Properties" field.
 */
abstract class BaseServerPlugin extends \ServerPlugin
{
    use Common;

    public const GROUP = '';
    public const TITLE = '';
    public const CYCLES = ['m' => 'Monthly', 'q' => 'Quarterly', 's' => 'Semi-annually', 'a' => 'Annually', 'b' => 'Biennially', 't' => 'Triennially'];

    public $features = ['packageName' => false, 'testConnection' => true, 'showNameservers' => false, 'directlink' => false, 'upgrades' => true];

    public function group(): Group
    {
        return GroupRegistry::get(static::GROUP);
    }

    /** @param array<string, mixed> $args */
    public function provisioner(array $args): Provisioner
    {
        return new Provisioner($this->hcApi($args['server']['variables'] ?? []), $this->group());
    }

    public function getVariables()
    {
        return [
            'Name' => ['type' => 'hidden', 'description' => 'Used by CE to show plugin', 'value' => 'HiTechCloud ' . static::TITLE],
            'Description' => ['type' => 'hidden', 'description' => 'Description viewable by admin in server settings', 'value' => 'Resell HiTechCloud ' . static::TITLE . ' from my.hitechcloud.vn through the HiTechCloud User API'],
        ] + $this->hcConnectionVariables() + [
            'Actions' => ['type' => 'hidden', 'description' => 'Actions', 'value' => 'Create,Delete,Suspend,UnSuspend,RenewUpstream,PayUpstreamInvoice'],
            'package_vars' => ['type' => 'hidden', 'description' => 'Whether package settings are set', 'value' => '1'],
            'package_vars_values' => ['type' => 'hidden', 'description' => 'Package Settings', 'value' => [
                'product_id' => ['type' => 'text', 'label' => 'HiTechCloud product id', 'description' => 'Product id from the HiTechCloud catalogue (GET /category/{id}/product).', 'value' => ''],
                'cycle' => ['type' => 'dropdown', 'multiple' => false, 'getValues' => 'getCycleValues', 'label' => 'HiTechCloud billing cycle', 'description' => 'Must match the billing cycle you sell.', 'value' => 'm'],
                'custom' => ['type' => 'text', 'label' => 'Upstream config options (JSON)', 'description' => 'Optional, e.g. {"3656": {"21223": 1}}', 'value' => ''],
                'suspend_mode' => ['type' => 'dropdown', 'multiple' => false, 'getValues' => 'getSuspendModes', 'label' => 'Suspension', 'description' => 'Local only = upstream keeps running and is billed.', 'value' => 'api'],
            ]],
        ];
    }

    /** @return array<string, string> */
    public function getCycleValues(): array
    {
        return self::CYCLES;
    }

    /** @return array<string, string> */
    public function getSuspendModes(): array
    {
        return ['api' => 'Suspend upstream (fails if the API cannot)', 'local' => 'Local only'];
    }

    public function validateCredentials($args)
    {
    }

    public function testConnection($args)
    {
        $this->hcRun(fn () => $this->hcApi($args['server']['variables'] ?? [])->testConnection());
    }

    public function doCreate($args)
    {
        $up = new \UserPackage($args['userPackageId']);
        $params = $this->buildParams($up);
        $this->create($params);

        return 'HiTechCloud service has been created.';
    }

    /** @param array<string, mixed> $args from buildParams() */
    public function create($args)
    {
        $up = new \UserPackage($args['package']['id']);
        if ((int) ($args['package']['ServerAcctProperties'] ?? 0) > 0) {
            throw new \CE_Exception('This package already has a HiTechCloud service (' . $args['package']['ServerAcctProperties'] . '); nothing was ordered.');
        }
        $vars = (array) ($args['package']['variables'] ?? []);
        $this->hcRun(function () use ($args, $vars, $up) {
            $productId = (int) ($vars['product_id'] ?? 0);
            if ($productId <= 0) {
                throw new ResellerException('Set the HiTechCloud product id in the package settings.');
            }
            $cycle = (string) ($vars['cycle'] ?? 'm');
            if (!isset(self::CYCLES[$cycle])) {
                throw new ResellerException('Invalid HiTechCloud billing cycle.');
            }
            $custom = !empty($vars['custom']) ? json_decode((string) $vars['custom'], true) : [];
            if (!is_array($custom)) {
                throw new ResellerException('Upstream config options must be valid JSON.');
            }
            $prov = $this->provisioner($args);
            $r = $prov->create($productId, $cycle, (string) ($up->getCustomField('Domain Name') ?? ''), $custom);
            $up->setCustomField('Server Acct Properties', (string) $r->firstItemId());
            $up->setCustomField('HiTechCloud Invoice', (string) $r->invoiceId);
            $this->assertPaid($r, $this->hcApi($args['server']['variables'] ?? []));
        });
    }

    public function doSuspend($args)
    {
        $params = $this->buildParams(new \UserPackage($args['userPackageId']));
        if (($params['package']['variables']['suspend_mode'] ?? 'api') !== 'local') {
            $this->hcRun(fn () => $this->provisioner($params)->suspend($this->upstreamId($params)));
        }

        return 'Package has been suspended.';
    }

    public function doUnSuspend($args)
    {
        $params = $this->buildParams(new \UserPackage($args['userPackageId']));
        if (($params['package']['variables']['suspend_mode'] ?? 'api') !== 'local') {
            $this->hcRun(fn () => $this->provisioner($params)->unsuspend($this->upstreamId($params)));
        }

        return 'Package has been unsuspended.';
    }

    public function doDelete($args)
    {
        $up = new \UserPackage($args['userPackageId']);
        $params = $this->buildParams($up);
        $id = (int) ($params['package']['ServerAcctProperties'] ?? 0);
        if ($id > 0) {
            $this->hcRun(function () use ($params, $id) {
                $prov = $this->provisioner($params);
                if (!in_array(strtolower($prov->status($id)), ['cancelled', 'terminated', 'fraud'], true)) {
                    $prov->terminate($id, 'Deleted in ClientExec');
                }
            });
        }
        $up->setCustomField('Server Acct Properties', '');

        return 'HiTechCloud service has been cancelled.';
    }

    /** ClientExec has no renewal hook for server plugins: renew from this admin action (or automate it). */
    public function doRenewUpstream($args)
    {
        $params = $this->buildParams(new \UserPackage($args['userPackageId']));
        $this->hcRun(function () use ($params) {
            $r = $this->provisioner($params)->renew($this->upstreamId($params));
            $this->assertPaid($r, $this->hcApi($params['server']['variables'] ?? []));
        });

        return 'HiTechCloud service has been renewed.';
    }

    public function doPayUpstreamInvoice($args)
    {
        $up = new \UserPackage($args['userPackageId']);
        $params = $this->buildParams($up);
        $invoice = (int) ($up->getCustomField('HiTechCloud Invoice') ?? 0);
        $this->hcRun(function () use ($params, $invoice) {
            if ($invoice <= 0) {
                throw new ResellerException('No HiTechCloud invoice is recorded for this package.');
            }
            $r = $this->provisioner($params)->payIfConfigured(new OrderResult(null, $invoice, [], false, null, []));
            if (!$r->invoicePaid) {
                throw new ResellerException((string) $r->paymentNote);
            }
        });

        return 'HiTechCloud invoice ' . $invoice . ' has been paid.';
    }

    public function doUpdate($args)
    {
        $params = $this->buildParams(new \UserPackage($args['userPackageId']));
        $this->update($params);

        return 'Package has been updated.';
    }

    /** @param array<string, mixed> $args */
    public function update($args)
    {
        if (!isset($args['changes']['package'])) {
            return;
        }
        $vars = (array) ($args['package']['variables'] ?? []);
        $this->hcRun(function () use ($args, $vars) {
            $r = $this->provisioner($args)->changePackage($this->upstreamId($args), (int) ($vars['product_id'] ?? 0), (string) ($vars['cycle'] ?? 'm'));
            $this->assertPaid($r, $this->hcApi($args['server']['variables'] ?? []));
        });
    }

    public function getAvailableActions($userPackage)
    {
        $params = $this->buildParams($userPackage);
        if ((int) ($params['package']['ServerAcctProperties'] ?? 0) <= 0) {
            return ['Create'];
        }
        $actions = ['Delete', 'RenewUpstream', 'PayUpstreamInvoice'];
        if ($this->group()->suspendStrategy !== Group::SUSPEND_UNSUPPORTED || ($params['package']['variables']['suspend_mode'] ?? 'api') === 'local') {
            $actions[] = 'Suspend';
            $actions[] = 'UnSuspend';
        }

        return $actions;
    }

    /** @param array<string, mixed> $args */
    protected function upstreamId(array $args): int
    {
        $id = (int) ($args['package']['ServerAcctProperties'] ?? 0);
        if ($id <= 0) {
            throw new ResellerException('This package has no HiTechCloud service yet.');
        }

        return $id;
    }
}

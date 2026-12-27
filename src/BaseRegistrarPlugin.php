<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec;

use HiTechCloud\Reseller\Domain\Registrar;
use HiTechCloud\Reseller\Exception\ResellerException;

/** ClientExec registrar plugin for HiTechCloud domains. */
abstract class BaseRegistrarPlugin extends \RegistrarPlugin
{
    use Common;

    public $features = ['nameSuggest' => false, 'importDomains' => true, 'importPrices' => false];

    private ?Registrar $registrar = null;

    /** @param array<string, mixed> $params */
    public function registrar(array $params): Registrar
    {
        return $this->registrar ??= new Registrar($this->hcApi($params));
    }

    public function getVariables()
    {
        return [
            'Plugin Name' => ['type' => 'hidden', 'description' => 'How CE sees this plugin', 'value' => 'HiTechCloud'],
        ] + $this->hcConnectionVariables() + [
            'Customer as registrant' => ['type' => 'yesno', 'description' => 'Create a registrant contact from the customer profile (otherwise your account contacts are used).', 'value' => '1'],
            'Supported Features' => ['type' => 'label', 'description' => '* Register, transfer, renew<br>* Nameservers<br>* Registrar lock<br>* Contacts<br>* EPP code<br>* Import domains', 'value' => ''],
            'Actions' => ['type' => 'hidden', 'description' => 'Actions', 'value' => 'Register,Renew,DomainTransferWithPopup (Initiate Transfer),SendTransferKey (Get EPP code),Cancel'],
            'Registered Actions For Customer' => ['type' => 'hidden', 'description' => 'Customer actions', 'value' => 'SendTransferKey (Get EPP code)'],
        ];
    }

    /** @param array<string, mixed> $params */
    private function name(array $params): string
    {
        return strtolower(trim((string) ($params['domain'] ?? ($params['sld'] . '.' . $params['tld']))));
    }

    public function checkDomain($params)
    {
        $domain = strtolower($params['sld'] . '.' . $params['tld']);
        $status = $this->hcRun(fn () => $this->registrar($params)->lookup($domain)['available'] ? 0 : 1);

        return ['result' => [['tld' => $params['tld'], 'domain' => $params['sld'], 'status' => $status]]];
    }

    public function doRegister($params)
    {
        $up = new \UserPackage($params['userPackageId']);
        $this->registerDomain($this->buildRegisterParams($up, $params));
        $up->setCustomField('Registrar Order Id', 'hitechcloud');

        return $up->getCustomField('Domain Name') . ' has been registered.';
    }

    public function registerDomain($params)
    {
        return $this->order($params, null);
    }

    public function doDomainTransferWithPopup($params)
    {
        $up = new \UserPackage($params['userPackageId']);
        $p = $this->buildTransferParams($up, $params);
        $this->transferDomain($p);

        return 'Transfer of ' . $up->getCustomField('Domain Name') . ' has been initiated.';
    }

    public function transferDomain($params)
    {
        return $this->order($params, (string) ($params['eppCode'] ?? $params['epp'] ?? ''));
    }

    /** @param array<string, mixed> $params */
    private function order(array $params, ?string $epp): bool
    {
        return (bool) $this->hcRun(function () use ($params, $epp): bool {
            $reg = $this->registrar($params);
            $domain = $this->name($params);
            $ns = [];
            foreach ((array) ($params['NS'] ?? []) as $n) {
                $ns[] = is_array($n) ? ($n['hostname'] ?? '') : (string) $n;
            }
            $contacts = [];
            if ((string) ($this->hcVar($params, 'Customer as registrant') ?? '1') === '1' && !empty($params['RegistrantEmailAddress'])) {
                $id = $reg->createContact([
                    'firstname' => $params['RegistrantFirstName'] ?? '', 'lastname' => $params['RegistrantLastName'] ?? '', 'companyname' => $params['RegistrantOrganizationName'] ?? '',
                    'email' => $params['RegistrantEmailAddress'], 'phonenumber' => $params['RegistrantPhone'] ?? '', 'country' => $params['RegistrantCountry'] ?? '',
                    'state' => $params['RegistrantStateProvince'] ?? '', 'city' => $params['RegistrantCity'] ?? '', 'address1' => $params['RegistrantAddress1'] ?? '', 'postcode' => $params['RegistrantPostalCode'] ?? '',
                ]);
                $contacts = ['registrant' => $id, 'admin' => $id, 'tech' => $id, 'billing' => $id];
            }
            $years = max(1, (int) ($params['NumYears'] ?? 1));
            $ns = array_values(array_filter($ns));
            $r = $epp === null ? $reg->register($domain, $years, $ns, [], $contacts) : $reg->transfer($domain, $years, $epp, $ns, [], $contacts);
            $this->assertPaid($r, $this->hcApi($params));

            return true;
        });
    }

    public function doRenew($params)
    {
        $up = new \UserPackage($params['userPackageId']);
        $this->renewDomain($this->buildRenewParams($up, $params));

        return $up->getCustomField('Domain Name') . ' has been renewed.';
    }

    public function renewDomain($params)
    {
        return (bool) $this->hcRun(function () use ($params): bool {
            $this->assertPaid($this->registrar($params)->renew($this->name($params), max(1, (int) ($params['NumYears'] ?? 1))), $this->hcApi($params));

            return true;
        });
    }

    public function doCancel($params)
    {
        $up = new \UserPackage($params['userPackageId']);
        $params['domain'] = $up->getCustomField('Domain Name');
        $this->disableRenewal($params);

        return 'Auto-renewal of ' . $params['domain'] . ' has been turned off (a domain cannot be deleted through the API).';
    }

    public function doDelete($params)
    {
        throw new \CE_Exception('Deleting a domain is not available in the HiTechCloud User API; use Cancel to stop its renewal.');
    }

    public function disableRenewal($params)
    {
        $this->setAutorenew($params + ['autorenew' => 0]);
    }

    public function setAutorenew($params)
    {
        $this->hcRun(fn () => $this->registrar($params)->setAutoRenew($this->name($params), (bool) ($params['autorenew'] ?? false)));
    }

    public function getGeneralInfo($params)
    {
        return $this->hcRun(function () use ($params): array {
            $d = $this->registrar($params)->details($this->name($params));
            $d = (array) ($d['domain'] ?? $d);

            return ['id' => $d['id'] ?? '', 'domain' => $this->name($params), 'expiration' => $d['expires'] ?? '', 'registrationstatus' => $d['status'] ?? '',
                'purchasestatus' => $d['status'] ?? '', 'autorenew' => (bool) ($d['autorenew'] ?? false)];
        });
    }

    public function getNameServers($params)
    {
        $ns = $this->hcRun(fn () => $this->registrar($params)->getNameservers($this->name($params)));

        return ['usesDefault' => false, 'hasDefault' => false] + array_values((array) $ns);
    }

    public function setNameServers($params)
    {
        $this->hcRun(function () use ($params) {
            $ns = [];
            foreach ((array) ($params['ns'] ?? []) as $n) {
                if (trim((string) $n) !== '') {
                    $ns[] = trim((string) $n);
                }
            }
            $this->registrar($params)->setNameservers($this->name($params), $ns);
        });
    }

    public function getRegistrarLock($params)
    {
        return (bool) $this->hcRun(fn () => $this->registrar($params)->getLock($this->name($params)));
    }

    public function doSetRegistrarLock($params)
    {
        $up = new \UserPackage($params['userPackageId']);
        $params['domain'] = $up->getCustomField('Domain Name');
        $this->setRegistrarLock($params);

        return 'Registrar lock updated.';
    }

    public function setRegistrarLock($params)
    {
        $this->hcRun(fn () => $this->registrar($params)->setLock($this->name($params), (bool) ($params['lock'] ?? true)));
    }

    public function doSendTransferKey($params)
    {
        $up = new \UserPackage($params['userPackageId']);
        $params['domain'] = $up->getCustomField('Domain Name');

        return 'EPP code: ' . $this->sendTransferKey($params);
    }

    public function sendTransferKey($params)
    {
        return (string) $this->hcRun(fn () => $this->registrar($params)->getEppCode($this->name($params)));
    }

    public function getContactInformation($params)
    {
        return $this->hcRun(function () use ($params): array {
            $c = $this->registrar($params)->getContacts($this->name($params));
            $out = [];
            foreach ((array) ($c['contacts'] ?? $c) as $role => $d) {
                if (!is_array($d)) {
                    continue;
                }
                $type = ucfirst((string) $role);
                foreach (
                    ['firstname' => 'FirstName', 'lastname' => 'LastName', 'companyname' => 'OrganizationName', 'email' => 'EmailAddress', 'phonenumber' => 'Phone',
                    'address1' => 'Address1', 'city' => 'City', 'state' => 'StateProv', 'postcode' => 'PostalCode', 'country' => 'Country'] as $k => $label
                ) {
                    $out[$type][$label] = [$label, (string) ($d[$k] ?? '')];
                }
            }

            return $out;
        });
    }

    public function setContactInformation($params)
    {
        $this->hcRun(function () use ($params) {
            $type = strtolower((string) ($params['type'] ?? 'Registrant'));
            $p = static fn (string $k) => (string) ($params[ucfirst($type) . '_' . $k] ?? '');
            $info = ['firstname' => $p('FirstName'), 'lastname' => $p('LastName'), 'companyname' => $p('OrganizationName'), 'email' => $p('EmailAddress'), 'phonenumber' => $p('Phone'),
                'address1' => $p('Address1'), 'city' => $p('City'), 'state' => $p('StateProv'), 'postcode' => $p('PostalCode'), 'country' => $p('Country')];
            $this->registrar($params)->setContacts($this->name($params), [$type => $info]);
        });
    }

    public function fetchDomains($params)
    {
        return $this->hcRun(function () use ($params): array {
            $data = $this->hcApi($params)->get('domain', ['page' => (int) ($params['next'] ?? 0), 'perpage' => 100]);
            $list = [];
            foreach ((array) ($data['domains'] ?? []) as $d) {
                $parts = explode('.', (string) $d['name'], 2);
                $list[] = ['id' => $d['id'], 'sld' => $parts[0], 'tld' => $parts[1] ?? '', 'exp' => $d['expires'] ?? ''];
            }

            return [$list, ['total' => count($list), 'next' => count($list) === 100 ? (int) ($params['next'] ?? 0) + 1 : null, 'start' => 0, 'end' => count($list), 'numPerPage' => 100]];
        });
    }

    public function getTLDsAndPrices($params)
    {
        throw new \CE_Exception('TLD price import is not implemented by this plugin; set your domain prices in ClientExec (see the price list on my.hitechcloud.vn).');
    }

    public function getDNS($params)
    {
        throw new \CE_Exception('DNS records are managed on my.hitechcloud.vn (HiTechCloud DNS Hosting module), not through this registrar plugin.');
    }

    public function setDNS($params)
    {
        $this->getDNS($params);
    }
}

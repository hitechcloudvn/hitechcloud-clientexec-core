<?php

// Minimal ClientExec stubs so plugins can be unit tested without ClientExec (never loaded by ClientExec).

namespace {
    if (!class_exists('ServerPlugin')) {
        class CE_Exception extends Exception
        {
        }

        class UserPackage
        {
            /** @var array<int, array<string, string>> custom fields per package id */
            public static array $fields = [];

            public function __construct(public $id = 1)
            {
            }

            public function getId()
            {
                return $this->id;
            }

            public function getCustomField($name, $type = null)
            {
                return self::$fields[$this->id][$name] ?? null;
            }

            public function setCustomField($name, $value, $type = null): void
            {
                self::$fields[$this->id][$name] = (string) $value;
            }
        }

        trait CeStubParams
        {
            /** @var array<string, mixed> what buildParams() returns in tests */
            public static array $params = [];

            public function buildParams($userPackage)
            {
                $p = static::$params;
                $p['package']['id'] = $userPackage->getId();
                $p['package']['ServerAcctProperties'] = $userPackage->getCustomField('Server Acct Properties') ?? '';

                return $p;
            }
        }

        #[\AllowDynamicProperties]
        class ServerPlugin
        {
            use CeStubParams;

            public $user;
        }

        #[\AllowDynamicProperties]
        class RegistrarPlugin
        {
            use CeStubParams;

            public $user;

            public function buildRegisterParams($userPackage, $params)
            {
                return static::$params + $params;
            }

            public function buildRenewParams($userPackage, $params)
            {
                return static::$params + $params;
            }

            public function buildTransferParams($userPackage, $params)
            {
                return static::$params + $params;
            }
        }
    }
}

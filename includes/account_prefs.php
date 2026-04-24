<?php

declare(strict_types=1);

/**
 * @return array{notify_orders:bool,notify_promos:bool}
 */
function buynest_account_prefs(): array
{
    if (!isset($_SESSION['buynest_account_prefs']) || !is_array($_SESSION['buynest_account_prefs'])) {
        $_SESSION['buynest_account_prefs'] = [
            'notify_orders' => true,
            'notify_promos' => false,
        ];
    }
    $p = $_SESSION['buynest_account_prefs'];

    return [
        'notify_orders' => !empty($p['notify_orders']),
        'notify_promos' => !empty($p['notify_promos']),
    ];
}

/**
 * @param array{notify_orders?:bool,notify_promos?:bool} $prefs
 */
function buynest_account_prefs_save(array $prefs): void
{
    $_SESSION['buynest_account_prefs'] = [
        'notify_orders' => !empty($prefs['notify_orders']),
        'notify_promos' => !empty($prefs['notify_promos']),
    ];
}

/**
 * @return list<array{id:string,label:string,line1:string,line2:string,city:string,state:string,pincode:string,phone:string,is_default:bool}>
 */
function buynest_account_addresses(): array
{
    if (!isset($_SESSION['buynest_addresses']) || !is_array($_SESSION['buynest_addresses'])) {
        $_SESSION['buynest_addresses'] = [];
    }
    $addrs = $_SESSION['buynest_addresses'];
    if (!is_array($addrs)) {
        return [];
    }
    $out = [];
    foreach ($addrs as $a) {
        if (!is_array($a)) {
            continue;
        }
        $out[] = [
            'id' => (string) ($a['id'] ?? ''),
            'label' => (string) ($a['label'] ?? ''),
            'line1' => (string) ($a['line1'] ?? ''),
            'line2' => (string) ($a['line2'] ?? ''),
            'city' => (string) ($a['city'] ?? ''),
            'state' => (string) ($a['state'] ?? ''),
            'pincode' => (string) ($a['pincode'] ?? ''),
            'phone' => (string) ($a['phone'] ?? ''),
            'is_default' => !empty($a['is_default']),
        ];
    }

    return $out;
}

/**
 * @param array{label:string,line1:string,line2:string,city:string,state:string,pincode:string,phone:string,is_default:bool} $addr
 */
function buynest_account_address_add(array $addr): void
{
    $id = 'addr_' . bin2hex(random_bytes(4));
    $new = [
        'id' => $id,
        'label' => substr(trim((string) ($addr['label'] ?? '')), 0, 30),
        'line1' => substr(trim((string) ($addr['line1'] ?? '')), 0, 100),
        'line2' => substr(trim((string) ($addr['line2'] ?? '')), 0, 100),
        'city' => substr(trim((string) ($addr['city'] ?? '')), 0, 50),
        'state' => substr(trim((string) ($addr['state'] ?? '')), 0, 50),
        'pincode' => substr(trim((string) ($addr['pincode'] ?? '')), 0, 10),
        'phone' => substr(trim((string) ($addr['phone'] ?? '')), 0, 20),
        'is_default' => !empty($addr['is_default']),
    ];

    $addresses = buynest_account_addresses();

    if ($new['is_default']) {
        foreach ($addresses as &$a) {
            $a['is_default'] = false;
        }
        unset($a);
    } elseif (empty($addresses)) {
        $new['is_default'] = true;
    }

    $addresses[] = $new;
    $_SESSION['buynest_addresses'] = $addresses;
}

function buynest_account_address_delete(string $id): void
{
    $addresses = buynest_account_addresses();
    $filtered = [];
    $removedDefault = false;
    foreach ($addresses as $a) {
        if ($a['id'] === $id) {
            if ($a['is_default']) {
                $removedDefault = true;
            }
            continue;
        }
        $filtered[] = $a;
    }
    if ($removedDefault && !empty($filtered)) {
        $filtered[0]['is_default'] = true;
    }
    $_SESSION['buynest_addresses'] = $filtered;
}

function buynest_account_address_set_default(string $id): void
{
    $addresses = buynest_account_addresses();
    foreach ($addresses as &$a) {
        $a['is_default'] = ($a['id'] === $id);
    }
    unset($a);
    $_SESSION['buynest_addresses'] = $addresses;
}

/**
 * @return array{id:string,label:string,line1:string,line2:string,city:string,state:string,pincode:string,phone:string,is_default:bool}|null
 */
function buynest_account_address_default(): ?array
{
    $addresses = buynest_account_addresses();
    foreach ($addresses as $a) {
        if ($a['is_default']) {
            return $a;
        }
    }
    return $addresses[0] ?? null;
}

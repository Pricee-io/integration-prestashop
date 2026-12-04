<?php
/**
 * Pricee.io PrestaShop module
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MIT License
 * that is bundled with this package in the file LICENSE.txt.
 *
 * @author    Pricee.io <hello@pricee.io>
 * @copyright 2026 Pricee.io
 * @license   https://opensource.org/licenses/MIT  MIT License
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

// Nonces of the webhook calls already received (replay protection): the
// primary key makes consuming a nonce atomic, see WebhookService
$sql = [];

$sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'pricee_webhook_nonce` (
    `id_shop` int(10) unsigned NOT NULL,
    `nonce_hash` char(64) NOT NULL,
    `expires_at` int(10) unsigned NOT NULL,
    PRIMARY KEY (`id_shop`, `nonce_hash`),
    KEY `expires_at` (`expires_at`)
) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';

foreach ($sql as $query) {
    if (false == Db::getInstance()->execute($query)) {
        return false;
    }
}

return true;

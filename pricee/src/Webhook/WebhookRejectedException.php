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
declare(strict_types=1);

namespace PriceeIO\Webhook;

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * The whole webhook call is refused: nothing was applied. The code is the
 * HTTP status to answer with.
 */
class WebhookRejectedException extends \RuntimeException
{
}

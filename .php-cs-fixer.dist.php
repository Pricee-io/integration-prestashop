<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PrestaShop\CodingStandards\CsFixer\Config as PrestaShopConfig;

// The PrestaShop validator wants this header in every PHP file, as a /** comment
// right after the opening tag: its license check forbids the blank line that
// blank_line_after_opening_tag (in its coding standard check) adds, the license wins
$header = <<<'TXT'
Pricee.io PrestaShop module

NOTICE OF LICENSE

This source file is subject to the MIT License
that is bundled with this package in the file LICENSE.txt.

@author    Pricee.io <hello@pricee.io>
@copyright 2026 Pricee.io
@license   https://opensource.org/licenses/MIT  MIT License
TXT;

return (new Config())
    ->setRiskyAllowed(true)
    // The PrestaShop validator checks the code with PrestaShop's own standard
    ->setRules(array_merge((new PrestaShopConfig())->getRules(), [
        'header_comment' => ['header' => $header, 'comment_type' => 'PHPDoc', 'location' => 'after_open', 'separate' => 'none'],
        'blank_line_after_opening_tag' => false,
        // The module runs on PHP 7.4 (PrestaShop 1.7.8): no trailing comma after parameters
        'trailing_comma_in_multiline' => ['elements' => ['arrays']],
    ]))
    ->setFinder(
        (new Finder())
            ->in([__DIR__ . '/pricee', __DIR__ . '/tests'])
            ->exclude('vendor')
    )
;

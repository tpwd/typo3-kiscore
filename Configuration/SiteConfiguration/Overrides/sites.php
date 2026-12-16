<?php

declare(strict_types=1);

defined('TYPO3') or die();

// Show one connection key. Keep the legacy fields registered so existing
// site configurations remain readable when saved again.
$GLOBALS['SiteConfiguration']['site']['columns']['kiscore_connection_key'] = [
    'label' => 'LLL:EXT:kiscore/Resources/Private/Language/locallang.xlf:connectionKey.label',
    'description' => 'LLL:EXT:kiscore/Resources/Private/Language/locallang.xlf:connectionKey.description',
    'config' => [
        'type' => 'password',
        'hashed' => false,
    ],
];
$GLOBALS['SiteConfiguration']['site']['columns']['kiscore_site_id'] = [
    'label' => 'LLL:EXT:kiscore/Resources/Private/Language/locallang.xlf:siteId.label',
    'description' => 'LLL:EXT:kiscore/Resources/Private/Language/locallang.xlf:legacy.description',
    'config' => [
        'type' => 'input',
        'eval' => 'trim',
    ],
];

$GLOBALS['SiteConfiguration']['site']['columns']['kiscore_tracking_secret'] = [
    'label' => 'LLL:EXT:kiscore/Resources/Private/Language/locallang.xlf:trackingSecret.label',
    'description' => 'LLL:EXT:kiscore/Resources/Private/Language/locallang.xlf:legacy.description',
    'config' => [
        'type' => 'input',
        'eval' => 'trim',
    ],
];

// Add to showitem list
$GLOBALS['SiteConfiguration']['site']['types']['0']['showitem'] = str_replace(
    'base,',
    'base, kiscore_connection_key,',
    $GLOBALS['SiteConfiguration']['site']['types']['0']['showitem']
);

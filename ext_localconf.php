<?php

use Passionweb\FeatureToggle\Controller\ViewFactoryController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

$GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['setAdditionalTyposcript'] ??= true; // or false;

$GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['extendViewFactoryContent'] ??= true; // or false;


\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScript(
    'feature_toggle',
    'setup',
    '@import "EXT:feature_toggle/Configuration/setup.typoscript"'
);

ExtensionUtility::configurePlugin(
    'FeatureToggle',
    'Viewfactory',
    [
        ViewFactoryController::class => 'init'
    ],
    [
        // Non-cached actions
        ViewFactoryController::class => 'init'
    ],
);
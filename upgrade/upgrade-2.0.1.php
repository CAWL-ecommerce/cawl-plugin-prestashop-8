<?php
/**
 * 2021 CAWL Online Payments
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0).
 * It is also available through the world-wide-web at this URL: https://opensource.org/licenses/AFL-3.0
 *
 * @author    PrestaShop partner
 * @copyright 2021 CAWL Online Payments
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Updates module from previous versions to the version 2.0.1
 * Modify database: Update base URLs in advanced settings
 */
function upgrade_module_2_0_1($module)
{
    $previousShopContext = cawlop_get_shop_context_2_0_1();
    Shop::setContext(Shop::CONTEXT_ALL);

    $sql = 'SELECT * FROM ' . _DB_PREFIX_ . 'configuration WHERE name = "CAWLOP_ADVANCED_SETTINGS"';
    $results = Db::getInstance()->executeS($sql);

    foreach ($results as $result) {
        if (!array_key_exists('value', $result) || empty($result['value'])) {
            continue;
        }

        $advancedSettingsArray = json_decode($result['value'], true);
        $shouldUpdate = false;

        if (array_key_exists('testEndpoint', $advancedSettingsArray)
            && $advancedSettingsArray['testEndpoint'] == 'https://payment.preprod.ca.cawl-solutions.fr') {
            $advancedSettingsArray['testEndpoint'] = 'https://payment.preprod.cawl-solutions.fr';
            $shouldUpdate = true;
        }

        if (array_key_exists('prodEndpoint', $advancedSettingsArray)
            && $advancedSettingsArray['prodEndpoint'] == 'https://payment.ca.cawl-solutions.fr') {
            $advancedSettingsArray['prodEndpoint'] = 'https://payment.cawl-solutions.fr';
            $shouldUpdate = true;
        }

        if (!$shouldUpdate) {
            continue;
        }

        Configuration::updateValue(
            'CAWLOP_ADVANCED_SETTINGS',
            json_encode($advancedSettingsArray),
            false,
            $result['id_shop_group'],
            $result['id_shop']
        );
    }

    cawlop_restore_shop_context_2_0_1($previousShopContext, $module);

    return true;
}

/**
 * Captures the current shop context together with the shop and shop group IDs,
 * so it can be fully restored after switching to Shop::CONTEXT_ALL.
 *
 * @return array
 */
function cawlop_get_shop_context_2_0_1()
{
    return [
        'context' => Shop::getContext(),
        'idShop' => Shop::getContextShopID(),
        'idShopGroup' => Shop::getContextShopGroupID(),
    ];
}

/**
 * Restores a shop context captured by cawlop_get_shop_context_2_0_1().
 * Shop::setContext(Shop::CONTEXT_SHOP) must never be called with a null ID: on PrestaShop 9
 * it throws a TypeError from Shop::getGroupIdFromShopId().
 *
 * @param array $savedShopContext
 * @param Module $module
 *
 * @return void
 */
function cawlop_restore_shop_context_2_0_1(array $savedShopContext, Module $module)
{
    $context = (int) $savedShopContext['context'];

    if ($context === Shop::CONTEXT_ALL) {
        Shop::setContext(Shop::CONTEXT_ALL);

        return;
    }

    if ($context === Shop::CONTEXT_GROUP && !empty($savedShopContext['idShopGroup'])) {
        Shop::setContext(Shop::CONTEXT_GROUP, (int) $savedShopContext['idShopGroup']);

        return;
    }

    Shop::setContext(Shop::CONTEXT_SHOP, cawlop_resolve_shop_id_2_0_1($savedShopContext['idShop'], $module));
}

/**
 * @param int|null $idShop
 * @param Module $module
 *
 * @return int
 */
function cawlop_resolve_shop_id_2_0_1($idShop, Module $module)
{
    if (!empty($idShop)) {
        return (int) $idShop;
    }

    $contextShop = $module->context->shop ?? null;
    if (Validate::isLoadedObject($contextShop)) {
        return (int) $contextShop->id;
    }

    return (int) Configuration::get('PS_SHOP_DEFAULT');
}

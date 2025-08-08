<?php
/**
 * @file
 * d7c_commerce_catalog.features.menu_custom.inc
 */

/**
 * Implements hook_menu_default_menu_custom().
 */
function d7c_commerce_catalog_menu_default_menu_custom() {
  $menus = array();

  // Exported menu: menu-d7c-catalog.
  $menus['menu-d7c-catalog'] = array(
    'menu_name' => 'menu-d7c-catalog',
    'title' => 'Каталог',
    'description' => '',
  );
  // Translatables
  // Included for use with string extractors like potx.
  t('Каталог');


  return $menus;
}

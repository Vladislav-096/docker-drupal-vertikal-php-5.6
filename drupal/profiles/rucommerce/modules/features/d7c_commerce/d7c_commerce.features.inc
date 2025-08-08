<?php
/**
 * @file
 * d7c_commerce.features.inc
 */

/**
 * Implements hook_commerce_product_default_types().
 */
/*function d7c_commerce_commerce_product_default_types() {
  $items = array(
    'product' => array(
      'type' => 'product',
      'name' => 'Catalog product',
      'description' => 'A basic product type.',
      'help' => '',
      'revision' => 0,
    ),
  );
  return $items;
}*/

/**
 * Implements hook_ctools_plugin_api().
 */
function d7c_commerce_ctools_plugin_api($module = NULL, $api = NULL) {
  if ($module == "strongarm" && $api == "strongarm") {
    return array("version" => "1");
  }
}

/**
 * Implements hook_node_info().
 */
function d7c_commerce_node_info() {
  $items = array(
    'product' => array(
      'name' => t('Product'),
      'base' => 'node_content',
      'description' => '',
      'has_title' => '1',
      'title_label' => t('Title'),
      'help' => '',
    ),
  );
  drupal_alter('node_info', $items);
  return $items;
}

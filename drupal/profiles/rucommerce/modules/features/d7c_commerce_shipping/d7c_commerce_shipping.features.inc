<?php
/**
 * @file
 * d7c_commerce_shipping.features.inc
 */

/**
 * Implements hook_ctools_plugin_api().
 */
function d7c_commerce_shipping_ctools_plugin_api($module = NULL, $api = NULL) {
  if ($module == "strongarm" && $api == "strongarm") {
    return array("version" => "1");
  }
}

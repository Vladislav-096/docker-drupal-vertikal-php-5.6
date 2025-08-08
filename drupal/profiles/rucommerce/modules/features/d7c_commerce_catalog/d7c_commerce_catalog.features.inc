<?php
/**
 * @file
 * d7c_commerce_catalog.features.inc
 */

/**
 * Implements hook_ctools_plugin_api().
 */
function d7c_commerce_catalog_ctools_plugin_api($module = NULL, $api = NULL) {
  if ($module == "strongarm" && $api == "strongarm") {
    return array("version" => "1");
  }
  if ($module == "taxonomy_display" && $api == "taxonomy_display") {
    return array("version" => "1");
  }
}

/**
 * Implements hook_views_api().
 */
function d7c_commerce_catalog_views_api($module = NULL, $api = NULL) {
  return array("api" => "3.0");
}
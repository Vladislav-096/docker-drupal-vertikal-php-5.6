<?php
/**
 * @file
 * d7c_commerce_yml.features.inc
 */

/**
 * Implements hook_views_api().
 */
function d7c_commerce_yml_views_api() {
  return array(
    'api' => '3.0',
    'template path' => drupal_get_path('module', 'd7c_commerce_yml') . '/templates',
  );
}
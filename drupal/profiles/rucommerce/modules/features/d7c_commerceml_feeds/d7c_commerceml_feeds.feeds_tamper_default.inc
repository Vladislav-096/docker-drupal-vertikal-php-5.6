<?php
/**
 * @file
 * d7c_commerceml_feeds.feeds_tamper_default.inc
 */

/**
 * Implements hook_feeds_tamper_default().
 */
function d7c_commerceml_feeds_feeds_tamper_default() {
  $export = array();

  $feeds_tamper = new stdClass();
  $feeds_tamper->disabled = FALSE; /* Edit this to true to make a default feeds_tamper disabled initially */
  $feeds_tamper->api_version = 2;
  $feeds_tamper->id = 'd7c_commerceml_feeds_product_nodes-xpathparser_4-find_replace';
  $feeds_tamper->importer = 'd7c_commerceml_feeds_product_nodes';
  $feeds_tamper->source = 'xpathparser:4';
  $feeds_tamper->plugin_id = 'find_replace';
  $feeds_tamper->settings = array(
    'find' => 'import_files',
    'replace' => './sites/default/files/commerceml/import_files',
    'case_sensitive' => 0,
    'word_boundaries' => 0,
    'whole' => 0,
    'regex' => FALSE,
    'func' => 'str_ireplace',
  );
  $feeds_tamper->weight = 0;
  $feeds_tamper->description = 'Convert path to images folder';
  $export['d7c_commerceml_feeds_product_nodes-xpathparser_4-find_replace'] = $feeds_tamper;

  $feeds_tamper = new stdClass();
  $feeds_tamper->disabled = FALSE; /* Edit this to true to make a default feeds_tamper disabled initially */
  $feeds_tamper->api_version = 2;
  $feeds_tamper->id = 'd7c_commerceml_feeds_product_nodes-xpathparser_5-find_replace';
  $feeds_tamper->importer = 'd7c_commerceml_feeds_product_nodes';
  $feeds_tamper->source = 'xpathparser:5';
  $feeds_tamper->plugin_id = 'find_replace';
  $feeds_tamper->settings = array(
    'find' => 'import_files',
    'replace' => './sites/default/files/commerceml/import_files',
    'case_sensitive' => 0,
    'word_boundaries' => 0,
    'whole' => 0,
    'regex' => FALSE,
    'func' => 'str_ireplace',
  );
  $feeds_tamper->weight = 0;
  $feeds_tamper->description = 'Convert path to images folder';
  $export['d7c_commerceml_feeds_product_nodes-xpathparser_5-find_replace'] = $feeds_tamper;

  $feeds_tamper = new stdClass();
  $feeds_tamper->disabled = FALSE; /* Edit this to true to make a default feeds_tamper disabled initially */
  $feeds_tamper->api_version = 2;
  $feeds_tamper->id = 'd7c_commerceml_feeds_products-xpathparser_2-d7c_price_number_format';
  $feeds_tamper->importer = 'd7c_commerceml_feeds_products';
  $feeds_tamper->source = 'xpathparser:2';
  $feeds_tamper->plugin_id = 'number_format';
  $feeds_tamper->settings = array(
    'decimals' => 2,
    'dec_point' => '.',
    'thousands_sep' => '',
  );
  $feeds_tamper->weight = 5;
  $feeds_tamper->description = 'Format a number';
  $export['d7c_commerceml_feeds_products-xpathparser_2-d7c_price_number_format'] = $feeds_tamper;

  $feeds_tamper = new stdClass();
  $feeds_tamper->disabled = FALSE; /* Edit this to true to make a default feeds_tamper disabled initially */
  $feeds_tamper->api_version = 2;
  $feeds_tamper->id = 'd7c_commerceml_feeds_products-xpathparser_2-find_replace';
  $feeds_tamper->importer = 'd7c_commerceml_feeds_products';
  $feeds_tamper->source = 'xpathparser:2';
  $feeds_tamper->plugin_id = 'find_replace';
  $feeds_tamper->settings = array(
    'find' => '.',
    'replace' => '',
    'case_sensitive' => 0,
    'word_boundaries' => 0,
    'whole' => 0,
    'regex' => FALSE,
    'func' => 'str_ireplace',
  );
  $feeds_tamper->weight = 6;
  $feeds_tamper->description = 'Convert price with comma to Drupal Commerce';
  $export['d7c_commerceml_feeds_products-xpathparser_2-find_replace'] = $feeds_tamper;

  $feeds_tamper = new stdClass();
  $feeds_tamper->disabled = FALSE; /* Edit this to true to make a default feeds_tamper disabled initially */
  $feeds_tamper->api_version = 2;
  $feeds_tamper->id = 'd7c_commerceml_feeds_products-xpathparser_4-format_a_number';
  $feeds_tamper->importer = 'd7c_commerceml_feeds_products';
  $feeds_tamper->source = 'xpathparser:4';
  $feeds_tamper->plugin_id = 'number_format';
  $feeds_tamper->settings = array(
    'decimals' => 2,
    'dec_point' => '.',
    'thousands_sep' => '',
  );
  $feeds_tamper->weight = 0;
  $feeds_tamper->description = 'Format stock';
  $export['d7c_commerceml_feeds_products-xpathparser_4-format_a_number'] = $feeds_tamper;

  return $export;
}

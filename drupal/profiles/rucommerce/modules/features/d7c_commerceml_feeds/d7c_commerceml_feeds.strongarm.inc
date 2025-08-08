<?php
/**
 * @file
 * d7c_commerceml_feeds.strongarm.inc
 */

/**
 * Implements hook_strongarm().
 */
function d7c_commerceml_feeds_strongarm() {
  $export = array();

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_feed_catalog';
  $strongarm->value = 'd7c_commerceml_feeds_categories';
  $export['commerceml_feed_catalog'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_feed_products';
  $strongarm->value = 'd7c_commerceml_feeds_products';
  $export['commerceml_feed_products'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_feed_product_reference';
  $strongarm->value = 'd7c_commerceml_feeds_product_nodes';
  $export['commerceml_feed_product_reference'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_feed_product_reference_no_images';
  $strongarm->value = 'd7c_commerceml_feeds_product_nodes_noimage';
  $export['commerceml_feed_product_reference_no_images'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_feed_properties';
  $strongarm->value = array();
  $export['commerceml_feed_properties'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_feed_properties_create';
  $strongarm->value = 1;
  $export['commerceml_feed_properties_create'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_feed_unpublish_non_existing_nodes';
  $strongarm->value = 1;
  $export['commerceml_feed_unpublish_non_existing_nodes'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_file_limit';
  $strongarm->value = '2000000';
  $export['commerceml_file_limit'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_file_path';
  $strongarm->value = 'public://commerceml/';
  $export['commerceml_file_path'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_order_export_status';
  $strongarm->value = 'pending';
  $export['commerceml_order_export_status'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_order_number_pad';
  $strongarm->value = '';
  $export['commerceml_order_number_pad'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_order_number_prefix';
  $strongarm->value = '';
  $export['commerceml_order_number_prefix'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_order_payment_status';
  $strongarm->value = '';
  $export['commerceml_order_payment_status'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_order_shipment_status';
  $strongarm->value = 'completed';
  $export['commerceml_order_shipment_status'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_order_shipping';
  $strongarm->value = '1';
  $export['commerceml_order_shipping'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_order_update_status';
  $strongarm->value = 'processing';
  $export['commerceml_order_update_status'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_product_node_type';
  $strongarm->value = 'product';
  $export['commerceml_product_node_type'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_address';
  $strongarm->value = '';
  $export['commerceml_token_address'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_bank_account_number';
  $strongarm->value = '';
  $export['commerceml_token_bank_account_number'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_bank_bic';
  $strongarm->value = '';
  $export['commerceml_token_bank_bic'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_city';
  $strongarm->value = '';
  $export['commerceml_token_city'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_comment';
  $strongarm->value = '';
  $export['commerceml_token_comment'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_country';
  $strongarm->value = '';
  $export['commerceml_token_country'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_inn';
  $strongarm->value = '';
  $export['commerceml_token_inn'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_kpp';
  $strongarm->value = '';
  $export['commerceml_token_kpp'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_legal_address';
  $strongarm->value = '';
  $export['commerceml_token_legal_address'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_mail';
  $strongarm->value = '[commerce-order:mail]';
  $export['commerceml_token_mail'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_name';
  $strongarm->value = '[commerce-order:commerce-customer-billing:commerce-customer-address:name_line]';
  $export['commerceml_token_name'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_order_comment';
  $strongarm->value = '';
  $export['commerceml_token_order_comment'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_order_type';
  $strongarm->value = '';
  $export['commerceml_token_order_type'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_order_type_org';
  $strongarm->value = 'Юридическое лицо';
  $export['commerceml_token_order_type_org'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_org_name';
  $strongarm->value = '[commerce-order:commerce-customer-billing:commerce-customer-address:organisation_name]';
  $export['commerceml_token_org_name'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_phone';
  $strongarm->value = '[commerce-order:commerce-customer-billing:field_d7c_commerce_phone]';
  $export['commerceml_token_phone'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_token_zip';
  $strongarm->value = '';
  $export['commerceml_token_zip'] = $strongarm;

  $strongarm = new stdClass();
  $strongarm->disabled = FALSE; /* Edit this to true to make a default strongarm disabled initially */
  $strongarm->api_version = 1;
  $strongarm->name = 'commerceml_zip_support';
  $strongarm->value = 'yes';
  $export['commerceml_zip_support'] = $strongarm;

  return $export;
}

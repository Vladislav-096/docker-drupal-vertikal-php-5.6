<?php

/**
 * Implements hook_block_info().
 */
function rucommerce_block_info() {
  $blocks['created-by'] = array(
    'info' => t('RU Commerce'),
    'weight' => '10',
    'cache' => DRUPAL_NO_CACHE,
  );
  return $blocks;
}

/**
 * Implements hook_block_view().
 */
function rucommerce_block_view($delta = '') {
  $block = array();
  switch ($delta) {
    case 'created-by':
      $block['subject'] = NULL;
      $block['content'] = 'RU Commerce &copy; Сергей Синица, 2015. Поддержка <a href="http://drupal-coder.ru/drupal-1c-commerceml">drupal-coder.ru</a>';
      return $block;
  }
}


/**
 * Implements hook_form_alter().
 *
 * Allows the profile to alter the site configuration form.
 */
function rucommerce_form_install_configure_form_alter(&$form, $form_state) {
  // Set default values for faster dev site installation.
  $form['site_information']['site_name']['#default_value'] = t('RU Commerce');
  $form['site_information']['site_mail']['#default_value'] = 'admin@example.com';
  $form['admin_account']['account']['name']['#default_value'] = 'superuser';
  $form['admin_account']['account']['mail']['#default_value'] = 'admin@example.com';
  $form['server_settings']['site_default_country']['#default_value'] = 'RU';
  $form['update_notifications']['update_status_module'][1]['#default_value'] = FALSE;
  $form['update_notifications']['update_status_module'][2]['#default_value'] = FALSE;

  // Fix password field translation.
  $js_settings = array(
    'password' => array(
      'strengthTitle' => st('Password strength:'),
      'hasWeaknesses' => st('To make your password stronger:'),
      'tooShort' => st('Make it at least 6 characters'),
      'addLowerCase' => st('Add lowercase letters'),
      'addUpperCase' => st('Add uppercase letters'),
      'addNumbers' => st('Add numbers'),
      'addPunctuation' => st('Add punctuation'),
      'sameAsUsername' => st('Make it different from your username'),
      'confirmSuccess' => st('yes'),
      'confirmFailure' => st('no'),
      'weak' => st('Weak'),
      'fair' => st('Fair'),
      'good' => st('Good'),
      'strong' => st('Strong'),
      'confirmTitle' => st('Passwords match:'),
    ),
  );
  $form['admin_account']['account']['#attached']['js'][] =
    array('data' => $js_settings, 'type' => 'setting');
  $form['admin_account']['account']['pass']['#process'] = array(
    'form_process_password_confirm',
    'rucommerce_password_confirm_process',
    'user_form_process_password_confirm',
  );
}

/**
 * Override titles in form.inc to fix translation.
 */
function rucommerce_password_confirm_process($element) {
  $element['pass1']['#title'] = st('Password');
  $element['pass2']['#title'] = st('Confirm password');
  return $element;
}

/**
 * Alter Search API index from commerce_search_api module.
 */
function rucommerce_default_search_api_index_alter(array &$defaults) {
  // Do not index product nodes on save to speed up import.
  //$defaults['product_display']->options['index_directly'] = 0;
  // Add catalog taxonomy parents to index to get products from subcategories.
  $defaults['product_display']->options['fields']['field_d7c_commerce_categories:parents_all'] = array(
    'type' => 'list<integer>',
    'entity_type' => 'taxonomy_term',
  );
}
<?php
/**
 * @file
 * product_display.views_default.inc
 */

/**
 * Implements hook_views_default_views().
 */
function d7c_commerce_catalog_views_default_views() {
  $export = array();

  $view = new view();
  $view->name = 'd7c_catalog_search_api';
  $view->description = 'Каталог продуктов на Search API.';
  $view->tag = 'default';
  $view->base_table = 'search_api_index_product_display';
  $view->human_name = 'Каталог';
  $view->core = 7;
  $view->api_version = '3.0';
  $view->disabled = FALSE; /* Edit this to true to make a default view disabled initially */

  /* Display: Master */
  $handler = $view->new_display('default', 'Master', 'default');
  $handler->display->display_options['title'] = 'Каталог';
  $handler->display->display_options['use_more_always'] = FALSE;
  $handler->display->display_options['access']['type'] = 'none';
  $handler->display->display_options['cache']['type'] = 'none';
  $handler->display->display_options['query']['type'] = 'views_query';
  $handler->display->display_options['exposed_form']['type'] = 'basic';
  $handler->display->display_options['pager']['type'] = 'full';
  $handler->display->display_options['pager']['options']['items_per_page'] = '10';
  $handler->display->display_options['style_plugin'] = 'default';
  $handler->display->display_options['row_plugin'] = 'entity';
  $handler->display->display_options['row_options']['view_mode'] = 'teaser';
  /* No results behavior: Global: Text area */
  $handler->display->display_options['empty']['area']['id'] = 'area';
  $handler->display->display_options['empty']['area']['table'] = 'views';
  $handler->display->display_options['empty']['area']['field'] = 'area';
  $handler->display->display_options['empty']['area']['empty'] = TRUE;
  $handler->display->display_options['empty']['area']['content'] = 'В этой категории пока нет товаров.';
  $handler->display->display_options['empty']['area']['format'] = 'filtered_html';
  /* Field: Indexed Node: Node ID */
  $handler->display->display_options['fields']['nid']['id'] = 'nid';
  $handler->display->display_options['fields']['nid']['table'] = 'search_api_index_product_display';
  $handler->display->display_options['fields']['nid']['field'] = 'nid';
  /* Sort criterion: Indexed Node: Date created */
  $handler->display->display_options['sorts']['created']['id'] = 'created';
  $handler->display->display_options['sorts']['created']['table'] = 'search_api_index_product_display';
  $handler->display->display_options['sorts']['created']['field'] = 'created';
  $handler->display->display_options['sorts']['created']['order'] = 'DESC';
  /* Contextual filter: Catalog: All parent terms (indexed) */
  $handler->display->display_options['arguments']['field_d7c_commerce_categories_parents_all']['id'] = 'field_d7c_commerce_categories_parents_all';
  $handler->display->display_options['arguments']['field_d7c_commerce_categories_parents_all']['table'] = 'search_api_index_product_display';
  $handler->display->display_options['arguments']['field_d7c_commerce_categories_parents_all']['field'] = 'field_d7c_commerce_categories_parents_all';
  $handler->display->display_options['arguments']['field_d7c_commerce_categories_parents_all']['default_action'] = 'empty';
  $handler->display->display_options['arguments']['field_d7c_commerce_categories_parents_all']['default_argument_type'] = 'fixed';
  $handler->display->display_options['arguments']['field_d7c_commerce_categories_parents_all']['summary']['format'] = 'default_summary';
  /* Filter criterion: Indexed Node: Status */
  $handler->display->display_options['filters']['status']['id'] = 'status';
  $handler->display->display_options['filters']['status']['table'] = 'search_api_index_product_display';
  $handler->display->display_options['filters']['status']['field'] = 'status';
  $handler->display->display_options['filters']['status']['value'] = array(
    1 => '1',
  );

  /* Display: Page */
  $handler = $view->new_display('page', 'Page', 'page');
  $handler->display->display_options['path'] = 'catalog';
  $export['d7c_catalog_search_api'] = $view;

  return $export;
}

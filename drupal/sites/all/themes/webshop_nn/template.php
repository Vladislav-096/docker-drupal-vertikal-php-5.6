<?php

/**
 * Implements hook_css_alter().
 */
function webshop_nn_css_alter(&$css)
{
  unset($css['modules/system/system.menus.css']);
  unset($css['modules/system/system.theme.css']);
  // ...
}


/**
 * Implements hook_html_head_alter().
 * This will overwrite the default meta character type tag with HTML5 version.
 */
function webshop_nn_html_head_alter(&$head_elements)
{
  $head_elements['system_meta_content_type']['#attributes'] = array(
    'charset' => 'utf-8'
  );
}

function webshop_nn_facetapi_count($variables)
{
  return '';
}

function webshop_nn_preprocess_field(&$vars)
{

  if ($vars['element']['#field_name'] == 'field_product_images') {
    if (empty($vars['items'][0]['#item']['alt'])) {

      $alt = '';

      $product = $vars['element']['#object'];
      $node_id = get_node_reference_get_referencing_node_id($product);
      $node = node_load($node_id);

      $parents_cats = taxonomy_get_parents_all($node->field_d7c_commerce_categories['und'][0]['tid']);
      $categories = taxonomy_term_load($node->field_d7c_commerce_categories['und'][0]['tid']);
      foreach ($parents_cats as $key => $value) {
        if (!empty($value->field_alt_image_product['und'][0]['value'])) {
          $alt = $value->field_alt_image_product['und'][0]['value'];
        }
      }

      if (!empty($categories->field_alt_image_product['und'][0]['value'])) {
        $alt = $categories->field_alt_image_product['und'][0]['value'];
      }

      if (!empty($alt)) {
        $alt = str_replace('[node:title]', $node->title, $alt);
      }

      $vars['items'][0]['#item']['alt'] = $alt;
    }
  }
}

function webshop_nn_preprocess_node(&$vars)
{
  $node = $vars['node'];

  $product_display_types = commerce_product_reference_node_types();
  if (isset($vars['type']) && isset($product_display_types[$node->type])) {
    $vars['theme_hook_suggestions'][] = 'node__product__type__' . $node->type;
    $vars['classes_array'][] = 'node-product-type';
    if ($vars['view_mode'] == 'product_list') {
      $vars['theme_hook_suggestions'][] = 'node__product__type__product__list';
      $vars['classes_array'][] = 'node-product-type-product-list';
    }
  }

  if (isset($node) && $node->type === 'article') {
    // Create fieeld_image tag 
    $field_image = $vars['field_image'][0];
    $uri = $field_image['uri'];
    $style_name = 'article_image';

    $url = image_style_url($style_name, $uri);
    // $url = file_create_url($uri);

    $alt = isset($field_image['alt']) ? check_plain($field_image['alt']) : '';
    $vars['image_tag'] = '<img src="' . check_plain($url) . '" alt="' . $alt . '" />';

    // Create field sections tag
    $sections = [];
    if (!empty($vars['field_sections'])) {
      foreach ($vars['field_sections'] as $value) {
        $section = $value['taxonomy_term'];
        if ($section) {
          $name = $section->name;

          $image_uri = $section->field_image['und'][0]['uri'];
          $image_url = '';
          if (!empty($image_uri)) {
            $uri = $image_uri;
            $image_url = file_create_url($uri);
          }

          $sections[] = [
            'name' => $name,
            'url' => $section->tid ? 'taxonomy/term/' . $section->tid : '',
            'iamge_url' => $image_url,
          ];
        }
      }
    }
  }
}

function webshop_nn_form_commerce_cart_add_to_cart_form_alter(&$form, &$form_state, $form_id)
{
  // print commerce_currency_format(['default_product']->commerce_price['und'][0]['amount'], 'RUB');

  if ($form_state['context']['display'] == 'teaser') {


    if (isset($form['attributes']['field_change_color']['#title'])) {
      $form['attributes']['field_change_color']['#title'] = 'Выберите цвет:';
    }
    $tid = arg(2);
    $ot = "";
    if ($tid  == 638) {
      $ot = '<div class="ot">от </div>';
    }
    //dpm($form_state['default_product']->commerce_price['und'][0]['amount']);
    if ($form_state['default_product']->commerce_price['und'][0]['amount'] != 0) {
      $price = $ot . commerce_currency_format($form_state['default_product']->commerce_price['und'][0]['amount'], 'RUB');
    } else {
      $price = 'по запросу';
    }
    $form['price_new'] = array(
      '#markup' => '<div class="down"><div class="tovars__price-box">
                  <span class="tovars__price-label">цена:</span>
                   <p class="price"><span>' . $price . '</span></p>
                </div>',
    );

    $form['submit']['#suffix'] = "</div>";
    $form['quantity']['#access'] = FALSE;
    $form['submit']['#type'] = 'item';
    $node_id = get_node_reference_get_referencing_node_id($form_state['default_product']);
    $form['submit']['#markup'] = '<a href="' . url('node/' . $node_id) . '" class="btn show-product">Подробнее</a>';
    unset($form['submit']['#ajax']);
  } else {

    if (isset($form['attributes']['field_change_color']['#options']) && count($form['attributes']['field_change_color']['#options'] > 1)) {
      $form['attributes']['#suffix'] = $form['attributes']['#suffix'] . ' <a class="of field-label notstandart" target="_blank" href="/sites/default/files/Katalog_LDSP_Lamarty_2018-2019.pdf">Варианты нестандартного ЛДСП</a>';
    }
  }

  //  $form['submit']['#attributes']['onclick'] = "yaCounter45582366.reachGoal('tovar_korzina'); return true;";


}
function webshop_nn_form_alter(&$form, &$form_state, $form_id)
{

  if ($form_id == 'commerce_checkout_form_checkout') {
    $form['agree'] = array(
      '#type' => 'item',
      '#markup' => '<p class="agree-form">Нажимая на кнопку, вы даете согласие на обработку персональных данных и соглашаетесь с <a class="agree" href="/agree">политикой конфиденциальности</a></p>',
      '#weight' => 50,
    );
  }
}
/**
 * Insert themed breadcrumb page navigation at top of the node content.
 */
function webshop_nn_breadcrumb($variables)
{

  $breadcrumb = $variables['breadcrumb'];

  return theme(
    'schema_breadcrumb',
    array(
      'attributes' => array(
        'class' => array('breadcrumb'),
      ),
      'items' => $breadcrumb,
      'type' => 'ol',
    )
  );
}

function webshop_nn_preprocess_views_view(&$vars)
{
  $view = $vars['view'];

  if ($view->name == 'childterm') {
    if (isset($view->args[0]) && is_numeric($view->args[0])) {
      $term  = taxonomy_term_load($view->args[0]);
      if (isset($term->field_view_point_height['und']['0']['value']) && $term->field_view_point_height['und']['0']['value'] == 1) {
        $vars['classes_array'][] = 'point_wrap';
      }
    }
  }
}

function webshop_nn_preprocess_views_view_unformatted(&$vars)
{
  $view = $vars['view'];
  $rows = $vars['rows'];
  if ($view->name == 'childterm') {
    $term  = taxonomy_term_load($view->args[0]);
    if (isset($term->field_view_point_height['und']['0']['value']) && $term->field_view_point_height['und']['0']['value'] == 1) {
      foreach ($vars['view']->result as $id => $row) {
        $vars['classes_array'][$id] .= ' point';
      }
    }
  }
}

function webshop_nn_preprocess_page(&$vars)
{
  $header = drupal_get_http_header('status');
  if ($header == '404 Not Found') {
    $vars['theme_hook_suggestions'][] = 'page__404';
  }

  if (arg(1) == 'term') {
    $term = taxonomy_term_load(arg(2));
    $title = $term->name;
    if (isset($term->field_h1) && !empty($term->field_h1['und'][0]))
      $title = $term->field_h1['und'][0]['value'];

    drupal_set_title($title);
    unset($vars['title']);
  }
}

// function webshop_nn_theme_suggestions_field_alter(array &$suggestions, array $variables) {
//     $suggestions[] = 'field__node__field-article-preview';
// }
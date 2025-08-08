<?php

/**
 * @file
 * Default theme implementation to display a node.
 *
 * Available variables:
 * - $title: the (sanitized) title of the node.
 * - $content: An array of node items. Use render($content) to print them all, or
 *   print a subset such as render($content['field_example']). Use
 *   hide($content['field_example']) to temporarily suppress the printing of a
 *   given element.
 * - $user_picture: The node author's picture from user-picture.tpl.php.
 * - $date: Formatted creation date. Preprocess functions can reformat it by
 *   calling format_date() with the desired parameters on the $created variable.
 * - $name: Themed username of node author output from theme_username().
 * - $node_url: Direct url of the current node.
 * - $terms: the themed list of taxonomy term links output from theme_links().
 * - $display_submitted: whether submission information should be displayed.
 * - $classes: String of classes that can be used to style contextually through
 *   CSS. It can be manipulated through the variable $classes_array from
 *   preprocess functions. The default values can be one or more of the following:
 *   - node: The current template type, i.e., "theming hook".
 *   - node-[type]: The current node type. For example, if the node is a
 *     "Blog entry" it would result in "node-blog". Note that the machine
 *     name will often be in a short form of the human readable label.
 *   - node-teaser: Nodes in teaser form.
 *   - node-preview: Nodes in preview mode.
 *   The following are controlled through the node publishing options.
 *   - node-promoted: Nodes promoted to the front page.
 *   - node-sticky: Nodes ordered above other non-sticky nodes in teaser listings.
 *   - node-unpublished: Unpublished nodes visible only to administrators.
 * - $title_prefix (array): An array containing additional output populated by
 *   modules, intended to be displayed in front of the main title tag that
 *   appears in the template.
 * - $title_suffix (array): An array containing additional output populated by
 *   modules, intended to be displayed after the main title tag that appears in
 *   the template.
 *
 * Other variables:
 * - $node: Full node object. Contains data that may not be safe.
 * - $type: Node type, i.e. story, page, blog, etc.
 * - $comment_count: Number of comments attached to the node.
 * - $uid: User ID of the node author.
 * - $created: Time the node was published formatted in Unix timestamp.
 * - $classes_array: Array of html class attribute values. It is flattened
 *   into a string within the variable $classes.
 * - $zebra: Outputs either "even" or "odd". Useful for zebra striping in
 *   teaser listings.
 * - $id: Position of the node. Increments each time it's output.
 *
 * Node status variables:
 * - $view_mode: View mode, e.g. 'full', 'teaser'...
 * - $teaser: Flag for the teaser state (shortcut for $view_mode == 'teaser').
 * - $page: Flag for the full page state.
 * - $promote: Flag for front page promotion state.
 * - $sticky: Flags for sticky post setting.
 * - $status: Flag for published status.
 * - $comment: State of comment settings for the node.
 * - $readmore: Flags true if the teaser content of the node cannot hold the
 *   main body content.
 * - $is_front: Flags true when presented in the front page.
 * - $logged_in: Flags true when the current user is a logged-in member.
 * - $is_admin: Flags true when the current user is an administrator.
 *
 * Field variables: for each field instance attached to the node a corresponding
 * variable is defined, e.g. $node->body becomes $body. When needing to access
 * a field's raw values, developers/themers are strongly encouraged to use these
 * variables. Otherwise they will have to explicitly specify the desired field
 * language, e.g. $node->body['en'], thus overriding any language negotiation
 * rule that was previously applied.
 *
 * @see template_preprocess()
 * @see template_preprocess_node()
 * @see template_process()
 */
?>
<?php
// print render($content['field_sections']);
// kpr($content);
?>
<div class="blog article">
  <div class="container-blog">
    <div class="page-heading">
      <h1>
        <?php
        print render($title);
        ?>
      </h1>
      <div class="article-heading top">
        <!-- <div class="date">21 июня 2025</div> -->
        <div class="date">
          <?php
          print render($content['field_date']);
          ?>
        </div>
        <div class="time">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_5001_624)">
              <path d="M6.5 11.9166C9.49154 11.9166 11.9167 9.49146 11.9167 6.49992C11.9167 3.50838 9.49154 1.08325 6.5 1.08325C3.50846 1.08325 1.08334 3.50838 1.08334 6.49992C1.08334 9.49146 3.50846 11.9166 6.5 11.9166Z" stroke="black" stroke-opacity="0.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M6.5 3.25V6.5L8.66667 7.58333" stroke="black" stroke-opacity="0.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </g>
            <defs>
              <clipPath id="clip0_5001_624">
                <rect width="13" height="13" fill="white" />
              </clipPath>
            </defs>
          </svg>
          <?php
          print render($content['field_reading_time']);
          // print $reading_time_value;
          ?>
          <!-- мин -->
        </div>
      </div>
    </div>
    <div class="breadcrumbs">
      <ol class="breadcrumb">
        <li>
          <span>
            <a href="#">Главная</a>
          </span>
        </li>
        <li>
          <span>
            <a href="#">Полезные статьи</a>
          </span>
        </li>
        <li>
          <span>
            <a href="#">Преимущества мебели на заказ для учебных и общественных пространств</a>
          </span>
        </li>
      </ol>
    </div>
    <div class="article__content">
      <div class="content node-article">
        <!-- <picture>
          <source srcset="/sites/all/themes/webshop_nn/images/blog/article-img-1@2x.webp" type="image/webp">
          <img src="/sites/all/themes/webshop_nn/images/blog/article-img-1@2x.jpg" alt="офис">
        </picture> -->
        <picture>
          <?php
          print $image_tag;
          ?>
        </picture>
        <!-- <p>Мебель играет ключевую роль в создании комфортной и функциональной среды в учебных заведениях, библиотеках, коворкингах и других общественных пространствах. Готовая мебель не всегда отвечает специфическим требованиям, поэтому индивидуальное изготовление становится оптимальным решением.</p> -->
        <?php
        print render($content['field_article_preview']);
        ?>
        <h2>Идеальное соответствие пространству</h2>
        <p>Стандартная мебель часто не учитывает особенности планировки помещений. Заказная мебель проектируется с учетом:</p>
        <ul>
          <li>Изделия изготовлены из прочных материалов (металла, ЛДСП, натуральной древесины, многослойной мебельной фанеры).</li>
          <li>2,3,4-х ярусные выкатные кровати обладают длительным сроком службы.</li>
          <li>Модели соответствуют анатомическим особенностям возрастных групп детей.</li>
          <li>Эргономичные конструкции спальной мебели предназначены для размещения в разных по площади помещениях.</li>
          <li>Раздвижные модели позволяют корректировать длину кровати в зависимости от роста ребенка.</li>
        </ul>
        <picture>
          <source srcset="/sites/all/themes/webshop_nn/images/blog/article-img-2@2x.webp" type="image/webp">
          <img src="/sites/all/themes/webshop_nn/images/blog/article-img-1@2x.jpg" alt="офис">
        </picture>
        <p>Это позволяет максимально эффективно использовать каждый квадратный метр.</p>
        <h2>Учет специфики учреждения</h2>
        <p>Мебель на заказ – это инвестиция в комфорт, функциональность и долговечность общественных и учебных пространств. Она создается с учетом всех требований, обеспечивая удобство пользователей и эстетичный внешний вид.</p>
        <p>Закажите индивидуальную мебель у нас – и получите идеальное решение для вашего помещения!</p>
        <h2>Долговечность и качество материалов</h2>
        <p>Хотя индивидуальная мебель кажется дороже, в долгосрочной перспективе она выгоднее. </p>
        <p>Мебель играет ключевую роль в создании комфортной и функциональной среды в учебных заведениях, библиотеках, коворкингах и других общественных пространствах. Готовая мебель не всегда отвечает специфическим требованиям, поэтому индивидуальное изготовление становится оптимальным решением.</p>
        <h3>Износостойкие покрытия</h3>
        <p>Мебель на заказ – это инвестиция в комфорт, функциональность и долговечность общественных и учебных пространств. Она создается с учетом всех требований, обеспечивая удобство пользователей и эстетичный внешний вид.</p>
        <p>Закажите индивидуальную мебель у нас – и получите идеальное решение для вашего помещения! Она создается с учетом всех требований, обеспечивая удобство пользователей и эстетичный внешний вид.</p>
        <picture>
          <source srcset="/sites/all/themes/webshop_nn/images/blog/article-img-3@2x.webp" type="image/webp">
          <img src="/sites/all/themes/webshop_nn/images/blog/article-img-3@2x.jpg" alt="офис">
        </picture>
        <h3>Усиленные конструкции</h3>
        <p>Мебель на заказ – это инвестиция в комфорт, функциональность и долговечность общественных и учебных пространств. Она создается с учетом всех требований, обеспечивая удобство пользователей и эстетичный внешний вид.</p>
        <p>Закажите индивидуальную мебель у нас – и получите идеальное решение для вашего помещения! Она создается с учетом всех требований, обеспечивая удобство пользователей и эстетичный внешний вид.</p>
      </div>
      <aside class="article__aside aside">
        <?php
        print render($content['field_sections']);
        ?>
      </aside>
    </div>
    <div class="questions">
      <form class="questions-form" action="#">
        <div class="questions-form__title">Задать вопрос</div>
        <div class="questions-form__sub-title">Если у вас остались вопросы или нужна консультация, наши специалисты помогут вам подобрать необходимые товары</div>
        <div class="questions-form__items">
          <div class="form-item">
            <input type="text" name="name" placeholder="Имя">
          </div>
          <div class="form-item">
            <input type="tel" name="phone" placeholder="Телефон">
          </div>
          <div class="form-item">
            <textarea name="message" placeholder="Ваш вопрос"></textarea>
          </div>
        </div>
        <input type="submit" value="Отправить">
      </form>
    </div>
  </div>
</div>
<?php
/**
 * @file
 * Default theme implementation to display a single Drupal page.
 *
 * Available variables:
 *
 * General utility variables:
 * - $base_path: The base URL path of the Drupal installation. At the very
 *   least, this will always default to /.
 * - $directory: The directory the template is located in, e.g. modules/system
 *   or themes/garland.
 * - $is_front: TRUE if the current page is the front page.
 * - $logged_in: TRUE if the user is registered and signed in.
 * - $is_admin: TRUE if the user has permission to access administration pages.
 *
 * Site identity:
 * - $front_page: The URL of the front page. Use this instead of $base_path,
 *   when linking to the front page. This includes the language domain or
 *   prefix.
 * - $logo: The path to the logo image, as defined in theme configuration.
 * - $site_name: The name of the site, empty when display has been disabled
 *   in theme settings.
 * - $site_slogan: The slogan of the site, empty when display has been disabled
 *   in theme settings.
 *
 * Navigation:
 * - $main_menu (array): An array containing the Main menu links for the
 *   site, if they have been configured.
 * - $secondary_menu (array): An array containing the Secondary menu links for
 *   the site, if they have been configured.
 * - $breadcrumb: The breadcrumb trail for the current page.
 *
 * Page content (in order of occurrence in the default page.tpl.php):
 * - $title_prefix (array): An array containing additional output populated by
 *   modules, intended to be displayed in front of the main title tag that
 *   appears in the template.
 * - $title: The page title, for use in the actual HTML content.
 * - $title_suffix (array): An array containing additional output populated by
 *   modules, intended to be displayed after the main title tag that appears in
 *   the template.
 * - $messages: HTML for status and error messages. Should be displayed
 *   prominently.
 * - $tabs (array): Tabs linking to any sub-pages beneath the current page
 *   (e.g., the view and edit tabs when displaying a node).
 * - $action_links (array): Actions local to the page, such as 'Add menu' on the
 *   menu administration interface.
 * - $feed_icons: A string of all feed icons for the current page.
 * - $node: The node object, if there is an automatically-loaded node
 *   associated with the page, and the node ID is the second argument
 *   in the page's path (e.g. node/12345 and node/12345/revisions, but not
 *   comment/reply/12345).
 *
 * Regions:
 * - $page['help']: Dynamic help text, mostly for admin pages.
 * - $page['content']: The main content of the current page.
 * - $page['sidebar_first']: Items for the first sidebar.
 * - $page['sidebar_second']: Items for the second sidebar.
 * - $page['header']: Items for the header region.
 * - $page['footer']: Items for the footer region.
 *
 * @see template_preprocess()
 * @see template_preprocess_page()
 * @see template_process()
 */
?>
<?php if ($page['top']): ?>
  <?php print render($page['top']); ?>
<?php endif; ?>
<header class="main-header">
  <div class="header-top">
    <div class="container clearfix">
      <nav class="main-nav">
        <?php
          $menu = menu_tree('main-menu');
          $menu = render($menu);
          function str_replace_once($search, $replace, $text){
            $pos = strpos($text, $search);
            return $pos!==false ? substr_replace($text, $replace, $pos, strlen($search)) : $text;
          }
          $menu = str_replace_once('<ul class="menu">', '<ul class="xs-menu clearfix">', $menu);
          print $menu;
        ?>
      </nav>
      <div class="phone">
        <!-- <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:88312449353">8 (831) <span>244-93-53</span></a>,
        <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:89534154453">8 (953) <span>415-44-53</span></a> -->

        <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:88004444065" style="margin-right: 10px;"><span>8-800-4444-065</span></a>

        <span>(звонок бесплатный)</span>
        <a href="" class="link call">Перезвоните мне</a>
      </div>
      <address>
        <div class="main-header__address-box">
          <p class="location">Нижний Новгород ул. Памирская, 11ф, оф.6</p>
          <div class="main-header__work-regime">
            График работы: пн. - пт. с 9.00.-17.00, Сб, Вс. - выходной
          </div>
        </div>

        <div class="main-header__address-box">

          <p class="messages">
            <!-- <a href="https://wa.me/79875584163" target="_blank">
              <img src="/sites/all/themes/webshop_nn/images/whatsapp.svg" alt="">
            </a>
            <a href="viber://chat?number=79875584163" target="_blank">
              <img src="/sites/all/themes/webshop_nn/images/viber.svg" alt="">
            </a> -->
            <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:88312449353">8 (831) 244-93-53</a>
          </p>

          <p class="email"><a href="mailto:info@vertikal-nn.ru ">info@vertikal-nn.ru </a></p>
        </div>
      </address>
    </div>
  </div>
  <div class="header-bottom">
    <div class="container">
      <div class="logo">
        <a href="/"><img src="<?php print base_path().path_to_theme(); ?>/images/logo.png" alt=""></a>
      </div>
      <div class="header-right">
        <address>
          <div class="main-header__address-box">
            <p class="location">Нижний Новгород ул. Памирская, 11ф, оф.6</p>
            <div class="main-header__work-regime">
              График работы: пн. - пт. с 9.00.-17.00, Сб, Вс. - выходной
            </div>
          </div>

          <div class="main-header__address-box">

            <p class="messages">
              <!-- <a href="https://wa.me/79875584163" target="_blank">
                <img src="/sites/all/themes/webshop_nn/images/whatsapp.svg" alt="">
              </a>
              <a href="viber://chat?number=79875584163" target="_blank">
                <img src="/sites/all/themes/webshop_nn/images/viber.svg" alt="">
              </a> -->
              <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:88312449353" style="font-family: 'TimesNewRomanBold';">8 (831) 244-93-53</a>
            </p>

            <p class="email"><a href="mailto:info@vertikal-nn.ru ">info@vertikal-nn.ru </a></p>

          </div>
        </address>
        <div class="my-cart">
          <?php if ($page['cart']): ?>
            <?php print render($page['cart']); ?>
          <?php endif; ?>
          </div>
        </div>
        <div class="burger">
          <span></span>
        </div>
      </div>

    </div>
  </div>

  <div class="header__bottom">
    <div class="container">
      <div class='header__mobile-block'>
        <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:88004444065">
          8-800-4444-065
        </a>
        <span>(звонок бесплатный)</span>

        <button class='header__search-btn-mobile'>

        </button>
      </div>

      <div class="header__menu">
        <nav>
          <?php
              $menu3 = menu_tree('menu-2header');
            $menu3 = render($menu3);
            $menu3 = str_replace_once('<ul class="menu">', '<ul class="clearfix">', $menu3);
            print $menu3;
          ?>
        </nav>
      </div>

      <div class="header__search">
        <div itemscope itemtype="https://schema.org/WebSite" class="searching">
          <meta itemprop="url" content="https://vertikal-nn.ru"/>
          <form itemprop="potentialAction" itemscope itemtype="https://schema.org/SearchAction" action="/searchw">
            <meta itemprop="target" content="/searchw"/>
            <input type="search" placeholder="Поиск...">
            <input type="image" src="<?php print base_path().path_to_theme(); ?>/images/icon-header-search.png" alt="Найти">
          </form>
        </div>
      </div>

    </div>

  </div>

  <!-- Поиск. Подсказки -->
  <div class="search-result">
    <div class="container">
    </div>
  </div>


</header>



<div class="slider">
  <div class="slider-carousel">
    <div class="item" style="background-image: url(<?php print base_path().path_to_theme(); ?>/images/new-banner-1.jpg?20250731)"></div>
    <div class="item" style="background-image: url(<?php print base_path().path_to_theme(); ?>/images/banners/banner-2@2x.jpg?20250731)"></div>
    <div class="item" style="background-image: url(<?php print base_path().path_to_theme(); ?>/images/banners/banner-3@2x.jpg?20250731)"></div>
    <div class="item" style="background-image: url(<?php print base_path().path_to_theme(); ?>/images/banners/banner-4@2x.jpg?20250731)"></div>
    <div class="item" style="background-image: url(<?php print base_path().path_to_theme(); ?>/images/banners/banner-5@2x.jpg?20250731)"></div>
    <!-- <div class="item" style="background-image: url(<?php print base_path().path_to_theme(); ?>/images/slider-item1.jpg)"></div>
    <div class="item" style="background-image: url(<?php print base_path().path_to_theme(); ?>/images/slider-item3.jpg)"></div> -->
  </div>
  <div class="container posrel">
    <div class="slider-controls"></div>
  </div>
</div>
<div class="main-bg">

  <div class="catalog">
    <?php if ($page['main_catalog']): ?>
      <?php print render($page['main_catalog']); ?>
    <?php endif; ?>
  </div>



  <?php if ($page['main_work']): ?>
    <div class="our-works">
      <h2>наши работы и проекты</h2>
      <?php print render($page['main_work']); ?>
      <a href="/raboty-i-proekty" class="btn show-product">смотреть все проекты</a>
    </div>
  <?php endif; ?>
  
  <div class="our-plus">
    <?php print $messages;?>
    <div class="clearfix">
      <div class="item">
        <div class="img"><img src="<?php print base_path().path_to_theme(); ?>/images/our-plus-item1.png" alt=""></div>
        <!-- <p>С Вами <span> лет</span></p> -->
        <p>БОЛЕЕ 20 <span> ЛЕТ НА РЫНКЕ</span></p>
      </div>
      <div class="item">
        <div class="img"><img src="<?php print base_path().path_to_theme(); ?>/images/our-plus-item2.png" alt=""></div>
        <p>Выезд<br>специалиста<br><span>бесплатно</span></p>
      </div>
      <div class="item">
        <div class="img"><img src="<?php print base_path().path_to_theme(); ?>/images/our-plus-item3.png" alt=""></div>
        <p>Дизайн-проект<br><span>бесплатно</span></p>
      </div>
      <div class="item">
        <div class="img"><img src="<?php print base_path().path_to_theme(); ?>/images/our-plus-item4.png" alt=""></div>
        <p>Сборка<br><span>бесплатно</span></p>
      </div>
      <div class="item">
        <div class="img"><img src="<?php print base_path().path_to_theme(); ?>/images/our-plus-item5.png" alt=""></div>
        <p>Гарантия <span>2 года</span></p>
      </div>
      <div class="item">
        <div class="img"><img src="<?php print base_path().path_to_theme(); ?>/images/our-plus-item6.png" alt=""></div>
        <p><span>ДОСТАВКА </span>по <br>всей РОССИИ<br></p>
      </div>
      <div class="item">
        <div class="img"><img src="<?php print base_path().path_to_theme(); ?>/images/our-plus-item7.png" alt=""></div>
        <p><span>Сертификаты</span><br>качества</p>
      </div>
    </div>
  </div>
  <!-- <div class="our-clients">
    <h2>Наши клиенты</h2>
    <div class="xs-carousel">
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item1.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item7.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item2.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item8.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item3.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item9.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item4.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item10.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item5.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients-item6.png" alt=""></div>

      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/1.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/2.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/3.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/4.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/5.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/6.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/7.jpg" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/8.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/9.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/10.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/11.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/12.png" alt=""></div>
      <div class="item"><img src="<?php print base_path().path_to_theme();?>/images/our-clients/13.png" alt=""></div>
    </div>
  </div> -->
  <div class="thankful-letters">
    <h2>Благодарственные письма</h2>
    <div class="xs-carousel">
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-1.jpg" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-1.jpg" alt=""></a></div>
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-new.png" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-new.png" alt=""></a></div>
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-2.jpg" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-2.jpg" alt=""></a></div>
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-3.jpg" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-3.jpg" alt=""></a></div>
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-4.jpg" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-4.jpg" alt=""></a></div>
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-5.jpg" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-5.jpg" alt=""></a></div>
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-6.jpg" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-6.jpg" alt=""></a></div>
      <div class="item"><a href="<?php print base_path().path_to_theme();?>/images/bl-7.jpg" class="fancybox" data-fancybox-group="thankful-letters"><img src="<?php print base_path().path_to_theme();?>/images/bl-7.jpg" alt=""></a></div>
    </div>
  </div>
  <div class="about">
    <h1><?php print $title;?></h1>
      <?php if (!empty($tabs['#primary'])): ?><div class="tabs-wrapper clearfix"><?php print render($tabs); ?></div><?php endif; ?>
    <?php print render($page['help']); ?>
    <?php if ($action_links): ?><ul class="action-links"><?php print render($action_links); ?></ul><?php endif; ?>
    <?php print render($page['content']); ?>
  </div>

  <footer class="main-footer">
    <div class="main-footer-top"><div class="arrow"></div></div>
    <div class="container clearfix">
      <div class="logo">
        <a href="/"><img src="/sites/all/themes/webshop_nn/images/logo.png" alt=""></a>
        <div class="copyright">&copy;&nbsp;<?php echo date('Y')?>&nbsp;ООО «Вертикаль» - Комплексное оснащение помещений от А до Я. Интернет магазин школьной и офисной мебели. Все права защищены.<br><a class="agree" href="/agree">Политика конфиденциальности</a></div>
      </div>
      <div class="other">
        <div class="clearfix">
          <nav class="catalog-nav">
            <p class="title">Каталог</p>
          <?php  $menu3 = menu_tree('menu-d7c-catalog');
            $menu3 = render($menu3);
            $menu3 = str_replace('<ul class="menu">', '<ul class="">', $menu3);
            print $menu3;
          ?>
          </nav>
          <nav class="footer-nav">
            <p class="title">Меню</p>
             <?php  $menu2 = menu_tree('main-menu');
            $menu2 = render($menu2);
            $menu2 = str_replace('<ul class="menu">', '<ul class="">', $menu2);
            print $menu2;
          ?>
          </nav>
          <div class="info">
            <div class="phone">
              <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:88312449353">8 (831) <span>244-93-53</span></a><br>
              <a onclick="yaCounter45582366.reachGoal('click_nomer');" href="tel:89534154453">8 (953) <span>415-44-53</span></a><br>
              <a href="" class="link call">Перезвоните мне</a>
            </div>
            <address>
              <p class="location">Нижний Новгород<br>ул. Памирская, 11ф, оф.6</p>
              <p class="email"><a href="mailto:info@vertikal-nn.ru ">info@vertikal-nn.ru </a></p>
              <p class="messages">
                <a href="https://wa.me/79875584163" target="_blank">
                  <img src="/sites/all/themes/webshop_nn/images/whatsapp.svg" alt="">
                </a>
                <a href="viber://chat?number=79875584163" target="_blank">
                  <img src="/sites/all/themes/webshop_nn/images/viber.svg" alt="">
                </a>
                <span>8 (987) 558-41-63</span>
              </p>
              <div class="footer__work-regime">
                График работы:<br>пн. - пт. с 9.00.-17.00,<br>Сб, Вс. - выходной
              </div>
            </address>
          </div>
        </div>
        <div class="dev"><a href="http://webshop-nn.ru" target="blank">Разработка сайта: <img src="/sites/all/themes/webshop_nn/images/webshoplogo-black.png" alt=""></a></div>
      </div>
    </div>
  </footer>
</div>
<div itemscope itemtype="https://schema.org/Organization" style="display:none;">
  <span itemprop="name" content="Компания Вертикаль"/>
  <link itemprop="url" href="https://vertikal-nn.ru"/>
  <link itemprop="logo" href="/sites/all/themes/webshop_nn/images/logo.png"/>
  <span itemprop="description" content="Мебель в огромном ассортименте в наличии. Мебель для обустройства любых заведений. Низкие цены от 1000 рублей! Заходи!" />
  <div itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
    <span itemprop="addressLocality" content="Нижегородская область, Россия" />
    <span itemprop="postalCode" content="603032" />
    <span itemprop="streetAddress" content="г. Нижний Новгород, ул. Памирская, 11ф, оф.6" />
  </div>
  <span itemprop="telephone" content="8 (831) 244-93-53" />
  <span itemprop="telephone" content="8 (953) 415-44-53" />
  <span itemprop="email" content="info@vertikal-nn.ru " />
</div>
<div class="shadow"></div>
<div class="popup-form call"><div class="close">x</div>
  <p class="title">Заполните форму и наш<br>менеджер перезвонит вам<br>в ближайшее время</p>
  <?php
    $node = node_load(103);
    webform_node_view($node,'full');
    print theme_webform_view($node->content);
  ?>
  <p class="agree-form">Нажимая на кнопку, вы даете согласие на обработку персональных данных и соглашаетесь с <a class="agree" href="/agree">политикой конфиденциальности</a></p>
</div>

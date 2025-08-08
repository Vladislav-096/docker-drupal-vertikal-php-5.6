<?php
  $tid = (int)$node->field_d7c_commerce_categories['und'][0]['tid'];
  $ot="";
  if ($tid  == 638) {
    $ot='<div class="ot">от </div>';
  }
?>

<?php if($view_mode=='teaser'){ ?>
  <div class="product-view teaser">
    <?php if (isset($node->field_vnalichii['und'][0]) && $node->field_vnalichii['und'][0]['value']==1) {
      print '<div class="vnalichii"></div>';
    }?>
     <?php if(!empty($content['product:field_product_images']['#items'][0])) {
            print render($content['product:field_product_images']);
          } else { ?>
            <a href="<?php print url('node/'.$node->nid);?>" class="fancyboxno">
              <div class="img" style="background-image: url(<?php print image_style_url('200x200_without',$node->field_d7c_commerce_images['und'][0]['uri']);?>)">

              </div>
            </a>
          <?php } ?>
            <div class="description">
            <a href="<?php print url('node/'.$node->nid);?>">  <p class="name"><?php print $node->title;?></p></a>
            <?php print render($content['product:sku']);?>
            <?php print render($content['field_short']);?>

              <p class="params"></p>


      <?php if(isset($content['field_d7c_commerce_product'][0]['attributes']['field_material']['#title'])) {
      $content['field_d7c_commerce_product'][0]['attributes']['field_material']['#title'] = 'Цвет материала:';
       $content['field_d7c_commerce_product'][0]['#attributes']['data-url'] = url('node/'.$node->nid);
      }?>
      <?php if(isset($content['field_d7c_commerce_product'][0]['attributes']['field_metal_color']['#title'])) {
      $content['field_d7c_commerce_product'][0]['attributes']['field_metal_color']['#title'] = 'Цвет металлокаркаса:';
      $content['field_d7c_commerce_product'][0]['#attributes']['data-url'] = url('node/'.$node->nid);
      }?>
<?php  print render($content['field_d7c_commerce_product']);?>
            </div>
            </div>


<?php }elseif($view_mode=='popup'){ ?>

<a href="<?php print url('taxonomy/term/801');?>">
          <div class="window__img">
             <?php if(!empty($content['product:field_product_images']['#items'][0])) {
            print render($content['product:field_product_images'][0]);
          } else { ?>
            <img src="<?php print image_style_url('160',$node->field_d7c_commerce_images['und'][0]['uri']);?>">



            <?php } ?>
          </div>
          <div class="window__name">
            <?php print $title;?>
          </div>
          <div class="down">
          <div class="window__price">
            цена: <?php print $ot.render($content['product:commerce_price']);?>
          </div>
          <div class="window__button">
            Посмотреть
          </div>
        </div>
        </a>

<?php } else {?>




<div class="product-view" itemtype="http://schema.org/Product" itemscope>

  <?php

$alt = '';

$parents_cats = taxonomy_get_parents_all($node->field_d7c_commerce_categories['und'][0]['tid']);
$categories = taxonomy_term_load($node->field_d7c_commerce_categories['und'][0]['tid']);
foreach ($parents_cats as $key => $value) {
  if(!empty($value->field_alt_image_product['und'][0]['value'])){
    $alt = $value->field_alt_image_product['und'][0]['value'];
  }
  $parents_cat = (int)$value->tid;
  if($key==1) {
  break;
}
}

$from = 'школы';
if(array_pop($parents_cats)->tid == 573)
  $from = 'офиса';
if(array_pop($parents_cats)->tid == 5)
  $from = 'детского сада';
if(array_pop($parents_cats)->tid == 8)
  $from = 'кафе, столовой';
?>

   <?php if (!empty($content['field_d7c_commerce_body'])){
    $meta_discr =  strip_tags(render($content['field_d7c_commerce_body']));

    } else {

        $meta_discr =  'Купить '.$node->title.' для '.$from.' в компании Вертикаль. Доставка по всей России. Гарантия качества, бесплатная сборка';

    }?>

  <meta itemprop="name" content="<?php print $node->title;?> для <?php print $from;?>" />
  <link itemprop="image" href="<?php print image_style_url('full', $node->field_d7c_commerce_images['und'][0]['uri']);?>" />
  <meta itemprop="description" content="<?php print $meta_discr;?>" />
  <div itemprop="offers" itemtype="http://schema.org/Offer" itemscope>
    <link itemprop="url" href="<?php print url('node/'.$node->nid);?>" />
    <meta itemprop="availability" content="https://schema.org/InStock" />
    <meta itemprop="priceCurrency" content="RUB" />
    <meta itemprop="itemCondition" content="https://schema.org/NewCondition" />
    <meta itemprop="price" content="<?php print $content['product:sku']['#product']->commerce_price['und'][0]['amount']/100;?>" />
    <div itemprop="seller" itemtype="http://schema.org/Organization" itemscope>
      <meta itemprop="name" content="Компания Вертикаль" />
    </div>
    <meta itemprop="sku" content="<?php print $content['product:sku']['#sku'];?>" />
  </div>

  <?php

  if(!empty($categories->field_alt_image_product['und'][0]['value'])){
    $alt = $categories->field_alt_image_product['und'][0]['value'];
  }

  if(!empty($alt)) {
    $alt = str_replace('[node:title]', $node->title, $alt);
  }


  ?>

  <?php if (isset($node->field_vnalichii['und'][0]) && $node->field_vnalichii['und'][0]['value']==1) {
    print '<div class="vnalichii"></div>';
  }?>
          <?php/* print render($content['field_d7c_commerce_images']); */?>


          <?php if(!empty($content['product:field_product_images']['#items'][0])) {
            print render($content['product:field_product_images']);
          } else { ?>
            <div class="tovar__sliders">

              <!-- Большой слайдер -->
              <div class="tovar__big-slider">
                <?php foreach ($node->field_d7c_commerce_images['und'] as $key => $value) {


                  if(!empty($value['alt'])){
                    $alt = $value['alt'];
                  }
                  ?>
                  <div href="<?php print image_style_url('full', $value['uri']);?>" data-fancybox-group="tovar" title="" class="tovar__big-slide fancybox">
                    <img src="<?php print image_style_url('250_190', $value['uri']);?>" alt="<?php print $alt;?>">
                  </div>
                <?php  }?>
              </div>

              <!-- Маленьки слайдер -->
              <div class="tovar__small-slider">
                <?php foreach ($node->field_d7c_commerce_images['und'] as $key2 => $value2) {?>
                  <div class="tovar__small-slide">
                    <img src="<?php print image_style_url('thumbnail', $value2['uri']);?>">
                  </div>
                <?php  }?>
              </div>

            </div>

<?php } ?>


          <div class="description">
            <p class="name"><?php print $node->title;?></p>
              <div class="inline">
             <?php print render($content['product:sku']);?>

              <?php if(!empty($content['product:field_material']) || !empty($content['product:field_metal_color'])) {
                print '(';

                print render($content['product:field_material']);
                 if(!empty($content['product:field_material'])) {
                   print '; ';
                 }
                print render($content['product:field_metal_color']);
                print ')';
              }
             ?>
            </div>
<?php print render($content['field_posad_mesto']);?>
<?php print render($content['field_gruppa_rosta']);?>
<?php print render($content['field_razmer']);?>
<?php print render($content['field_material_stol']);?>




<?php /* if (($tid  == 3 || $tid == 32 || $tid == 40 || $tid == 39 || $tid == 74 || $parents_cat==3) && $node->field_disable_material['und'][0]['value']!=1) {
  if($node->field_material_stol['und'][0]['tid']!=13) {
if (count($content['field_d7c_commerce_product']['#items']) < 2) {


    ?>
<div class="colors clearfix">
	<div class="field-label">Варианты ЛДСП:&nbsp;</div>
   <div class="item"><a href="/sites/all/themes/webshop_nn/images/klen.jpg" class="fancybox" title="Клен Медисон"><img src="/sites/all/themes/webshop_nn/images/klen.jpg"> - Клен Медисон</a></div>
  <div class="item"><a href="/sites/all/themes/webshop_nn/images/olha.jpg" class="fancybox" title="Ольха"><img src="/sites/all/themes/webshop_nn/images/olha.jpg"> - Ольха</a></div>
  <a class="of field-label" target="_blank" href="/sites/default/files/Katalog_LDSP_Lamarty_2018-2019.pdf">Варианты нестандартного ЛДСП</a>

</div>

<?php } } elseif ($node->field_material_stol['und'][0]['tid']==13) { ?>
<div class="colors clearfix">
  <!-- <div class="field-label">Варианты ЛДСП:&nbsp;</div> -->
  <div class="item"><a href="/sites/all/themes/webshop_nn/images/buks-plastik.jpg" class="fancybox" title="Пластик клен"><img src="/sites/all/themes/webshop_nn/images/buks-plastik.jpg"> - Клен Пластик</a></div>

</div>
<?php } else { ?>
<div class="colors clearfix">
  <!-- <div class="field-label">Варианты ЛДСП:&nbsp;</div> -->
  <div class="item"><a href="/sites/all/themes/webshop_nn/images/buks.jpg" class="fancybox" title="Бук светлый"><img src="/sites/all/themes/webshop_nn/images/buks.jpg"> - Бук светлый</a></div>

</div>

<?php } ?>
<?php } ?>
<?php //dpm($parents_cat);?>
<?php if (isset($parents_cat) && ($parents_cat == 552 || $parents_cat == 576 ) &&  $node->field_disable_material['und'][0]['value']!=1) { ?>
<div class="colors clearfix">
	<div class="field-label">Варианты ЛДСП:&nbsp;</div>
	<div class="item"><a href="/sites/all/themes/webshop_nn/images/bukt.jpg" class="fancybox" title="Бук темный"><img src="/sites/all/themes/webshop_nn/images/bukt.jpg"> - Бук темный</a></div>
	<div class="item"><a href="/sites/all/themes/webshop_nn/images/olha.jpg" class="fancybox" title="Ольха"><img src="/sites/all/themes/webshop_nn/images/olha.jpg"> - Ольха</a></div>
	<div class="item"><a href="/varianty-ldsp" target="_blank"><img src="/sites/all/themes/webshop_nn/images/ser.jpg"> - Варианты ЛДСП</a></div>
</div>
<?php } */?>
  		<?php $price_user = (int)$content['product:commerce_price']['#object']->commerce_price['und'][0]['amount'];

           if ($price_user!=0) {

                print render($content['field_d7c_commerce_product']);
           }
          ?>

           <?php

            if(!empty($ot) && $price_user!=0){
            print $ot.render($content['product:commerce_price']);

          } elseif($price_user == 0) {
            print '<div class="commerce-product-field commerce-product-field-commerce-price field-commerce-price"><div class="field field-name-commerce-price field-type-commerce-price field-label-hidden"><div class="field-items"><div class="field-item even">Цена по запросу</div></div></div></div>';
          } else {
             print render($content['product:commerce_price']);
          }

            ?>



          </div>
        </div>
        <div class="text">


 <?php if (!empty($content['field_harki_img'])){print render($content['field_harki_img']);}?>
             <?php if (!empty($content['field_d7c_commerce_body'])){print render($content['field_d7c_commerce_body']);}?>
        </div>



<?php }?>

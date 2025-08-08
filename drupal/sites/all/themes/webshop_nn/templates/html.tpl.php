<!DOCTYPE html>
<head>
<?php print $head; ?>
<title><?php print $head_title; ?></title>
<?php print $styles; ?>
<?php print $scripts; ?>

  <!--[if IE]>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js"></script>
  <![endif]-->
<!-- <meta name="viewport" content="width=1200"> -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0,   user-scalable=no">

<?php /*
  <script type="text/javascript"> (function ab(){ var request = new XMLHttpRequest(); request.open('GET', "https://scripts.botfaqtor.ru/one/35867", false); request.send(); if(request.status == 200) eval(request.responseText); })(); </script>
*/?>
<!-- Yandex.Metrika counter --> 
  <script type="text/javascript" > (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)}; m[i].l=1*new Date(); for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }} k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)}) (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym"); ym(45582366, "init", { clickmap:true, trackLinks:true, accurateTrackBounce:true, webvisor:true }); </script> <noscript><div><img src="https://mc.yandex.ru/watch/45582366" style="position:absolute; left:-9999px;" alt="" /></div></noscript> 
<!-- /Yandex.Metrika counter -->
</head>
<body class="<?php print $classes; ?>"<?php print $attributes; ?>>
	<!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-6TCPVPLWMM"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-6TCPVPLWMM');
  </script>



  <?php print $page_top; ?>
  <?php print $page; ?>
  <?php print $page_bottom; ?>



 
  <?php $popup_settings = node_load(2560);
  if ($popup_settings->status==1) { ?>
  	<!-- Окно -->
  <div class="window__container info">
  	<div class="window">
  		<div class="window__close"></div>
  		<h2><?php print $popup_settings->title;?></h2>
  		<h3><?php print $popup_settings->field_title_2['und'][0]['value'];?></h3>

  		<?php print views_embed_view('product_popup'); ?>

  		<div class="window__bottom-button">
  			Не интересует, скрыть
  		</div>
  	</div>
  </div>
  <?php } ?>
  <script src="//cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8"></script>

</body>
</html>
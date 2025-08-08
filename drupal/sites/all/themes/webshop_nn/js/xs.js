(function ($) {
  function getSearch(str) {
    $.ajax({
      url: '/ajax_get_search?query=' + str,
      type: 'GET',
      success: function (data) {
        $('.search-result .container').html(data);
      }
    });
  }
  Drupal.behaviors.mySliderBehavior = {
    attach: function (context, settings) {


      var price = $(context).find('.field-type-commerce-price').find('.field-item');
      if (price.text() == ' 0 руб. ') {
        price.text('По запросу');
        $('.commerce-add-to-cart input[type="submit"]').hide();
      }
      // Слайдеры на странице товара
      // Большой
      $(".tovar__big-slider").once('slider').slick({
        fade: true,
        infinite: true,
        dots: false,
        arrows: false,
        swipe: false,
        asNavFor: ".tovar__small-slider",
        //focusOnSelect: true,
      });
      // Маленький
      $(".tovar__small-slider").once('slider').slick({
        slidesToShow: 3,
        infinite: true,
        dots: false,
        arrows: true,
        asNavFor: ".tovar__big-slider",
        focusOnSelect: true,
      });

      // Поиск
      const searchBlock = document.querySelector('.header__search');
      if (searchBlock) {
        const searchInput = searchBlock.querySelector('input[type="search"]');
        const searchPrompts = document.querySelector('.search-result');

        // Фокус на поле
        searchInput.addEventListener('focus', function () {
          if (searchInput.value !== '' && searchInput.value.length > 2) {
            getSearch(searchInput.value);
            searchPrompts.classList.add('active');
          } else {
            searchPrompts.classList.remove('active');
          };
        });

        // Потеря фокуса
        searchInput.addEventListener('blur', function () {
          searchPrompts.classList.remove('active');
        });

        // Ввод в поле
        searchInput.addEventListener('input', function () {
          if (searchInput.value !== '' && searchInput.value.length > 2) {
            getSearch(searchInput.value);
            searchPrompts.classList.add('active');
          } else {
            searchPrompts.classList.remove('active');
          };
        });
      };


    }
  };
})(jQuery);



(function ($) {
  $(document).ready(function () {

    const searchInput = document.querySelector('input[type="search"]');

    if (searchInput) {
      var typed = new Typed('input[type="search"]', {
        strings: ['Стол офисный', 'Стул ученический', 'Кресло руководителя', 'Металлический стеллаж'],
        typeSpeed: 100,
        loop: true,
        attr: 'placeholder'
      });
    }

    // Открыть окно с информацией
    if ($(".window__container.info").length) {
      if ($.cookie("window-info") == undefined) {
        setTimeout(function () {
          $(".window__container.info").addClass("active");

          $.cookie("window-info", true, { expires: 0, path: '/' });
        }, 10000);
      };
    };


    // Закрыть
    $(".window__close, .window__bottom-button").click(function () {
      $(this).closest(".window__container").removeClass("active");
    });
    $(".window__container").mouseup(function (e) {
      var notCloseWindow = $(".window");
      if (!notCloseWindow.is(e.target) && notCloseWindow.has(e.target).length === 0) {
        $(this).removeClass("active");
      };
    });



    $('.catalog-menu ul>li').each(function (index, el) {
      if ($(this).children('.menu').length) {
        $(this).addClass('arrow');
      }
    });
    //$('ul.pager').removeClass('pager').addClass('clearfix').wrapAll('<div class="pager"></div>');
    // xs menu
    $('.searching form').submit(function (event) {
      var text = $('input[type="search"]').val();
      text = text.replace(',', '');
      text = text.replace('.', '');
      text = text.replace('(', '');
      text = text.replace(')', '');
      window.location.href = "/searchw/" + text;
      return false;
    });

    $(window).on('load', function () {

      myMenu = '.xs-menu';
      $(myMenu).find('li a.active').parent().addClass('active');
      myMenuW = $(myMenu).width();
      myMenuLi = myMenu + '>li:not(".sliding-line"):not("li ul li")';
      myMenuLiCol = $(myMenuLi).length;
      myMenuLiW = [];
      $(myMenuLi).each(function (e) {
        myMenuLiW[e] = $(this).width() + 1;
      });
      myMenuLW = parseInt(eval(myMenuLiW.join('+')));
      myMenuMarg = (myMenuW - myMenuLW) / (myMenuLiCol * 2);
      $(myMenuLi).each(function (e) {
        $(this).css({ 'padding-left': myMenuMarg, 'padding-right': myMenuMarg });
      });

      // Линия у меню

      var nav_wrap = $(".xs-menu"),
        elem_width,
        elem_left_offset,
        elem_parent,
        slider_line;

      nav_wrap.each(function () {
        $(this).prepend('<li class="sliding-line"></li>');

        var start_elem_width = 0;
        var start_elem_offset = 0;
        var active_elem = $(this).find("li.active");

        if (active_elem.length) {
          start_elem_width = active_elem.width();
          start_elem_offset = active_elem.position().left + (active_elem.outerWidth() - active_elem.width()) / 2;
        }

        $(this).find(".sliding-line").css({
          "width": start_elem_width + "px",
          "left": start_elem_offset + "px"
        })
          .data("width", start_elem_width)
          .data("left", start_elem_offset);
      });

      nav_wrap.find("li").hover(function () {

        elem_width = $(this).width();
        elem_left_offset = $(this).position().left + ($(this).outerWidth() - $(this).width()) / 2;
        slider_line = $(this).siblings(".sliding-line");
        slider_line.stop().animate({
          "width": elem_width + "px",
          "left": elem_left_offset + "px"
        });

      }, function () {
        if (elem_width) {
          slider_line.stop().animate({
            "width": slider_line.data("width") + "px",
            "left": slider_line.data("left") + "px"
          });
        };
      });

    }); // конец



    // Обратная связь
    $('a.call[href=""]').click(function () {
      if ($('.popup-form').is(':visible')) return false;
      if ($(this).hasClass('call')) var name = 'call';
      popupSize(name);
      $('.shadow').fadeIn(400);
      $('.popup-form.' + name).show().fadeTo(0, 0).animate({ 'margin-top': '+=50px', 'opacity': '1' }, 400);
      return false
    });
    // Закрытие окон
    $('.close, .shadow').click(function () {
      $('form input[type^="te"]').val('');
      $('.shadow').fadeOut(300);
      $('.popup-form').animate({ 'margin-top': '+=50px', 'opacity': '0' }, 300);
      $('.popup-form').animate({ 'margin-top': '-=100px', 'opacity': '0' }, 0).fadeOut();
    });
    // Закрытие окон по нажатию Esc
    $(document).keydown(function (eventObject) {
      if (eventObject.which == 27) {
        $('form input[type="text"]').val('');
        $('.shadow').fadeOut(300);
        $('.popup-form').animate({ 'margin-top': '+=50px', 'opacity': '0' }, 300);
        $('.popup-form').animate({ 'margin-top': '-=100px', 'opacity': '0' }, 0).fadeOut();
      };
    });
    // Высчитываем отступ popup
    function popupSize(name) {
      var a = $('.popup-form.' + name);
      var b = a.innerHeight() / 2;
      var c = a.innerWidth() / 2;
      a.css({ 'margin-top': -b - 50, 'margin-left': -c });
    }

    // Маска телефона
    $('form input[name="phone"]').inputmask({
      'mask': '+7 (999) 999-99-99',
      'autoUnmask': true,
      'showMaskOnHover': false,
    });



    // Слайдер owl.carousel
    $('.about-page .our-partners-carousel').owlCarousel({
      items: 5,
      loop: true,
      autoplay: false,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
      mouseDrag: true,
      nav: true,
      navText: false,
      autoWidth: false,
      margin: 0,
      dots: false,
    });



    // fancybox
    $('.fancybox').fancybox();



    // Фильтр

    $('.with-sidebar .filter p.title').click(function () {
      $(this).parent().toggleClass('open');
      $(this).siblings('.hide').slideToggle(200);
    });


    $(window).on('load ajaxComplete', function () {
      $('.product-view .description form select').selectmenu({
        change: function () {
          $('.product-view .description form select').change();
        }
      }).parent().wrap('<div class="xs-bottom clearfix"></div>');
    });



    // xs menu with separator

    $(window).on('load', function () {

      myMenu = '.main-header .header-bottom .header-right-bottom .catalog-nav';
      $(myMenu).each(function () {
        myMenuW = $(this).width();
        myMenuH = $(this).height();
        myMenuLi = $(this).find('li').not('li ul li');
        myMenuLiCol = $(myMenuLi).length;
        myMenuLiW = [];
        $(myMenuLi).each(function (e) {
          myMenuLiW[e] = $(this).width() + 1;
        });
        myMenuLW = parseInt(eval(myMenuLiW.join('+')));
        myMenuMarg = (myMenuW - myMenuLW) / ((myMenuLiCol - 1) * 2);
        $(myMenuLi).each(function (e) {
          if (e == myMenuLiCol - 1 || $(this).next().hasClass('separator')) return false
          $(this).after('<span class="separator"></span>');
          $('.separator').css({ 'margin-left': myMenuMarg, 'margin-right': myMenuMarg, 'margin-top': (myMenuH - $('.separator').height()) / 2 });
        });
        $(myMenu).fadeTo('fast', 1);
      });

    }); // конец



    // Слайдер owl.carousel
    $('.slider-carousel').owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 7000,
      autoplayHoverPause: true,
      mouseDrag: false,
      nav: false,
      navText: false,
      autoWidth: false,
      margin: 0,
      dots: true,
      dotsContainer: '.slider-controls',
      autoplaySpeed: 2000,
      dotsSpeed: 2000,
      dragEndSpeed: 2000,
      animateOut: 'fadeOutUp',
      animateIn: 'fadeInDown',
    });



    // Слайдер owl.carousel
    $('.our-clients .xs-carousel').owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
      mouseDrag: true,
      nav: true,
      navText: false,
      autoWidth: false,
      margin: 0,
      dots: false,
      responsive: {
        544: {
          items: 2,
        },
        767: {
          items: 3,
        },
        991: {
          items: 4,
        },
        1024: {
          items: 4,
        },
        1200: {
          items: 6,
        }
      }
    });



    // Слайдер owl.carousel
    $('.thankful-letters .xs-carousel').owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
      mouseDrag: true,
      nav: true,
      navText: false,
      autoWidth: false,
      margin: 0,
      dots: false,
      responsive: {
        544: {
          items: 2,
        },
        767: {
          items: 3,
        },
        991: {
          items: 4,
        },
        1024: {
          items: 4,
        },
        1200: {
          items: 7,
        }
      }
    });

    // Слайдер наши проекты
    $('.our-works .xs-carousel').owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
      mouseDrag: true,
      nav: true,
      navText: false,
      autoWidth: false,
      margin: 30,
      dots: false,
      responsive: {
        544: {
          items: 2,
        },
        767: {
          items: 3,
        },
        991: {
          items: 4,
        },
        1024: {
          items: 4,
        },
        1200: {
          items: 4,
        }
      }
    });



    // number

    $(document).on('ready ajaxComplete', function () {
      // $('.with-sidebar main .product-view .form-item-quantity input[type="text"]').attr('type','number');
      $('.block-facetapi li').each(function (index, el) {
        //console.log($(this).children());
        if ($(this).children().hasClass('facetapi-active')) {
          $('.filter .hide').addClass('open').removeClass('hide');
          return false;
        }
      });
      $('.search-results').addClass('list-items');

    });

    // новый функционал
    // header
    if (window.innerWidth < 1045) {
      var menuWrap = document.querySelector('.main-header .header-top'),
        header = document.querySelector('.main-header'),
        regionTop = document.querySelector('.region-top'),
        hMenu = header.offsetHeight + regionTop.offsetHeight,
        burger = document.querySelector('.main-header .burger');


      if (document.querySelector('.search-result')) {
        let searchHeight = header.offsetHeight + regionTop.offsetHeight + document.querySelector('.header__search').offsetHeight;
        const vh = document.documentElement.clientHeight;

        searchHeight = (vh - searchHeight) + 'px';
        console.log(searchHeight)

        document.querySelector('.search-result').style.setProperty('height', `${searchHeight}`);
        // document.querySelector('.search-result').style.setProperty('height', "calc(100vh - ".concat(searchHeight, "px)"));
      };



      // высота меню в зависомости от шапки
      // menuWrap.style.top = hMenu + 'px';
      menuWrap.style.setProperty('height', "calc(100vh - ".concat(hMenu, "px)"));

      // открытие меню
      var openMenu = function openMenu(e) {
        if (!burger.matches('.active')) {
          burger.classList.add('active');
          menuWrap.classList.add('active');
          document.body.style.overflow = 'hidden';
        } else {
          burger.classList.remove('active');
          menuWrap.classList.remove('active');
          document.body.style.overflow = '';
        }
      };

      if (burger) {
        burger.addEventListener('click', openMenu);
      }

      // открытие подразделов в меню на мобильном
      var subMenu = document.querySelector('nav.main-nav>ul>li.expanded');

      subMenu.addEventListener('click', function (e) {
        const target = e.target.closest('li.expanded'),
          content = target.querySelector('ul');

        console.log(target);
        console.log('content: ', content.offsetHeight);

        if (!target.matches('.active')) {
          target.classList.add('active');
          content.style.maxHeight = 200 + 'px';
        } else {
          target.classList.remove('active');
          content.style.maxHeight = '';
        }
      });

      // открытие поска на мобилке
      var searchBtn = document.querySelector('.search-btn'),
        searchBlock = document.querySelector('.search-block');
      if (searchBtn) {
        searchBtn.addEventListener('click', function (e) {
          const target = e.target;
          if (target.matches('.active')) {
            target.classList.remove('active');
            searchBlock.classList.remove('active');
          } else {
            target.classList.add('active');
            searchBlock.classList.add('active');
          }
        });
      };


      const searchBtnMobile = document.querySelector('.header__search-btn-mobile');
      if (searchBtnMobile) {
        searchBtnMobile.addEventListener('click', function () {
          searchBtnMobile.classList.toggle('active');
          document.querySelector('.header__search').classList.toggle('active');
        });
      };





      // сворачивение и разворачивание текста о компании на главной
      var seoBlock = document.querySelector('.front .about');

      var openText = function openText(e) {
        var target = e.target.closest('.front .about'),
          textHeight = target.scrollHeight;

        if (!target.matches('.active')) {
          target.classList.add('active');
          target.style.maxHeight = textHeight + 'px';
        } else {
          target.classList.remove('active');
          target.style.maxHeight = '';
        }
      };

      if (seoBlock) {
        seoBlock.addEventListener('click', openText);
      }
    }


    $('.slider_point_wrap').owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 7000,
      autoplayHoverPause: true,
      mouseDrag: false,
      nav: true,
      navText: false,
      autoWidth: false,
      margin: 0,
      dots: true,
      // dotsContainer: '.slider-controls',
      autoplaySpeed: 2000,
      dotsSpeed: 2000,
      dragEndSpeed: 2000,
    });

    $('.teaser .commerce-add-to-cart .attribute-widgets').click(function () {
      var url = $(this).parents('.commerce-add-to-cart').attr('data-url');
      if (url !== undefined) {
        window.location.href = url;
      }
    });

    $(".blog .other-slider.owl-carousel").owlCarousel({
      autoplay: true,
      rewind: false,
      margin: 20,
      loop: true,
      dots: false,
      responsiveClass: true,
      autoHeight: true,
      autoplayTimeout: 7000,
      smartSpeed: 800,
      nav: true,
      navText: [
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><title>3-Arrow Right</title><g id="_3-Arrow_Right" data-name="3-Arrow Right"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"/></g></svg>',
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><title>3-Arrow Right</title><g id="_3-Arrow_Right" data-name="3-Arrow Right"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"/></g></svg>',
      ],
      responsive: {
        0: {
          items: 1.12,
        },
      },
    });

    // Конец ready
  });
})(jQuery);


(function ($) {
  Drupal.behaviors.myMetrikaBehavior = {
    attach: function (context, settings) {
      $('.commerce-add-to-cart .form-submit').once('metrika').mousedown(function () {
        ym(45582366, 'reachGoal', 'tovar_korzina');
      });

      // для форм
      $(".webform-client-form-103 .form-submit").mousedown(function () {
        var j = 1;
        // Поля
        for (var i = 0, fields = $(this).closest("form").find(".form-item input[required]"), numbersFields = fields.length; i < numbersFields; i++) {
          if ($($(fields)[i]).val() == "") {
            j++;
          };
        };

        if (j == 1) {
          ym(45582366, 'reachGoal', 'zvonok');
        };
      });
    }
  };
})(jQuery)

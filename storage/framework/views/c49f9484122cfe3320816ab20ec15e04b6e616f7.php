<!doctype html>
<html lang="<?php echo e(app()->getLocale()); ?>">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--<meta name="viewport" content="width=device-width, initial-scale=1">-->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="author" content="Tuấn Louis">
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="<?php echo " http://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>" />
    <?php echo Theme::header(); ?>

    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css?v=1.1"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <!-- Custom styles for this template -->
    <?php if(app()->getLocale() == 'en'): ?>
    <link href="https://cdn.avvietnam.com/css/style.css?v=<?php echo e(time()); ?>" rel="stylesheet">
    <?php else: ?>
    <link href="https://cdn.avvietnam.com/css/style_vi.css?v=1.8.2" rel="stylesheet">
    <?php endif; ?>

    <link href="https://cdn.avvietnam.com/css/custom.css?v=<?php echo e(time()); ?>" rel="stylesheet">
    <link href="https://cdn.avvietnam.com/css/responsive.css?v=<?php echo e(time()); ?>" rel="stylesheet">
    <link href="https://cdn.avvietnam.com/css/wait.css" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="https://cdn.avvietnam.com/dist/css/lightgallery.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.0.0/animate.min.css" />
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"
        integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    </script>

    <script src="https://cdn.avvietnam.com/js/jquery.validate.min.js"></script>
    <script src="https://cdn.avvietnam.com/js/wait.js"></script>
    <script src="https://cdn.avvietnam.com/js/jquery.appForm.js"></script>
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ERMLGCMVJW"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-ERMLGCMVJW');
    </script>
    <!-- Google Tag Manager -->

    <style>
        #info-our-team {
            display: flex;
            flex-wrap: wrap;
            row-gap: 30px;
        }

        @media (max-width: 768px) {
            .office ul li span {
                font-size: 14px !important;
            }

            .category-infomation .col-content {
                padding: 0px 15px !important;
            }

            #main-equipment {
                margin-top: 50px;
            }

            .av-large-img-item .title {
                font-size: 30px !important;
            }

            #av-category iframe,
            #av-category img {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>

<body>
    <?php
    \Debugbar::disable();
    ?>

    <style>
        .navbar-default {
            color: #fff;
            border-color: #aca1a2;
        }

        .office ul li span {
            font-size: 0.9vw;
        }

        /*.office #title2{*/
        /*    width: 25vw;*/
        /*    height: 4vw;*/
        /*}*/

        #av-detail table {
            width: 100%;
        }

        #av-detail p,
        #av-detail span {
            font-size: 16px;
        }

        #av-detail table,
        #av-detail table td {

            border: 1px solid #fff;
            padding: 10px;
        }

        .navbar-default .navbar-nav>li>a {
            color: #fff;
            top: 0px;
            padding-top: 5.6vw;
        }

        .navbar-default .navbar-nav>.dropdown>a .caret {
            border-top-color: #fff;
            border-bottom-color: #fff;
        }

        .navbar-default .navbar-brand {
            color: #fff;
        }

        .sb-chat .sb-popup-message>img {
            display: none;
        }

        #topmenu>ul>li>ul>li>ul>li:hover {
            background: transparent;
        }

        #topmenu>ul>li>ul>li>ul {}

        #topmenu>ul>li>ul>li>ul>li {
            background: transparent;
            position: relative;
            height: auto !important;
            top: auto !important;
            float: left;
            transition: none !important;
            width: 100%;
        }

        #topmenu>ul>li>ul>li>ul {
            background: transparent;
            right: 236px;
            top: 0px !important;
            position: absolute !important;
        }



        #topmenu>ul>li>ul>li {
            background: transparent;
            position: relative;
            height: auto !important;
            top: auto !important;
            float: left;
            transition: none !important;
            width: 100%;
        }

        #topmenu>ul>li>ul>li.icon-sound a:before {
            content: '';
            background: url(/img/icons/web_fix_2-09.png) no-repeat top center;
            width: 22px;
            height: 22px;
            background-size: contain;
            position: relative;
            float: left;
            margin-right: 10px;
        }

        #topmenu>ul>li>ul>li.icon-lighting a:before {
            content: '';
            background: url(/img/icons/web_fix_2-10.png) no-repeat top center;
            width: 22px;
            height: 22px;
            background-size: contain;
            position: relative;
            float: left;
            margin-right: 10px;
        }

        #topmenu>ul>li>ul>li.icon-video a:before {
            content: '';
            background: url(/img/icons/web_fix_2-11.png) no-repeat top center;
            width: 22px;
            height: 22px;
            background-size: contain;
            position: relative;
            float: left;
            margin-right: 10px;
        }

        #topmenu>ul>li>ul>li.icon-equip a:before {
            content: '';
            background: url(/img/icons/web_fix_2-12.png) no-repeat top center;
            width: 22px;
            height: 22px;
            background-size: contain;
            position: relative;
            float: left;
            margin-right: 10px;
        }

        #topmenu>ul>li>ul>li.icon-staffing a:before {
            content: '';
            background: url(/img/icons/web_fix_2-13.png) no-repeat top center;
            width: 22px;
            height: 22px;
            background-size: contain;
            position: relative;
            float: left;
            margin-right: 10px;
        }

        #topmenu>ul>li>ul>li.icon-stage a:before {
            content: '';
            background: url(/img/icons/web_fix_2-14.png) no-repeat top center;
            width: 22px;
            height: 22px;
            background-size: contain;
            position: relative;
            float: left;
            margin-right: 10px;
        }

        #topmenu>ul>li>ul>li>a,
        #topmenu>ul>li>ul>li>ul>li>a {
            font-family: 'Gilroy' !important;
            top: auto;
            /*color: #efc40d !important; */
            color: #fff !important;
            font-size: 1.2em !important;
            transition: none !important;
            padding: 5px 0px 5px 10px;
        }

        #topmenu>ul>li>ul>li>a:hover,
        #topmenu>ul>li>ul>li>ul>li>a:hover {
            padding: 5px 0px 5px 10px !important;
            color: #efc40d !important;

        }

        #topmenu>ul>li>ul>li:hover,
        #topmenu>ul>li>ul>li>ul>li:hover {
            transition: none !important;

        }




        #topmenu>ul>li:hover>ul>li>ul {
            display: none !important;
        }

        #topmenu>ul>li>ul>li:hover>ul {
            display: block !important;
        }

        #topmenu>ul>li>ul>li:hover>a {
            background: transparent;
            color: #efc40d;
            padding: 5px 0px 5px 10px;
            font-weight: normal !important;
            transition: none !important;
            font-size: 1.2em !important;
        }

        #topmenu>ul>li>ul>li>ul>li:hover>a {
            background: transparent;
            color: #efc40d;
            padding: 5px 0px 5px 10px;
            font-weight: normal !important;
            transition: none !important;
            font-size: 1.2em !important;
        }

        #topmenu ul li ul.dropdown-menu {
            background: #000;
            opacity: 0.85 !important;
            position: relative;
            top: 10px;
            width: fit-content;
            height: auto;
            float: left;
            /*column-count:1;
    -moz-column-count:1;
    -webkit-column-count:1; */
            border: 1px solid #939393;

        }



        #topmenu>ul>li>ul.dropdown-menu:after {
            position: absolute;
            top: -18px;
            display: inline-block;
            border-right: 21px solid transparent;
            border-bottom: 21px solid #000;
            border-left: 21px solid transparent;
            content: '';
            opacity: 1;
            left: 29px;
            background-position: center 5px center;
        }

        #topmenu>ul>li>ul.dropdown-menu:before {
            border-bottom: 21px solid #939393;
            border-left: 21px solid transparent;
            border-right: 21px solid transparent;
            content: "";
            display: inline-block;
            position: absolute;
            top: -21px;
            left: 29px;
        }

        #topmenu>ul>li>ul>li:hover::before {
            background: #000;

        }

        #top-navbar-menu {
            z-index: 99999 !important;
        }

        .language-wrapper .dropdown-menu li img {
            margin: 4px;
        }

        #av-core-value .item {
            background: #000;
            padding: 20px;
            height: fit-content;

        }

        .language-wrapper {
            display: none;
            position: fixed;
            right: 0px;
            top: 50px;
            z-index: 1000;
        }

        .language-wrapper .btn {
            color: #fff !important;
        }
    </style>
    <div id="wrapper">
        <div id="av-object">
            <div id="av-object-first">
                <img src="/img/loa-line-array.png" alt="loa-line-array" width="90">

            </div>
            <div class="language-wrapper">
                <?php echo apply_filters('language_switcher'); ?>

            </div>
            <div id="av-object-last">

                <img src="/img/loa-line-array.png" alt="loa-line-array" width="90">

            </div>

        </div>

    </div>
    <div class="container-wrapper">
        <section id="header">
            <div class="container-fluid">

                <!-- Static navbar -->
                <nav id="top-navbar-menu" class="navbar navbar-default navbar-fixed-top">
                    <div class="av-container">
                        <div class="row">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                    data-target="#topmenu" aria-expanded="false" aria-controls="navbar">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                                <a href="<?php echo e(route('public.index')); ?>" class="visible-xs"><img width="120"
                                        src="/img/logo-av.png"></a>
                            </div>
                            <div id="topmenu" class="navbar-collapse collapse">
                                <?php if(isMobile()): ?>

                                <?php echo Menu::renderMenuLocation('menu-top-left', [
                                'options' => ['class' => 'nav navbar-nav mb0'],
                                'view' => 'main-menu-left',
                                ]); ?>


                                <?php echo Menu::renderMenuLocation('menu-top-right', [
                                'options' => ['class' => 'nav navbar-nav mt0'],
                                'view' => 'main-menu-right',
                                ]); ?>


                                <?php else: ?>

                                <?php echo Menu::renderMenuLocation('menu-top-left', [
                                'options' => ['class' => 'nav navbar-nav navbar-left'],
                                'view' => 'main-menu-left',
                                ]); ?>


                                <ul id="logo-top" class="nav navbar-nav">
                                    <li><a href="<?php echo e(route('public.index')); ?>">&nbsp;</a></li>
                                </ul>

                                <!--<li><a href="/category.php">AV Services</a>

			</li>-->
                                <?php echo Menu::renderMenuLocation('menu-top-right', [
                                'options' => ['class' => 'nav navbar-nav navbar-right'],
                                'view' => 'main-menu-right',
                                ]); ?>

                                <?php endif; ?>

                            </div>
                            <!--/.nav-collapse -->
                        </div><!-- .row -->
                    </div>
                    <!--/.container -->
                </nav>



            </div> <!-- /container -->



        </section>



        <script>
            // Dropdown Menu Fade
jQuery(document).ready(function () {
    $(".dropdown").hover(

    function () {
        $('.dropdown-menu', this).stop().fadeIn("fast");
    },

    function () {
        $('.dropdown-menu', this).stop().fadeOut("fast");
    });
});
        </script><?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/partials/header.blade.php ENDPATH**/ ?>
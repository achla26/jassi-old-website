<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title><?php echo $system_title; ?></title>
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo IMAGE_PATH; ?>other/<?php echo $favicon; ?>" />
    <link rel="canonical" href="<?php echo SYSTEM_PATH; ?>" />
    <meta property="og:site_name" content="<?php echo $system_author; ?>" />
    <meta property="og:title" content="HOME &mdash; <?php echo $system_author; ?>" />
    <meta property="og:url" content="<?php echo SYSTEM_PATH; ?>" />
    <meta itemprop="name" content="<?php echo $system_author; ?>" />
    <meta itemprop="url" content="<?php echo SYSTEM_PATH; ?>" />
    <meta name="description" content="<?php echo $seo_description; ?>">
    <meta name="keywords" content="<?php echo $seo_keyword; ?>">
    <!-- Stylesheet -->
    <link rel="stylesheet" href="<?= SYSTEM_PATH?>style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">


</head>

<body>
    <!-- Preloader -->
    <!-- <div id="preloader">
        <div class="loader"></div>
    </div> -->
    <!-- /Preloader -->

    <!-- Top Search Form Area -->
    <div class="top-search-area">
        <div class="modal fade" id="searchModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <!-- Close -->
                        <button type="button" class="btn close-btn" data-dismiss="modal"><i class="ti-close"></i></button>
                        <!-- Form -->
                        <form action="index.html" method="post">
                            <input type="search" name="top-search-bar" class="form-control" placeholder="Search and hit enter...">
                            <button type="submit">Search</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Area Start -->
    <header class="header-area">
        <!-- Main Header Start -->
        <div class="main-header-area">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <!-- Classy Menu -->
                    <nav class="classy-navbar justify-content-between" id="alimeNav">

                        <!-- Logo -->
                        <a class="nav-brand" href="index.html"><img src="img/core-img/logo.png" alt=""></a>

                        <!-- Navbar Toggler -->
                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>

                        <!-- Menu -->
                        <div class="classy-menu">
                            <!-- Menu Close Button -->
                            <div class="classycloseIcon">
                                <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                            </div>
                            <!-- Nav Start -->
                            <div class="classynav">
                                <ul id="nav">
                                    <li class="active"><a href="<?php echo SYSTEM_PATH; ?>">Home</a></li>
                                    <!-- <li><a href="#">Pages</a>
                                        <ul class="dropdown">
                                            <li><a href="index.html">- Home</a></li>
                                            <li><a href="about.html">- About</a></li>
                                            <li><a href="gallery.html">- Gallery</a></li>
                                            <li><a href="blog.html">- Blog</a></li>
                                            <li><a href="single-blog.html">- Blog Details</a></li>
                                            <li><a href="contact.html">- Contact</a></li>
                                             
                                        </ul>
                                    </li> -->
                                    <li><a href="<?php echo SYSTEM_PATH; ?>about">About</a></li>
                                    <!-- <li><a href="<?php echo SYSTEM_PATH; ?>gallery">Gallery</a></li> -->
                                    <li><a href="<?php echo SYSTEM_PATH; ?>blog">Blog</a></li>
                                    <li><a href="<?php echo SYSTEM_PATH; ?>contact">Contact</a></li>
                                </ul>

                                <!-- Search Icon -->
                                <div class="search-icon" data-toggle="modal" data-target="#searchModal"><i class="ti-search"></i></div>
                            </div>
                            <!-- Nav End -->
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- Header Area End -->
<?php
$site_name = 'Business World';
$page_title = $page_title ?? 'Home';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title . ' - ' . $site_name, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..700;1,9..40,300..700&family=Plus+Jakarta+Sans:ital,wght@0,300..700;1,300..700&display=swap">
    <link rel="stylesheet" href="/assets/css/vendors/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/main.min.css">
</head>

<body>
    <header class="site-header">
        <div class="container">
            <div class="site-header__inner">
                <div class="site-header__brand">
                    <a class="site-header__logo-text" href="https://businessworld.dev.myanmarcafe.trade/" rel="home">
                        Business World </a>
                </div>

                <button type="button" class="dd-nav-burger" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <div class="dd-nav-overlay" aria-hidden="true"></div>

                <nav class="dd-nav" id="main-nav" aria-label="Primary navigation">
                    <button type="button" class="dd-nav__close" aria-label="Close menu"></button>
                    <ul id="menu-main-menu" class="dd-nav__list">
                        <li id="menu-item-27" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-27"><a href="https://businessworld.dev.myanmarcafe.trade/">Home</a></li>
                        <li id="menu-item-26" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-26"><a href="https://businessworld.dev.myanmarcafe.trade/about-us/">About Us</a></li>
                        <li id="menu-item-25" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-25"><a href="https://businessworld.dev.myanmarcafe.trade/products/">Products</a></li>
                        <li id="menu-item-24" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-24"><a href="https://businessworld.dev.myanmarcafe.trade/resources/">Resources</a></li>
                        <li id="menu-item-23" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23"><a href="https://businessworld.dev.myanmarcafe.trade/career/">Career</a></li>
                        <li id="menu-item-22" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-22"><a href="https://businessworld.dev.myanmarcafe.trade/contact-us/">Contact Us</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
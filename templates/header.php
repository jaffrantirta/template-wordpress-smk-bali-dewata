<!DOCTYPE html>
<!--

██╗  ██╗ ██████╗ ██╗  ██╗    ██████╗ ███████╗██╗   ██╗
██║  ██║██╔═████╗██║  ██║    ██╔══██╗██╔════╝██║   ██║
███████║██║██╔██║███████║    ██║  ██║█████╗  ██║   ██║
╚════██║████╔╝██║╚════██║    ██║  ██║██╔══╝  ╚██╗ ██╔╝
     ██║╚██████╔╝     ██║    ██████╔╝███████╗ ╚████╔╝
     ╚═╝ ╚═════╝      ╚═╝    ╚═════╝ ╚══════╝  ╚═══╝

LOPEZ TEAM
-->
<html lang="en" class="scroll-smooth overscroll-none">

<head>
   <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-G13S9QZYRB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-G13S9QZYRB');
</script>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-black'); ?>>
 <?php
    // Get hero background image from Customizer
    $logo = get_theme_mod('logo_image');

    ?>
    <header class="sticky text-white md:hidden backdrop-blur-xl bg-black/30 shadow-[0_8px_32px_0_rgba(251,185,36,0.1)]">
        <div class="logo">
            <a href="<?php echo home_url(); ?>">
                <img src="<?php echo esc_url($logo); ?>"
                    alt="Bali Luxury Transport Logo">
            </a>
        </div>
        <button class="hamburger-menu" aria-label="Menu"> <i class="ti ti-menu-deep"></i>
        </button>
        <div class="flex main-nav header-transparent backdrop-blur-xl bg-black/40 border border-white/10">
            <?php custom_nav_menu(); ?>
        </div>
    </header>

    <header class="sticky hidden text-white md:flex backdrop-blur-xl bg-black/30 border-b border-white/10 shadow-[0_8px_32px_0_rgba(251,185,36,0.1)]">
        <div class="container px-4 mx-auto">
            <div class="flex items-center justify-between w-full">
                <div class="logo">
                    <a href="<?php echo home_url(); ?>">
                        <img src="<?php echo esc_url($logo); ?>"
                            alt="Visit Padar Island Logo">
                    </a>
                </div>
                <button class="hamburger-menu" aria-label="Menu">
                    <i class="ti ti-menu-deep"></i>
                </button>
                <nav class="flex main-nav">
                    <?php custom_nav_menu(); ?>
                </nav>
            </div>
        </div>
    </header>

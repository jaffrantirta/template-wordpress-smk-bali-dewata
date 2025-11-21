 <?php
    // Get hero background image from Customizer
    $logo = get_theme_mod('logo_image');

    ?>
<footer class="relative py-8 text-white md:py-12 bg-gradient-to-b from-black via-gray-900 to-black">
    <div class="container px-4 mx-auto">
        <div class="flex flex-col items-center justify-center p-8">
            <div class="flex items-center justify-center w-16 h-16 mb-4 rounded-full backdrop-blur-md bg-lbyellow/10 border border-lbyellow/20">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo esc_url($logo); ?>"
                        alt="Bali Luxury Transport Logo">
                </a>
            </div>
            <p class="text-xl leading-relaxed text-gray-300">
                Your Trusted Bali Luxury Transport Experts
            </p>
        </div>
        <div class="flex flex-col items-center justify-center mt-8">
            <h2 class="py-5 text-xl leading-relaxed text-gray-300 md:text-2xl">
                Our Partners
            </h2>
            <?php
            // Get partners from customizer
            $partners = vpi_get_footer_partners();

            // Default fallback partners if no customizer partners set
            if (empty($partners)) {
                $partners = array(
                    array(
                        'image' => home_url() . '/wp-content/uploads/2025/08/Juara-Holding-Group-Logo.png',
                        'url' => 'https://juaraholding.com/',
                        'title' => 'Juara Holding Group Logo'
                    ),
                    array(
                        'image' => home_url() . '/wp-content/uploads/2025/08/indonesia-juara-trip-Logo.png',
                        'url' => 'https://indonesiajuara.asia/',
                        'title' => 'Indonesia Juara Trip'
                    ),
                    array(
                        'image' => home_url() . '/wp-content/uploads/2025/08/Main-Logo-Juara-Production-1.png',
                        'url' => 'https://juaraproduction.com/',
                        'title' => 'Juara Production Logo'
                    ),
                    array(
                        'image' => home_url() . '/wp-content/uploads/2025/08/Bali-Premium-Trip-Logo.png',
                        'url' => 'https://balipremiumtrip.com/',
                        'title' => 'Bali Premium Trip Logo'
                    ),
                    array(
                        'image' => home_url() . '/wp-content/uploads/2025/08/labuan-bajo-production-Logo.webp',
                        'url' => 'https://www.labuanbajoproductions.com/',
                        'title' => 'Labuan Bajo Production'
                    ),
                    array(
                        'image' => home_url() . '/wp-content/uploads/2025/08/komodo-luxury-Logo.webp',
                        'url' => 'https://www.komodoluxury.com/',
                        'title' => 'Komodo Luxury Logo'
                    ),
                    array(
                        'image' => home_url() . '/wp-content/uploads/2025/08/Bali-Premium-Villa-Logo.png',
                        'url' => 'https://balipremiumvilla.com/',
                        'title' => 'Bali Premium Villa Logo'
                    )
                );
            }

            $partner_count = count($partners);
            ?>
            <div class="flex flex-wrap items-center justify-center gap-4 mb-4">
                <?php
                // Loop through partners
                foreach ($partners as $partner) :
                    if (!empty($partner['image'])) :
                ?>
                <div class="flex items-center justify-center p-3 rounded-xl backdrop-blur-md bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/30 transition-all duration-300">
                    <?php if (!empty($partner['url'])) : ?>
                        <a href="<?php echo esc_url($partner['url']); ?>" target="_blank" rel="noopener noreferrer" class="block transition-opacity hover:opacity-80">
                    <?php endif; ?>
                        <img
                            src="<?php echo esc_url($partner['image']); ?>"
                            alt="<?php echo esc_attr($partner['title']); ?>"
                            title="<?php echo esc_attr($partner['title']); ?>"
                            class="object-contain w-16 h-16">
                    <?php if (!empty($partner['url'])) : ?>
                        </a>
                    <?php endif; ?>
                </div>
                <?php
                    endif;
                endforeach;
                ?>
            </div>

        </div>
        <div class="pt-6 mt-8 border-t border-white/10">
            <p class="text-xs text-center text-gray-300 md:text-base">Copyright © <?php echo date('Y'); ?> Bali Luxury Transport. All Rights Reserved</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>

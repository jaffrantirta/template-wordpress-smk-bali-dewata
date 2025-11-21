<?php get_template_part('templates/header'); ?>

<?php
$post_id = get_the_ID();
$reading_time = function_exists('calculate_reading_time') ? calculate_reading_time($post_id) : 5;
?>

<!-- Single Post Hero -->
<section class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="flex items-center mb-6 text-sm">
                <a href="<?php echo esc_url(home_url()); ?>" class="transition-colors duration-300 text-gray-400 hover:text-lbyellow">Home</a>
                <i class="mx-2 text-gray-600 ti ti-chevron-right"></i>
                <a href="<?php echo esc_url(home_url('/blog')); ?>" class="transition-colors duration-300 text-gray-400 hover:text-lbyellow">Blog</a>
                <?php
                $categories = get_the_category();
                if ($categories) :
                ?>
                    <i class="mx-2 text-gray-600 ti ti-chevron-right"></i>
                    <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="transition-colors duration-300 text-lbyellow hover:text-yellow-400">
                        <?php echo esc_html($categories[0]->name); ?>
                    </a>
                <?php endif; ?>
            </nav>

            <!-- Title -->
            <h1 class="mb-6 text-3xl font-bold leading-tight text-white md:text-5xl">
                <?php the_title(); ?>
            </h1>

            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 mb-8 text-sm text-gray-400">
                <div class="flex items-center">
                    <img class="w-8 h-8 mr-2 rounded-full border border-white/20"
                        src="<?php echo esc_url(get_avatar_url(get_the_author_meta('ID'))); ?>"
                        alt="<?php echo esc_attr(get_the_author_meta('display_name')); ?>">
                    <span class="text-white"><?php echo esc_html(get_the_author_meta('display_name')); ?></span>
                </div>
                <div class="flex items-center">
                    <i class="mr-2 ti ti-calendar text-lbyellow"></i>
                    <span><?php echo get_the_date('F j, Y'); ?></span>
                </div>
                <div class="flex items-center">
                    <i class="mr-2 ti ti-clock text-lbyellow"></i>
                    <span><?php echo $reading_time; ?> min read</span>
                </div>
            </div>

            <!-- Featured Image -->
            <?php if (has_post_thumbnail()) : ?>
                <div class="mb-8 overflow-hidden rounded-2xl">
                    <img class="object-cover w-full h-auto"
                        src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>"
                        alt="<?php echo esc_attr(get_the_title()); ?>"
                        title="<?php echo esc_attr(get_the_title()); ?>">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Post Content -->
<section class="py-8 bg-gradient-to-b from-gray-900 via-black to-gray-900 md:py-12">
    <div class="container px-4 mx-auto md:px-8">
        <div class="max-w-4xl mx-auto">
            <article class="p-8 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 md:p-12">
                <div class="prose prose-lg prose-invert max-w-none
                    prose-headings:text-lbyellow prose-headings:font-bold
                    prose-h2:text-2xl prose-h2:md:text-3xl prose-h2:mt-8 prose-h2:mb-4
                    prose-h3:text-xl prose-h3:md:text-2xl prose-h3:mt-6 prose-h3:mb-3
                    prose-p:text-gray-300 prose-p:leading-relaxed prose-p:mb-4
                    prose-a:text-lbyellow prose-a:no-underline hover:prose-a:underline
                    prose-strong:text-white
                    prose-ul:text-gray-300 prose-ol:text-gray-300
                    prose-li:mb-2
                    prose-blockquote:border-l-lbyellow prose-blockquote:text-gray-300 prose-blockquote:italic
                    prose-img:rounded-xl
                    prose-figcaption:text-gray-400 prose-figcaption:text-center">
                    <?php the_content(); ?>
                </div>

                <!-- Tags -->
                <?php
                $tags = get_the_tags();
                if ($tags) :
                ?>
                    <div class="flex flex-wrap items-center gap-2 pt-8 mt-8 border-t border-white/10">
                        <span class="mr-2 text-sm font-semibold text-white">Tags:</span>
                        <?php foreach ($tags as $tag) : ?>
                            <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                                class="px-3 py-1 text-xs font-medium transition-all duration-300 rounded-full bg-white/10 text-gray-300 hover:bg-lbyellow/20 hover:text-lbyellow">
                                <?php echo esc_html($tag->name); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Share Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-6 mt-6 border-t border-white/10">
                    <span class="text-sm font-semibold text-white">Share:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>"
                        target="_blank" rel="noopener noreferrer"
                        class="flex items-center justify-center w-10 h-10 transition-all duration-300 rounded-full bg-white/10 text-gray-300 hover:bg-lbyellow/20 hover:text-lbyellow">
                        <i class="ti ti-brand-facebook"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>"
                        target="_blank" rel="noopener noreferrer"
                        class="flex items-center justify-center w-10 h-10 transition-all duration-300 rounded-full bg-white/10 text-gray-300 hover:bg-lbyellow/20 hover:text-lbyellow">
                        <i class="ti ti-brand-x"></i>
                    </a>
                    <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' - ' . get_permalink()); ?>"
                        target="_blank" rel="noopener noreferrer"
                        class="flex items-center justify-center w-10 h-10 transition-all duration-300 rounded-full bg-white/10 text-gray-300 hover:bg-lbyellow/20 hover:text-lbyellow">
                        <i class="ti ti-brand-whatsapp"></i>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Related Posts -->
<section class="py-12 bg-gradient-to-b from-gray-900 via-black to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center">
            <h2 class="mb-4 text-2xl font-bold text-white md:text-4xl">
                Related <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Articles</span>
            </h2>
        </div>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <?php
            $categories = get_the_category();
            if ($categories) {
                $category_ids = array();
                foreach ($categories as $category) {
                    $category_ids[] = $category->term_id;
                }

                $related_query = new WP_Query(array(
                    'category__in' => $category_ids,
                    'post__not_in' => array(get_the_ID()),
                    'posts_per_page' => 3,
                    'ignore_sticky_posts' => 1
                ));

                if ($related_query->have_posts()) {
                    while ($related_query->have_posts()) {
                        $related_query->the_post();
                        get_template_part('template-parts/blog');
                    }
                    wp_reset_postdata();
                } else {
                    // Show latest posts if no related posts
                    $latest_query = new WP_Query(array(
                        'post__not_in' => array(get_the_ID()),
                        'posts_per_page' => 3,
                        'ignore_sticky_posts' => 1
                    ));

                    if ($latest_query->have_posts()) {
                        while ($latest_query->have_posts()) {
                            $latest_query->the_post();
                            get_template_part('template-parts/blog');
                        }
                        wp_reset_postdata();
                    } else {
                        echo '<div class="col-span-3 p-8 text-center rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10">';
                        echo '<p class="text-gray-400">No related posts found.</p>';
                        echo '</div>';
                    }
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative py-16 overflow-hidden md:py-24">
    <?php
    $cta_bg_img = get_theme_mod('cta_background_image');
    if (empty($cta_bg_img)) {
        $cta_bg_img = home_url() . '/wp-content/uploads/2025/08/padar-sunset.webp';
    }
    ?>
    <div class="absolute inset-0 opacity-20">
        <img src="<?php echo esc_url($cta_bg_img); ?>"
            alt="Bali Luxury Transport - Book Now"
            title="Book Your Luxury Transport Today"
            class="object-cover w-full h-full">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r via-black/60 to-black/[0.8]" style="--tw-bg-opacity: 0.8"></div>

    <div class="container relative z-10 px-4 mx-auto text-center">
        <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
            Ready for Your
            <span class="block text-lbyellow">Luxury Journey?</span>
        </h2>
        <p class="max-w-2xl mx-auto mb-8 text-base leading-relaxed text-gray-300 md:text-lg">
            Book your luxury transport with Bali Luxury Transport and experience the best of Bali in comfort and style.
        </p>
        <a href="https://wa.me/13433085309?text=Hello%20Bali%20Luxury%20Transport%2C%20I%27m%20ready%20to%20book%20my%20luxury%20transport"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-block px-8 py-4 text-lg font-bold text-black transition-all duration-300 transform bg-lbyellow hover:bg-yellow-500 hover:scale-105">
            Book Your Luxury Transport <i class="ml-2 text-black ti ti-arrow-right"></i>
        </a>
    </div>
</section>

<?php get_template_part('templates/footer'); ?>

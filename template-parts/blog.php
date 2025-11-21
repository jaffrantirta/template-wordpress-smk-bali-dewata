<?php
/**
 * Template Name: Blog Page
 * Template Post Type: page
 *
 * Template for displaying blog posts listing
 *
 * @package Bali_Luxury_Transport
 */

get_template_part('templates/header');
?>

<!-- Blog Archive Section -->
<section class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h1 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                Our <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Blog</span>
            </h1>
            <p class="max-w-3xl mx-auto text-base leading-relaxed text-gray-300 md:text-lg">
                Discover travel tips, destination guides, and insights about luxury transportation in Bali
            </p>
        </div>

        <?php
        // Query for blog posts
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $blog_query = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 9,
            'paged' => $paged
        ));

        if ($blog_query->have_posts()) :
        ?>
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                <?php
                while ($blog_query->have_posts()) :
                    $blog_query->the_post();
                ?>
                    <article class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 group hover:bg-white/10 hover:border-lbyellow/40 hover:-translate-y-2 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="relative h-48 overflow-hidden">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium_large'); ?>"
                                        alt="<?php echo esc_attr(get_the_title()); ?>"
                                        title="<?php echo esc_attr(get_the_title()); ?>"
                                        class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                                </a>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                                <?php
                                $categories = get_the_category();
                                if ($categories) :
                                ?>
                                    <div class="absolute top-3 left-3">
                                        <span class="px-3 py-1 text-xs font-semibold text-black bg-lbyellow">
                                            <?php echo esc_html($categories[0]->name); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="p-6">
                            <div class="flex items-center mb-3 text-xs text-gray-400">
                                <span class="flex items-center mr-4">
                                    <i class="mr-1 ti ti-calendar"></i>
                                    <?php echo get_the_date('M j, Y'); ?>
                                </span>
                                <span class="flex items-center">
                                    <i class="mr-1 ti ti-user"></i>
                                    <?php echo get_the_author(); ?>
                                </span>
                            </div>

                            <h3 class="mb-3 text-lg font-bold text-white transition-colors duration-300 group-hover:text-lbyellow line-clamp-2">
                                <a href="<?php the_permalink(); ?>" class="hover:text-lbyellow">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <p class="mb-4 text-sm leading-relaxed text-gray-300 line-clamp-3">
                                <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                            </p>

                            <a href="<?php the_permalink(); ?>"
                                class="inline-flex items-center text-sm font-semibold transition-colors duration-300 text-lbyellow hover:text-yellow-400">
                                Read More <i class="ml-2 ti ti-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php
                endwhile;
                ?>
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-12">
                <nav class="flex items-center space-x-2">
                    <?php
                    $pagination = paginate_links(array(
                        'total' => $blog_query->max_num_pages,
                        'current' => $paged,
                        'type' => 'array',
                        'prev_text' => '<i class="ti ti-chevron-left"></i>',
                        'next_text' => '<i class="ti ti-chevron-right"></i>',
                    ));

                    if ($pagination) :
                        foreach ($pagination as $page) :
                            $page = str_replace(
                                'page-numbers',
                                'page-numbers px-4 py-2 text-sm font-medium transition-all duration-300 rounded-lg backdrop-blur-xl bg-white/5 border border-white/10 text-gray-300 hover:bg-white/10 hover:border-lbyellow/40 hover:text-lbyellow',
                                $page
                            );
                            $page = str_replace(
                                'current',
                                'current bg-lbyellow text-black border-lbyellow hover:bg-lbyellow hover:text-black',
                                $page
                            );
                            echo $page;
                        endforeach;
                    endif;

                    wp_reset_postdata();
                    ?>
                </nav>
            </div>

        <?php else : ?>
            <div class="p-12 text-center rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10">
                <i class="mb-4 text-6xl ti ti-article-off text-gray-500"></i>
                <h2 class="mb-2 text-2xl font-bold text-white">No Posts Found</h2>
                <p class="text-gray-300">We couldn't find any posts. Check back later for new content!</p>
            </div>
        <?php endif; ?>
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
            Book Your Luxury
            <span class="block text-lbyellow">Transport Today</span>
        </h2>
        <p class="max-w-2xl mx-auto mb-8 text-base leading-relaxed text-gray-300 md:text-lg">
            Ready to experience Bali like never before? Book your luxury transport with Bali Luxury Transport and indulge in a seamless, VIP experience.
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

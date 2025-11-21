<?php get_template_part('templates/header'); ?>

<?php
$post_id = get_the_ID();
$reading_time = calculate_reading_time($post_id);
?>
<article class="pt-4 md:pt-12 ad-single-blog-1">
    <div class="container px-3 mx-auto">
        <div class="flex justify-center">
            <div class="md:w-1/2">
                <?php
                $post_type = get_post_type();
                if ($post_type === 'post') {
                    echo '<div class="flex items-center mb-4">';
                    echo '<a href="' . esc_url(home_url()) . '" class="mr-2 text-sm font-medium text-bptgold hover:text-bptgold">Home /</a>';
                    echo '<a href="' . esc_url(home_url('/blog')) . '" class="mr-2 text-sm font-medium text-bptgold hover:text-bptgold">Blog /</a>';
                    $categories = get_the_category();
                    $isFirst = true;
                    foreach ($categories as $category) {
                        $separator = $isFirst ? '' : ' / ';
                        echo $separator . '<a href="' . esc_url(get_category_link($category->term_id)) . '" class="mr-2 text-sm font-medium text-bptgold hover:text-bptgold">' . esc_html($category->name) . '</a>';
                        $isFirst = false;
                    }
                    echo '</div>';
                }
                ?>
                <h1 class="mb-4 text-2xl font-semibold leading-tight md:text-4xl"><?php the_title(); ?></h1>
                <div class="flex items-center mt-4 mb-4 md:mb-8">
                    <div class="flex items-center mr-4">
                        <img class="w-5 h-5 mr-2 rounded-full"
                            src="<?php echo esc_url(get_avatar_url(get_the_author_meta('ID'))); ?>"
                            alt="<?php echo esc_attr(get_the_author_meta('display_name')); ?>">
                        <div class="text-sm">
                            <p class="leading-none"><?php echo esc_html(get_the_author_meta('display_name')); ?></p>
                        </div>
                    </div>
                    <div class="flex items-center mr-4">
                        <i class="w-5 h-5 mr-2 text-xl ti ti-calendar-event"></i>
                        <p class="text-xs"><?php echo get_the_date('F j, Y'); ?></p>
                    </div>
                    <div class="flex items-center">
                        <i class="w-5 h-5 mr-2 text-xl ti ti-clock"></i>
                        <p class="pl-1 text-xs"><?php echo $reading_time; ?> min read</p>
                    </div>
                </div>
                <?php if (has_post_thumbnail()) : ?>
                <img class="object-cover w-full mb-4 rounded-none" src="<?php echo get_the_post_thumbnail_url(); ?>"
                    alt="<?php the_title(); ?>">
                <?php endif; ?>
                <div
                    class="prose prose-lg prose-a:text-bptgold prose-figcaption:text-bptgold prose-strong:text-bptgold prose-headings:text-bptgold hover:prose-a:text-white prose-tr:odd:bg-white prose-tr:even:!bg-bptdarkblue prose-tr:odd:text-bptdarkblue prose-tr:even:!text-white hover:prose-a:underline prose-zinc">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
</article>
<section class="px-3 py-8 ad-realted-post">
    <div class="container mx-auto">
        <div class="flex justify-center">
            <div class="md:w-1/2">
                <h2 class="mb-3 text-3xl font-medium">Related Article</h2>
                <div class="grid grid-rows-3">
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
                    ?>
                    <div class="flex items-start space-x-4 rounded-none p-0.5 md:p-2">
                        <div class="flex-shrink-0 w-1/3">
                            <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php echo get_permalink(); ?>">
                                <?php the_post_thumbnail('related-post-thumbnail', ['class' => 'w-full h-full object-cover rounded-none']); ?>
                            </a>
                            <?php endif; ?>
                        </div>
                        <div class="w-2/3">
                            <h3 class="text-sm font-bold md:mb-2 md:text-xl"><a target="_blank"
                                    href="<?php the_permalink(); ?>" class="text-bptgold"><?php the_title(); ?></a></h3>
                            <!-- <p class="text-sm text-gray-700 md:mb-2 md:text-lg"><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p> -->
                            <div class="text-sm text-gray-700 md:mb-2 md:text-lg">
                                <p class="block text-xs excerpt-mobile md:hidden">
                                    <?php echo wp_trim_words(get_the_excerpt(), 10, '...'); ?></p>
                                <p class="hidden text-sm excerpt-desktop md:block">
                                    <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                            }
                            wp_reset_postdata();
                        } else {
                            echo '<p class="text-gray-500">No related posts found.</p>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_template_part('templates/footer'); ?>
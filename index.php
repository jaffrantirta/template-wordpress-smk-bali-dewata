<?php get_template_part('templates/header'); ?>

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

        <?php if (have_posts()) : ?>
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/blog');
                endwhile;
                ?>
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-12">
                <nav class="flex items-center space-x-2">
                    <?php
                    $pagination = paginate_links(array(
                        'type' => 'array',
                        'prev_text' => '<i class="ti ti-chevron-left"></i>',
                        'next_text' => '<i class="ti ti-chevron-right"></i>',
                    ));

                    if ($pagination) :
                        foreach ($pagination as $page) :
                            // Add custom classes to pagination links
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

<?php get_template_part('templates/footer'); ?>

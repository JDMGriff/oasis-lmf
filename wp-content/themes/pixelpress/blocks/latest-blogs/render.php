<?php
    $title = get_field('title');
    $showLatestBlogs = get_field('show_latest_blogs');
    $selectedPosts = get_field('selected_posts');
?>
<?php if($showLatestBlogs === true): ?>
<section class="latest-blogs py-20 bg-[var(--off-white)]">
    <div class="container mx-auto px-4">
        <div class="w-full flex flex-col items-start md:flex-row md:items-center justify-between">
            <h3 class="title-mark mb-4">
                <?php echo $title ?>
            </h3>

            <a class="text-rm text-[var(--brand-red)] font-semibold mb-6 md:mb-0" href="/news-events/">
                View all news 
            </a>
        </div>
        <!-- Blog Loop -->
        <?php
        $queryArgs = [
            'post_type'      => 'post',
            'posts_per_page' => 4,
            'post_status'    => 'publish',
        ];

        if (!empty($selectedPosts)) {
            $selectedPostIds = array_map(
                static function ($post) {
                    return $post instanceof WP_Post ? $post->ID : (int) $post;
                },
                (array) $selectedPosts
            );

            $selectedPostIds = array_slice(array_filter($selectedPostIds), 0, 4);

            if (!empty($selectedPostIds)) {
                $queryArgs['post__in'] = $selectedPostIds;
                $queryArgs['orderby'] = 'post__in';
            }
        }

        $latest_posts = new WP_Query($queryArgs);

        if ($latest_posts->have_posts()) : ?>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php while ($latest_posts->have_posts()) :
                    $latest_posts->the_post();
                    ?>
                    
                    <article class="flex flex-col h-full">
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', ['class' => 'latest-blogs__image']); ?>
                            <?php else : ?>
                                <span class="latest-blogs__image-placeholder" aria-hidden="true"></span>
                            <?php endif; ?>

                            <div class="text-xs text-white bg-[var(--brand-red)] rounded-full px-2 py-1 inline-block mt-4 font-semibold">
                                <?php echo get_the_date('F, Y'); ?>
                            </div>

                            <h5 class="text-xl font-semibold mt-3 mb-2"><?php the_title(); ?></h5>
                        </a>

                        <p class="mb-4">
                            <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                        </p>

                        <a class="latest-blogs-rm mt-auto font-medium inline-block w-max pb-1 border-b border-[var(--brand-red)]" href="<?php the_permalink(); ?>">
                            Read More
                        </a>
                    </article>

                <?php endwhile; ?>
            </div>

            <?php wp_reset_postdata();
        endif;
        ?>        
    </div>
</section>
<?php endif; ?>

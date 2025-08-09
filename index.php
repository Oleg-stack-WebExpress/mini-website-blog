<?php get_header(); ?>

<div class="container">

    <h1>Комедийный клуб - стендап-истории:</h1>

    <div class="row">
        <div class="col-12 col-md-8">
            <?php

            $query = new WP_Query([
                'post_type' => 'post',
                'posts_per_page' => 10
            ]);

            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    ?>

                    <h3><?php the_title(); ?></h3>
                    <?php
                    if (!function_exists('add_popup_class_to_images')) {
                        function add_popup_class_to_images($content)
                        {
                            $content = preg_replace(
                                '/<a(.*?)href="(.*?\.(jpg|jpeg|png|gif|webp|bmp))"(.*?)>/i',
                                '<a$1href="$2" class="post-popup-link"$4>',
                                $content
                            );

                            $content = preg_replace(
                                '/<img(.*?)src="(.*?\.(jpg|jpeg|png|gif|webp|bmp))"(.*?)>/i',
                                '<a href="$2" class="post-popup-link"><img$1src="$2"$4></a>',
                                $content
                            );

                            return $content;
                        }
                        add_filter('the_content', 'add_popup_class_to_images', 999);
                    }
                    the_content();
                    ?>
                    <hr>
                    <?php
                }
                wp_reset_postdata();
            } else {
                echo '<p>Постов нет</p>';
            }
            ?>
        </div>
        <div class="col-12 col-md-4">
            <?php dynamic_sidebar('blog-sidebar'); ?>
        </div>
    </div>
</div>




<?php get_footer(); ?>
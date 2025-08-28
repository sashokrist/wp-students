<main id="primary" class="site-main">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php
                    if (is_singular()) :
                        the_title('<h1 class="entry-title">', '</h1>');
                    else :
                        the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
                    endif;

                    if ('post' === get_post_type()) :
                        ?>
                        <div class="entry-meta">
                            <span class="posted-on">
                                <?php
                                printf(
                                    esc_html__('Posted on %s', 'students-theme'),
                                    '<time class="entry-date published updated" datetime="' . esc_attr(get_the_date(DATE_W3C)) . '">' . esc_html(get_the_date()) . '</time>'
                                );
                                ?>
                            </span>
                            <span class="byline">
                                <?php
                                printf(
                                    esc_html__('by %s', 'students-theme'),
                                    '<span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span>'
                                );
                                ?>
                            </span>
                        </div><!-- .entry-meta -->
                    <?php endif; ?>
                </header><!-- .entry-header -->

                <?php if (has_post_thumbnail() && !is_singular()) : ?>
                    <div class="post-thumbnail">
                        <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php
                    if (is_singular()) {
                        the_content(
                            sprintf(
                                wp_kses(
                                    /* translators: %s: Name of current post. Only visible to screen readers */
                                    __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'students-theme'),
                                    array(
                                        'span' => array(
                                            'class' => array(),
                                        ),
                                    )
                                ),
                                wp_kses_post(get_the_title())
                            )
                        );

                        wp_link_pages(
                            array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'students-theme'),
                                'after'  => '</div>',
                            )
                        );
                    } else {
                        the_excerpt();
                        ?>
                        <div class="read-more">
                            <a href="<?php the_permalink(); ?>" class="read-more-link">
                                <?php esc_html_e('Read More', 'students-theme'); ?>
                            </a>
                        </div>
                        <?php
                    }
                    ?>
                </div><!-- .entry-content -->

                <footer class="entry-footer">
                    <?php
                    $categories_list = get_the_category_list(esc_html__(', ', 'students-theme'));
                    if ($categories_list) :
                        ?>
                        <span class="cat-links">
                            <?php
                            printf(
                                /* translators: 1: list of categories. */
                                esc_html__('Posted in %1$s', 'students-theme'),
                                $categories_list
                            );
                            ?>
                        </span>
                    <?php endif; ?>

                    <?php
                    $tags_list = get_the_tag_list('', esc_html_x(', ', 'list item separator', 'students-theme'));
                    if ($tags_list) :
                        ?>
                        <span class="tags-links">
                            <?php
                            printf(
                                /* translators: 1: list of tags. */
                                esc_html__('Tagged %1$s', 'students-theme'),
                                $tags_list
                            );
                            ?>
                        </span>
                    <?php endif; ?>
                </footer><!-- .entry-footer -->
            </article><!-- #post-<?php the_ID(); ?> -->
            <?php
        endwhile;

        the_posts_navigation();

    else :
        ?>
        <article class="no-results not-found">
            <header class="page-header">
                <h1 class="page-title"><?php esc_html_e('Nothing Found', 'students-theme'); ?></h1>
            </header><!-- .page-header -->

            <div class="page-content">
                <?php
                if (is_home() && current_user_can('publish_posts')) :
                    printf(
                        '<p>' . wp_kses(
                            /* translators: 1: link to WP admin new post page. */
                            __('Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'students-theme'),
                            array(
                                'a' => array(
                                    'href' => array(),
                                ),
                            )
                        ) . '</p>',
                        esc_url(admin_url('post-new.php'))
                    );

                elseif (is_search()) :
                    ?>
                    <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'students-theme'); ?></p>
                    <?php
                    get_search_form();

                else :
                    ?>
                    <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'students-theme'); ?></p>
                    <?php
                    get_search_form();

                endif;
                ?>
            </div><!-- .page-content -->
        </article><!-- .no-results -->
        <?php
    endif;
    ?>
</main><!-- #main -->

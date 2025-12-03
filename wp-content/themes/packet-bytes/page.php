<?php get_header(); ?>

<div class="container">
    <div style="max-width: 800px; margin: 0 auto; padding: var(--spacing-2xl) 0;">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
                <!-- Page Header -->
                <header class="page-header" style="margin-bottom: var(--spacing-xl); text-align: center;">
                    <!-- Breadcrumb -->
                    <nav class="breadcrumb" style="margin-bottom: var(--spacing-lg); font-size: 0.875rem; color: var(--text-light);">
                        <a href="<?php echo esc_url(home_url('/')); ?>" style="color: var(--primary-blue);">Home</a>
                        <span style="margin: 0 var(--spacing-sm);">›</span>
                        <span><?php the_title(); ?></span>
                    </nav>
                    
                    <h1 class="page-title" style="font-size: 2.5rem; margin-bottom: var(--spacing-md); color: var(--text-primary);">
                        <?php the_title(); ?>
                    </h1>
                    
                    <?php if (get_the_excerpt()) : ?>
                        <div class="page-excerpt" style="font-size: 1.25rem; color: var(--text-secondary); max-width: 600px; margin: 0 auto;">
                            <?php the_excerpt(); ?>
                        </div>
                    <?php endif; ?>
                </header>
                
                <!-- Featured Image -->
                <?php if (has_post_thumbnail()) : ?>
                    <div class="page-featured-image" style="margin: var(--spacing-xl) 0; text-align: center;">
                        <?php the_post_thumbnail('packet-bytes-large', array(
                            'style' => 'max-width: 100%; height: auto; border-radius: var(--border-radius-lg); box-shadow: var(--shadow-lg);'
                        )); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Page Content -->
                <div class="entry-content" style="line-height: 1.8; font-size: 1.125rem;">
                    <?php 
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links" style="margin-top: var(--spacing-xl); text-align: center;">',
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </article>
        <?php endwhile; ?>
        
        <!-- Comments -->
        <?php if (comments_open() || get_comments_number()) : ?>
            <div class="comments-section" style="margin-top: var(--spacing-2xl); padding-top: var(--spacing-2xl); border-top: 1px solid var(--border-light);">
                <?php comments_template(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
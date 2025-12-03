<?php get_header(); ?>

<div class="container">
    <!-- Archive Header -->
    <section class="archive-header" style="padding: var(--spacing-2xl) 0; text-align: center; border-bottom: 1px solid var(--border-light);">
        <div style="max-width: 800px; margin: 0 auto;">
            <?php if (is_category()) : ?>
                <h1 style="font-size: 2.5rem; margin-bottom: var(--spacing-md); color: var(--text-primary);">
                    Category: <?php single_cat_title(); ?>
                </h1>
                <?php if (category_description()) : ?>
                    <div style="font-size: 1.125rem; color: var(--text-secondary);">
                        <?php echo category_description(); ?>
                    </div>
                <?php endif; ?>
            <?php elseif (is_tag()) : ?>
                <h1 style="font-size: 2.5rem; margin-bottom: var(--spacing-md); color: var(--text-primary);">
                    Tag: #<?php single_tag_title(); ?>
                </h1>
                <?php if (tag_description()) : ?>
                    <div style="font-size: 1.125rem; color: var(--text-secondary);">
                        <?php echo tag_description(); ?>
                    </div>
                <?php endif; ?>
            <?php elseif (is_author()) : ?>
                <h1 style="font-size: 2.5rem; margin-bottom: var(--spacing-md); color: var(--text-primary);">
                    Author: <?php echo get_the_author(); ?>
                </h1>
                <div style="font-size: 1.125rem; color: var(--text-secondary);">
                    All articles by <?php echo get_the_author(); ?>
                </div>
            <?php elseif (is_date()) : ?>
                <h1 style="font-size: 2.5rem; margin-bottom: var(--spacing-md); color: var(--text-primary);">
                    Archive: <?php echo get_the_date('F Y'); ?>
                </h1>
            <?php else : ?>
                <h1 style="font-size: 2.5rem; margin-bottom: var(--spacing-md); color: var(--text-primary);">
                    Blog Archive
                </h1>
                <div style="font-size: 1.125rem; color: var(--text-secondary);">
                    All networking articles and practical guides
                </div>
            <?php endif; ?>
            
            <!-- Breadcrumb -->
            <nav class="breadcrumb" style="margin-top: var(--spacing-lg); font-size: 0.875rem; color: var(--text-light);">
                <a href="<?php echo esc_url(home_url('/')); ?>" style="color: var(--primary-blue);">Home</a>
                <span style="margin: 0 var(--spacing-sm);">›</span>
                <?php if (is_category()) : ?>
                    <span>Category</span>
                    <span style="margin: 0 var(--spacing-sm);">›</span>
                    <span><?php single_cat_title(); ?></span>
                <?php elseif (is_tag()) : ?>
                    <span>Tag</span>
                    <span style="margin: 0 var(--spacing-sm);">›</span>
                    <span><?php single_tag_title(); ?></span>
                <?php else : ?>
                    <span>Blog</span>
                <?php endif; ?>
            </nav>
        </div>
    </section>
    
    <!-- Filter/Search Bar -->
    <section style="padding: var(--spacing-lg) 0; background-color: var(--background-gray);">
        <div style="max-width: 800px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--spacing-md);">
            <div style="color: var(--text-secondary);">
                <?php
                global $wp_query;
                $total = $wp_query->found_posts;
                echo "Showing {$total} " . ($total === 1 ? 'article' : 'articles');
                ?>
            </div>
            
            <!-- Search Form -->
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="display: flex; gap: var(--spacing-sm);">
                <input type="search" name="s" placeholder="Search articles..." value="<?php echo get_search_query(); ?>" style="padding: var(--spacing-sm) var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); font-size: 0.875rem; min-width: 200px;">
                <button type="submit" style="padding: var(--spacing-sm) var(--spacing-md); background-color: var(--primary-blue); color: white; border: none; border-radius: var(--border-radius); cursor: pointer; transition: background-color 0.3s ease;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>
            </form>
        </div>
    </section>
    
    <!-- Posts Grid -->
    <section style="padding: var(--spacing-2xl) 0;">
        <div style="max-width: 1000px; margin: 0 auto;">
            <?php if (have_posts()) : ?>
                <div class="posts-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: var(--spacing-xl);">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="post-card" style="background-color: var(--background-white); border-radius: var(--border-radius-lg); overflow: hidden; box-shadow: var(--shadow-md); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                            <!-- Featured Image -->
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-image" style="height: 200px; overflow: hidden;">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('packet-bytes-medium', array('style' => 'width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;')); ?>
                                    </a>
                                </div>
                            <?php else : ?>
                                <div class="post-image-placeholder" style="height: 200px; background: linear-gradient(135deg, var(--light-blue), var(--primary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 1.5rem;">
                                    <?php echo strtoupper(substr(get_the_title(), 0, 2)); ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Post Content -->
                            <div class="post-content" style="padding: var(--spacing-lg);">
                                <!-- Post Meta -->
                                <div class="post-meta" style="display: flex; align-items: center; gap: var(--spacing-md); margin-bottom: var(--spacing-md); font-size: 0.875rem; color: var(--text-light);">
                                    <span style="display: flex; align-items: center; gap: var(--spacing-xs);">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <?php echo get_the_date('M j, Y'); ?>
                                    </span>
                                    <span style="display: flex; align-items: center; gap: var(--spacing-xs);">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12,6 12,12 16,14"></polyline>
                                        </svg>
                                        <?php echo packet_bytes_get_reading_time(); ?> min
                                    </span>
                                </div>
                                
                                <!-- Title -->
                                <h2 style="margin-bottom: var(--spacing-md); line-height: 1.3;">
                                    <a href="<?php the_permalink(); ?>" style="color: var(--text-primary); text-decoration: none; transition: color 0.3s ease;">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                
                                <!-- Excerpt -->
                                <div class="post-excerpt" style="color: var(--text-secondary); margin-bottom: var(--spacing-lg); line-height: 1.6;">
                                    <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                                </div>
                                
                                <!-- Tags -->
                                <div class="post-tags" style="display: flex; flex-wrap: wrap; gap: var(--spacing-sm); margin-bottom: var(--spacing-lg);">
                                    <?php
                                    $tags = get_the_tags();
                                    if ($tags) {
                                        $count = 0;
                                        foreach ($tags as $tag) {
                                            if ($count >= 3) break;
                                            echo '<a href="' . get_tag_link($tag->term_id) . '" class="tag-link" style="background-color: var(--background-gray); color: var(--primary-blue); font-size: 0.75rem; font-weight: 500; padding: var(--spacing-xs) var(--spacing-sm); border-radius: 9999px; text-decoration: none; transition: all 0.3s ease;">#' . $tag->name . '</a>';
                                            $count++;
                                        }
                                    }
                                    ?>
                                </div>
                                
                                <!-- Read More Link -->
                                <a href="<?php the_permalink(); ?>" class="read-more" style="display: inline-flex; align-items: center; gap: var(--spacing-sm); color: var(--primary-blue); text-decoration: none; font-weight: 600; transition: gap 0.3s ease;">
                                    Read Article
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14"></path>
                                        <path d="M12 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <div class="pagination" style="margin-top: var(--spacing-3xl); text-align: center;">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '← Previous',
                        'next_text' => 'Next →',
                        'type' => 'list',
                    ));
                    ?>
                </div>
            <?php else : ?>
                <!-- No Posts Found -->
                <div style="text-align: center; padding: var(--spacing-3xl) 0;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--text-light)" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: var(--spacing-lg);">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <h2 style="color: var(--text-secondary); margin-bottom: var(--spacing-md);">No articles found</h2>
                    <p style="color: var(--text-light); margin-bottom: var(--spacing-lg);">Sorry, we couldn't find any articles matching your criteria.</p>
                    <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-md) var(--spacing-xl); background-color: var(--primary-blue); color: white; text-decoration: none; border-radius: var(--border-radius); font-weight: 600; transition: all 0.3s ease;">
                        View All Articles
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<style>
.post-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.post-card:hover .post-image img {
    transform: scale(1.05);
}

.post-card h2 a:hover {
    color: var(--primary-blue);
}

.tag-link:hover {
    background-color: var(--primary-blue);
    color: var(--background-white);
    transform: translateY(-1px);
}

.read-more:hover {
    gap: var(--spacing-md);
}

.pagination ul {
    display: flex;
    justify-content: center;
    gap: var(--spacing-sm);
    list-style: none;
    margin: 0;
    padding: 0;
}

.pagination li {
    margin: 0;
}

.pagination a,
.pagination span {
    display: block;
    padding: var(--spacing-sm) var(--spacing-md);
    border: 1px solid var(--border-light);
    border-radius: var(--border-radius);
    text-decoration: none;
    color: var(--text-secondary);
    transition: all 0.3s ease;
}

.pagination a:hover {
    background-color: var(--primary-blue);
    color: white;
    border-color: var(--primary-blue);
}

.pagination .current {
    background-color: var(--primary-blue);
    color: white;
    border-color: var(--primary-blue);
}

@media (max-width: 768px) {
    .posts-grid {
        grid-template-columns: 1fr !important;
    }
    
    .archive-header + section > div {
        flex-direction: column;
        align-items: stretch !important;
    }
    
    .archive-header + section form {
        width: 100%;
    }
    
    .archive-header + section input[type="search"] {
        min-width: unset;
        flex: 1;
    }
}
</style>

<?php get_footer(); ?>
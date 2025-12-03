<?php get_header(); ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>Decoding Service Provider Networks</h1>
            <p>In-depth articles, lab insights, and protocol deep dives – from IS-IS and Segment Routing to Path Engineering and beyond</p>
            
            <div class="hero-buttons">
                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14,2 14,8 20,8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10,9 9,9 8,9"></polyline>
                    </svg>
                    Explore Articles
                </a>
                <a href="<?php echo esc_url(home_url('/about/')); ?>" class="btn btn-secondary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2h-4m-4 0V9a2 2 0 0 1 2-2v0a2 2 0 0 1 2 2v2m-4 0h4"></path>
                    </svg>
                    View Labs
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Topics Section -->
<section class="featured-topics">
    <div class="container">
        <h2 class="section-title">Featured Network Engineering Topics</h2>
        
        <div class="topics-grid">
            <!-- Segment Routing & Ti-LFA -->
            <div class="topic-card">
                <h3>Segment Routing & Ti-LFA Explained</h3>
                <p>Foundational concepts of segment routing with hands-on engineering protocol avoidance.</p>
                <div class="topic-tags">
                    <span class="topic-tag">#SegmentRouting</span>
                    <span class="topic-tag">#TI-LFA</span>
                </div>
                <a href="<?php echo esc_url(home_url('/category/segment-routing/')); ?>" class="btn btn-primary" style="margin-top: auto;">
                    Learn More
                </a>
            </div>

            <!-- IS-IS TLVs & Sub-TLVs -->
            <div class="topic-card">
                <h3>IS-IS TLVs & Sub-TLVs Deep Dive</h3>
                <p>An exhaustive look at Type, Length - Values inside IS protocol.</p>
                <div class="topic-tags">
                    <span class="topic-tag">#IS-IS</span>
                    <span class="topic-tag">#Protocol</span>
                </div>
                <a href="<?php echo esc_url(home_url('/category/isis/')); ?>" class="btn btn-primary" style="margin-top: auto;">
                    Learn More
                </a>
            </div>

            <!-- PrizmNet Evolution -->
            <div class="topic-card">
                <h3>PrizmNet Evolution Architecture</h3>
                <p>The transition of a permichet platform to SDN architecture.</p>
                <div class="topic-tags">
                    <span class="topic-tag">Labs</span>
                    <span class="topic-tag">Architecture</span>
                </div>
                <a href="<?php echo esc_url(home_url('/category/architecture/')); ?>" class="btn btn-primary" style="margin-top: auto;">
                    Learn More
                </a>
            </div>

            <!-- Building Digital Twin -->
            <div class="topic-card">
                <h3>Building a Digital Twin for Multi-Domain Networks</h3>
                <p>Creating, aurilianized approach tool networks tot simulations and.</p>
                <div class="topic-tags">
                    <span class="topic-tag">SRv6</span>
                    <span class="topic-tag">Primugearing</span>
                </div>
                <a href="<?php echo esc_url(home_url('/category/digital-twin/')); ?>" class="btn btn-primary" style="margin-top: auto;">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Latest Articles Section -->
<section class="latest-articles">
    <div class="container">
        <h2 class="section-title">Latest Articles</h2>
        
        <div class="articles-grid">
            <?php
            // Query for latest posts
            $latest_posts = new WP_Query(array(
                'posts_per_page' => 6,
                'post_status' => 'publish',
                'meta_query' => array(
                    array(
                        'key' => '_featured_post',
                        'compare' => 'NOT EXISTS',
                    ),
                ),
            ));

            if ($latest_posts->have_posts()) :
                while ($latest_posts->have_posts()) : $latest_posts->the_post();
            ?>
                <article class="article-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="article-image-container">
                            <?php the_post_thumbnail('medium', array('class' => 'article-image')); ?>
                        </div>
                    <?php else : ?>
                        <div class="article-image" style="background: linear-gradient(135deg, var(--light-blue), var(--primary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                            <?php echo strtoupper(substr(get_the_title(), 0, 2)); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="article-content">
                        <div class="article-meta">
                            <span class="article-date">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <?php echo get_the_date('M j, Y'); ?>
                            </span>
                            <span class="read-time">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12,6 12,12 16,14"></polyline>
                                </svg>
                                <?php echo packet_bytes_reading_time(); ?> min read
                            </span>
                        </div>
                        
                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <div class="article-excerpt">
                            <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                        </div>
                        
                        <div class="article-tags">
                            <?php
                            $tags = get_the_tags();
                            if ($tags) {
                                $count = 0;
                                foreach ($tags as $tag) {
                                    if ($count >= 3) break; // Limit to 3 tags
                                    echo '<a href="' . get_tag_link($tag->term_id) . '" class="article-tag">#' . $tag->name . '</a>';
                                    $count++;
                                }
                            }
                            ?>
                        </div>
                    </div>
                </article>
            <?php 
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <!-- Fallback content when no posts exist -->
                <article class="article-card">
                    <div class="article-image" style="background: linear-gradient(135deg, var(--light-blue), var(--primary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                        BGP
                    </div>
                    <div class="article-content">
                        <div class="article-meta">
                            <span class="article-date">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Oct 22, 2025
                            </span>
                            <span class="read-time">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12,6 12,12 16,14"></polyline>
                                </svg>
                                5 min read
                            </span>
                        </div>
                        <h3>
                            <a href="#">BGP-PIC for Service Provider Fast Convergence</a>
                        </h3>
                        <div class="article-excerpt">
                            Explore how BGP Prefix Independent Convergence enables rapid failover in service provider networks with practical implementation examples.
                        </div>
                        <div class="article-tags">
                            <a href="#" class="article-tag">#BGP</a>
                            <a href="#" class="article-tag">Convergence</a>
                        </div>
                    </div>
                </article>
                
                <article class="article-card">
                    <div class="article-image" style="background: linear-gradient(135deg, var(--secondary-blue), var(--primary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                        ISIS
                    </div>
                    <div class="article-content">
                        <div class="article-meta">
                            <span class="article-date">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Oct 18, 2025
                            </span>
                            <span class="read-time">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12,6 12,12 16,14"></polyline>
                                </svg>
                                5 min read
                            </span>
                        </div>
                        <h3>
                            <a href="#">IS-IS Segment Routing Fast Reroute Lab</a>
                        </h3>
                        <div class="article-excerpt">
                            Hands-on laboratory setup demonstrating IS-IS SR-MPLS fast reroute mechanisms with detailed configuration examples.
                        </div>
                        <div class="article-tags">
                            <a href="#" class="article-tag">#SegmentRouting</a>
                            <a href="#" class="article-tag">Labs</a>
                        </div>
                    </div>
                </article>
                
                <article class="article-card">
                    <div class="article-image" style="background: linear-gradient(135deg, var(--dark-blue), var(--secondary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                        LFA
                    </div>
                    <div class="article-content">
                        <div class="article-meta">
                            <span class="article-date">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Oct 3, 2025
                            </span>
                            <span class="read-time">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12,6 12,12 16,14"></polyline>
                                </svg>
                                5 min read
                            </span>
                        </div>
                        <h3>
                            <a href="#">Comparing LFA and Ti-LFA</a>
                        </h3>
                        <div class="article-excerpt">
                            Detailed comparison between Loop-Free Alternates and Topology Independent LFA for network resiliency.
                        </div>
                        <div class="article-tags">
                            <a href="#" class="article-tag">Ti-LFA</a>
                            <a href="#" class="article-tag">Routing</a>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: var(--spacing-2xl);">
            <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="btn btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="M12 5l7 7-7 7"></path>
                </svg>
                View All Articles
            </a>
        </div>
    </div>
</section>

<!-- About the Author Section -->
<section style="padding: var(--spacing-3xl) 0; background-color: var(--background-gray);">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h2 class="section-title">About the Author</h2>
            
            <div style="display: flex; align-items: center; gap: var(--spacing-xl); flex-wrap: wrap; justify-content: center;">
                <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 2rem;">
                    PB
                </div>
                
                <div style="flex: 1; min-width: 300px; text-align: left;">
                    <h3 style="color: var(--primary-blue); margin-bottom: var(--spacing-sm);">Parveendinagar</h3>
                    <p style="color: var(--text-secondary); margin-bottom: var(--spacing-md);">
                        <strong>Service Provider Network Engineer</strong>
                    </p>
                    <p style="color: var(--text-secondary); line-height: 1.6;">
                        Fours Service Provider Network Engineer for Segment Routing, 
                        Past Retaijabs and other future doloc fain and femedial for techniques.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
/**
 * Helper function to calculate reading time
 */
function packet_bytes_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Average reading speed: 200 words per minute
    
    return $reading_time;
}
?>

<?php get_footer(); ?>
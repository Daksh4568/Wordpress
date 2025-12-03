<?php get_header(); ?>

<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
            <!-- Post Header -->
            <header class="post-header" style="padding: var(--spacing-2xl) 0; border-bottom: 1px solid var(--border-light);">
                <div style="max-width: 800px; margin: 0 auto;">
                    <!-- Breadcrumb -->
                    <nav class="breadcrumb" style="margin-bottom: var(--spacing-lg); font-size: 0.875rem; color: var(--text-light);">
                        <a href="<?php echo esc_url(home_url('/')); ?>" style="color: var(--primary-blue);">Home</a>
                        <span style="margin: 0 var(--spacing-sm);">›</span>
                        <a href="<?php echo esc_url(home_url('/blog/')); ?>" style="color: var(--primary-blue);">Blog</a>
                        <span style="margin: 0 var(--spacing-sm);">›</span>
                        <span><?php the_title(); ?></span>
                    </nav>
                    
                    <h1 class="post-title" style="font-size: 2.5rem; line-height: 1.2; margin-bottom: var(--spacing-lg); color: var(--text-primary);">
                        <?php the_title(); ?>
                    </h1>
                    
                    <!-- Post Meta -->
                    <div class="post-meta" style="display: flex; align-items: center; gap: var(--spacing-lg); flex-wrap: wrap; color: var(--text-secondary); margin-bottom: var(--spacing-lg);">
                        <div style="display: flex; align-items: center; gap: var(--spacing-sm);">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>Published <?php echo get_the_date('F j, Y'); ?></span>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: var(--spacing-sm);">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12,6 12,12 16,14"></polyline>
                            </svg>
                            <span><?php echo packet_bytes_get_reading_time(); ?> min read</span>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: var(--spacing-sm);">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>by <?php the_author(); ?></span>
                        </div>
                        
                        <?php if (get_the_modified_date() !== get_the_date()) : ?>
                            <div style="display: flex; align-items: center; gap: var(--spacing-sm);">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="16 18 22 12 16 6"></polyline>
                                    <polyline points="8 6 2 12 8 18"></polyline>
                                </svg>
                                <span>Updated <?php echo get_the_modified_date('F j, Y'); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Tags -->
                    <?php
                    $tags = get_the_tags();
                    if ($tags) : ?>
                        <div class="post-tags" style="display: flex; flex-wrap: wrap; gap: var(--spacing-sm); margin-bottom: var(--spacing-lg);">
                            <?php foreach ($tags as $tag) : ?>
                                <a href="<?php echo get_tag_link($tag->term_id); ?>" 
                                   class="tag-link" 
                                   style="background-color: var(--background-gray); color: var(--primary-blue); font-size: 0.875rem; font-weight: 500; padding: var(--spacing-xs) var(--spacing-md); border-radius: 9999px; text-decoration: none; transition: all 0.3s ease;">
                                    #<?php echo $tag->name; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </header>
            
            <!-- Featured Image -->
            <?php if (has_post_thumbnail()) : ?>
                <div class="post-featured-image" style="margin: var(--spacing-xl) 0;">
                    <div style="max-width: 1000px; margin: 0 auto;">
                        <?php the_post_thumbnail('packet-bytes-large', array(
                            'style' => 'width: 100%; height: 400px; object-fit: cover; border-radius: var(--border-radius-lg); box-shadow: var(--shadow-lg);'
                        )); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Post Content -->
            <div class="post-content" style="max-width: 800px; margin: 0 auto; padding: var(--spacing-xl) 0;">
                
                <!-- Table of Contents (Auto-generated from headings) -->
                <div id="table-of-contents" style="background-color: var(--background-gray); padding: var(--spacing-lg); border-radius: var(--border-radius); margin-bottom: var(--spacing-xl); display: none;">
                    <h3 style="margin-bottom: var(--spacing-md); color: var(--primary-blue); font-size: 1.125rem;">Table of Contents</h3>
                    <ul id="toc-list" style="list-style: none; padding: 0; margin: 0;"></ul>
                </div>
                
                <!-- Article Content -->
                <div class="entry-content" style="line-height: 1.8; font-size: 1.125rem;">
                    <?php 
                    $content = get_the_content();
                    $content = apply_filters('the_content', $content);
                    
                    // Add practical sections highlighting
                    $content = str_replace(
                        array('[practical]', '[/practical]'),
                        array(
                            '<div class="practical-section" style="background-color: #f0f9ff; border-left: 4px solid var(--primary-blue); padding: var(--spacing-lg); margin: var(--spacing-xl) 0; border-radius: var(--border-radius);"><h4 style="color: var(--primary-blue); margin-bottom: var(--spacing-md); display: flex; align-items: center; gap: var(--spacing-sm);"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9,11 12,14 22,4"></polyline><path d="M21,12v7a2,2 0 0,1 -2,2H5a2,2 0 0,1 -2,-2V5a2,2 0 0,1 2,-2h11"></path></svg>Practical Implementation</h4>',
                            '</div>'
                        ),
                        $content
                    );
                    
                    // Add lab sections highlighting
                    $content = str_replace(
                        array('[lab]', '[/lab]'),
                        array(
                            '<div class="lab-section" style="background-color: #fef3c7; border-left: 4px solid var(--accent-orange); padding: var(--spacing-lg); margin: var(--spacing-xl) 0; border-radius: var(--border-radius);"><h4 style="color: var(--accent-orange); margin-bottom: var(--spacing-md); display: flex; align-items: center; gap: var(--spacing-sm);"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M12 1v6m0 6v6m11-7h-6m-6 0H1"></path></svg>Laboratory Exercise</h4>',
                            '</div>'
                        ),
                        $content
                    );
                    
                    echo $content;
                    ?>
                </div>
                
                <!-- Post Navigation -->
                <div class="post-navigation" style="margin: var(--spacing-2xl) 0; padding: var(--spacing-xl) 0; border-top: 1px solid var(--border-light);">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-xl);">
                        <?php 
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                        ?>
                        
                        <div class="nav-previous">
                            <?php if ($prev_post) : ?>
                                <a href="<?php echo get_permalink($prev_post->ID); ?>" style="display: block; text-decoration: none; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); transition: all 0.3s ease;">
                                    <div style="color: var(--text-light); font-size: 0.875rem; margin-bottom: var(--spacing-xs);">
                                        ← Previous Article
                                    </div>
                                    <div style="color: var(--text-primary); font-weight: 600;">
                                        <?php echo get_the_title($prev_post->ID); ?>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <div class="nav-next" style="text-align: right;">
                            <?php if ($next_post) : ?>
                                <a href="<?php echo get_permalink($next_post->ID); ?>" style="display: block; text-decoration: none; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); transition: all 0.3s ease;">
                                    <div style="color: var(--text-light); font-size: 0.875rem; margin-bottom: var(--spacing-xs);">
                                        Next Article →
                                    </div>
                                    <div style="color: var(--text-primary); font-weight: 600;">
                                        <?php echo get_the_title($next_post->ID); ?>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Author Bio -->
                <div class="author-bio" style="background-color: var(--background-gray); padding: var(--spacing-xl); border-radius: var(--border-radius-lg); margin: var(--spacing-2xl) 0;">
                    <div style="display: flex; gap: var(--spacing-lg); align-items: center;">
                        <div class="author-avatar" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.5rem; flex-shrink: 0;">
                            <?php echo strtoupper(substr(get_the_author(), 0, 2)); ?>
                        </div>
                        <div>
                            <h3 style="color: var(--primary-blue); margin-bottom: var(--spacing-sm);"><?php the_author(); ?></h3>
                            <p style="color: var(--text-secondary); margin-bottom: var(--spacing-sm);">
                                Service Provider Network Engineer specializing in Segment Routing, MPLS, and advanced routing protocols.
                            </p>
                            <div style="display: flex; gap: var(--spacing-md);">
                                <a href="#" style="color: var(--primary-blue); text-decoration: none; font-size: 0.875rem;">View Profile</a>
                                <a href="#" style="color: var(--primary-blue); text-decoration: none; font-size: 0.875rem;">All Articles</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Share Buttons -->
                <div class="share-buttons" style="margin: var(--spacing-2xl) 0; text-align: center;">
                    <h4 style="margin-bottom: var(--spacing-md); color: var(--text-primary);">Share This Article</h4>
                    <div style="display: flex; justify-content: center; gap: var(--spacing-md); flex-wrap: wrap;">
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                           target="_blank" 
                           class="share-btn"
                           style="display: inline-flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-sm) var(--spacing-md); background-color: #1da1f2; color: white; text-decoration: none; border-radius: var(--border-radius); font-size: 0.875rem; transition: background-color 0.3s ease;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                            Twitter
                        </a>
                        
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" 
                           target="_blank" 
                           class="share-btn"
                           style="display: inline-flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-sm) var(--spacing-md); background-color: #0077b5; color: white; text-decoration: none; border-radius: var(--border-radius); font-size: 0.875rem; transition: background-color 0.3s ease;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                            LinkedIn
                        </a>
                        
                        <button onclick="navigator.clipboard.writeText(window.location.href)" 
                                class="share-btn"
                                style="display: inline-flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-sm) var(--spacing-md); background-color: var(--text-secondary); color: white; border: none; cursor: pointer; border-radius: var(--border-radius); font-size: 0.875rem; transition: background-color 0.3s ease;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                            </svg>
                            Copy Link
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Related Articles -->
            <div class="related-articles" style="background-color: var(--background-gray); padding: var(--spacing-2xl) 0;">
                <div style="max-width: 1000px; margin: 0 auto;">
                    <h3 style="text-align: center; margin-bottom: var(--spacing-xl); color: var(--text-primary);">Related Articles</h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-xl);">
                        <?php
                        // Get related posts based on tags
                        $tags = wp_get_post_tags(get_the_ID());
                        if ($tags) {
                            $tag_ids = array();
                            foreach($tags as $tag) {
                                $tag_ids[] = $tag->term_id;
                            }
                            
                            $related_query = new WP_Query(array(
                                'tag__in' => $tag_ids,
                                'post__not_in' => array(get_the_ID()),
                                'posts_per_page' => 3,
                                'ignore_sticky_posts' => 1
                            ));
                            
                            if ($related_query->have_posts()) {
                                while ($related_query->have_posts()) {
                                    $related_query->the_post();
                                    ?>
                                    <article class="related-article" style="background-color: var(--background-white); border-radius: var(--border-radius-lg); overflow: hidden; box-shadow: var(--shadow-md); transition: transform 0.3s ease;">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <div style="height: 150px; overflow: hidden;">
                                                <?php the_post_thumbnail('packet-bytes-medium', array('style' => 'width: 100%; height: 100%; object-fit: cover;')); ?>
                                            </div>
                                        <?php endif; ?>
                                        <div style="padding: var(--spacing-lg);">
                                            <h4 style="margin-bottom: var(--spacing-sm);">
                                                <a href="<?php the_permalink(); ?>" style="color: var(--text-primary); text-decoration: none; line-height: 1.3;">
                                                    <?php the_title(); ?>
                                                </a>
                                            </h4>
                                            <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: var(--spacing-md);">
                                                <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                                            </p>
                                            <div style="font-size: 0.75rem; color: var(--text-light);">
                                                <?php echo get_the_date('M j, Y'); ?> • <?php echo packet_bytes_get_reading_time(); ?> min read
                                            </div>
                                        </div>
                                    </article>
                                    <?php
                                }
                                wp_reset_postdata();
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </article>
        
        <!-- Comments Section -->
        <?php if (comments_open() || get_comments_number()) : ?>
            <div class="comments-section" style="max-width: 800px; margin: var(--spacing-2xl) auto; padding: 0 var(--spacing-md);">
                <?php comments_template(); ?>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Generate Table of Contents
    const tocContainer = document.getElementById('table-of-contents');
    const tocList = document.getElementById('toc-list');
    const headings = document.querySelectorAll('.entry-content h2, .entry-content h3, .entry-content h4');
    
    if (headings.length > 2) {
        headings.forEach(function(heading, index) {
            // Add ID to heading
            const id = 'heading-' + index;
            heading.id = id;
            
            // Create TOC entry
            const li = document.createElement('li');
            li.style.marginBottom = 'var(--spacing-xs)';
            li.style.paddingLeft = (parseInt(heading.tagName.slice(1)) - 2) * 20 + 'px';
            
            const a = document.createElement('a');
            a.href = '#' + id;
            a.textContent = heading.textContent;
            a.style.color = 'var(--text-secondary)';
            a.style.textDecoration = 'none';
            a.style.fontSize = '0.875rem';
            a.style.transition = 'color 0.3s ease';
            
            a.addEventListener('mouseover', function() {
                this.style.color = 'var(--primary-blue)';
            });
            a.addEventListener('mouseout', function() {
                this.style.color = 'var(--text-secondary)';
            });
            
            li.appendChild(a);
            tocList.appendChild(li);
        });
        
        tocContainer.style.display = 'block';
    }
    
    // Smooth scroll for TOC links
    document.querySelectorAll('#toc-list a').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').slice(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Style hover effects
    const shareButtons = document.querySelectorAll('.share-btn');
    shareButtons.forEach(function(btn) {
        btn.addEventListener('mouseover', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = 'var(--shadow-md)';
        });
        btn.addEventListener('mouseout', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
    
    // Related articles hover effect
    const relatedArticles = document.querySelectorAll('.related-article');
    relatedArticles.forEach(function(article) {
        article.addEventListener('mouseover', function() {
            this.style.transform = 'translateY(-4px)';
        });
        article.addEventListener('mouseout', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Post navigation hover effect
    const navLinks = document.querySelectorAll('.post-navigation a');
    navLinks.forEach(function(link) {
        link.addEventListener('mouseover', function() {
            this.style.borderColor = 'var(--primary-blue)';
            this.style.boxShadow = 'var(--shadow-sm)';
        });
        link.addEventListener('mouseout', function() {
            this.style.borderColor = 'var(--border-light)';
            this.style.boxShadow = 'none';
        });
    });
});
</script>

<style>
.tag-link:hover {
    background-color: var(--primary-blue) !important;
    color: var(--background-white) !important;
    transform: translateY(-1px);
}

.practical-section h4:before {
    content: '💡';
    margin-right: var(--spacing-sm);
}

.lab-section h4:before {
    content: '🔬';
    margin-right: var(--spacing-sm);
}

/* Code blocks styling */
.entry-content pre {
    position: relative;
}

.entry-content pre:before {
    content: 'Code';
    position: absolute;
    top: 10px;
    right: 15px;
    background-color: var(--primary-blue);
    color: white;
    padding: 2px 8px;
    font-size: 0.75rem;
    border-radius: 4px;
}

/* Image styling */
.entry-content img {
    max-width: 100%;
    height: auto;
    border-radius: var(--border-radius);
    margin: var(--spacing-lg) 0;
    box-shadow: var(--shadow-md);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .post-header {
        padding: var(--spacing-lg) 0 !important;
    }
    
    .post-title {
        font-size: 2rem !important;
    }
    
    .post-meta {
        flex-direction: column;
        align-items: flex-start !important;
        gap: var(--spacing-sm) !important;
    }
    
    .post-navigation > div {
        grid-template-columns: 1fr !important;
        gap: var(--spacing-md) !important;
    }
    
    .nav-next {
        text-align: left !important;
    }
    
    .author-bio > div {
        flex-direction: column;
        text-align: center;
    }
    
    .share-buttons > div {
        justify-content: center;
    }
}
</style>

<?php get_footer(); ?>
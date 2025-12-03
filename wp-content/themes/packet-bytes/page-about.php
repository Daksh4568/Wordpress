<?php
/*
Template Name: About Page
*/
get_header(); ?>

<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <!-- Hero Section -->
        <section class="about-hero" style="padding: var(--spacing-3xl) 0; text-align: center; background: linear-gradient(135deg, var(--background-gray) 0%, var(--background-white) 100%);">
            <div style="max-width: 800px; margin: 0 auto;">
                <h1 style="font-size: 3rem; margin-bottom: var(--spacing-lg); color: var(--text-primary);">
                    About Packet Bytes
                </h1>
                <p style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: var(--spacing-xl);">
                    Deep-diving into service provider networks, routing protocols, and practical networking implementations
                </p>
            </div>
        </section>
        
        <!-- Main Content -->
        <section style="max-width: 800px; margin: 0 auto; padding: var(--spacing-2xl) 0;">
            <div class="entry-content" style="line-height: 1.8; font-size: 1.125rem;">
                <?php the_content(); ?>
                
                <!-- Mission Section -->
                <div style="background-color: var(--background-gray); padding: var(--spacing-xl); border-radius: var(--border-radius-lg); margin: var(--spacing-2xl) 0;">
                    <h2 style="color: var(--primary-blue); margin-bottom: var(--spacing-md);">Our Mission</h2>
                    <p style="color: var(--text-secondary); margin-bottom: var(--spacing-md);">
                        To provide comprehensive, practical guides and deep technical insights into modern service provider networking. 
                        We focus on real-world implementations, laboratory exercises, and cutting-edge protocols that drive today's networks.
                    </p>
                    <p style="color: var(--text-secondary);">
                        From BGP convergence optimizations to Segment Routing implementations, we bridge the gap between theory and practice.
                    </p>
                </div>
                
                <!-- Topics Covered -->
                <div style="margin: var(--spacing-2xl) 0;">
                    <h2 style="color: var(--primary-blue); margin-bottom: var(--spacing-lg);">What We Cover</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--spacing-lg);">
                        <div style="padding: var(--spacing-lg); border: 1px solid var(--border-light); border-radius: var(--border-radius);">
                            <h3 style="color: var(--text-primary); margin-bottom: var(--spacing-sm);">Routing Protocols</h3>
                            <p style="color: var(--text-secondary); font-size: 0.9rem;">BGP, OSPF, IS-IS, and their advanced features for service provider environments</p>
                        </div>
                        <div style="padding: var(--spacing-lg); border: 1px solid var(--border-light); border-radius: var(--border-radius);">
                            <h3 style="color: var(--text-primary); margin-bottom: var(--spacing-sm);">Segment Routing</h3>
                            <p style="color: var(--text-secondary); font-size: 0.9rem;">SR-MPLS, SRv6, and Traffic Engineering implementations</p>
                        </div>
                        <div style="padding: var(--spacing-lg); border: 1px solid var(--border-light); border-radius: var(--border-radius);">
                            <h3 style="color: var(--text-primary); margin-bottom: var(--spacing-sm);">Network Architecture</h3>
                            <p style="color: var(--text-secondary); font-size: 0.9rem;">Modern SP network designs, digital twins, and automation</p>
                        </div>
                        <div style="padding: var(--spacing-lg); border: 1px solid var(--border-light); border-radius: var(--border-radius);">
                            <h3 style="color: var(--text-primary); margin-bottom: var(--spacing-sm);">Practical Labs</h3>
                            <p style="color: var(--text-secondary); font-size: 0.9rem;">Hands-on exercises with real equipment and configurations</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Author Section -->
        <section style="background-color: var(--background-gray); padding: var(--spacing-3xl) 0;">
            <div style="max-width: 1000px; margin: 0 auto; text-align: center;">
                <h2 style="color: var(--primary-blue); margin-bottom: var(--spacing-xl);">Meet the Author</h2>
                
                <div style="display: flex; align-items: center; gap: var(--spacing-xl); justify-content: center; flex-wrap: wrap;">
                    <div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 3rem;">
                        PB
                    </div>
                    
                    <div style="max-width: 500px; text-align: left;">
                        <h3 style="color: var(--primary-blue); margin-bottom: var(--spacing-sm); font-size: 1.5rem;">Parveendinagar</h3>
                        <p style="color: var(--text-secondary); margin-bottom: var(--spacing-md); font-weight: 600;">
                            Senior Service Provider Network Engineer
                        </p>
                        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom: var(--spacing-md);">
                            Specialized in service provider networks with extensive experience in Segment Routing, MPLS, 
                            and routing protocol optimization. Focused on bridging the gap between complex networking 
                            theory and practical implementation.
                        </p>
                        <p style="color: var(--text-secondary); line-height: 1.6;">
                            Passionate about sharing knowledge through detailed technical articles, laboratory exercises, 
                            and real-world networking scenarios.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Contact CTA -->
        <section style="padding: var(--spacing-3xl) 0; text-align: center;">
            <div style="max-width: 600px; margin: 0 auto;">
                <h2 style="color: var(--primary-blue); margin-bottom: var(--spacing-md);">Get In Touch</h2>
                <p style="color: var(--text-secondary); margin-bottom: var(--spacing-xl);">
                    Have questions about networking concepts? Want to suggest topics for future articles? 
                    Looking for collaboration opportunities?
                </p>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-md) var(--spacing-xl); background-color: var(--primary-blue); color: white; text-decoration: none; border-radius: var(--border-radius); font-weight: 600; transition: all 0.3s ease;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    Contact Us
                </a>
            </div>
        </section>
    <?php endwhile; ?>
</div>

<style>
.btn:hover {
    background-color: var(--hover-blue) !important;
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}
</style>

<?php get_footer(); ?>
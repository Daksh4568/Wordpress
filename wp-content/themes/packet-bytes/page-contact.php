<?php
/*
Template Name: Contact Page
*/
get_header(); ?>

<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <!-- Page Header -->
        <section class="contact-header" style="padding: var(--spacing-2xl) 0; text-align: center; border-bottom: 1px solid var(--border-light);">
            <div style="max-width: 600px; margin: 0 auto;">
                <h1 style="font-size: 2.5rem; margin-bottom: var(--spacing-md); color: var(--text-primary);">
                    <?php the_title(); ?>
                </h1>
                <p style="font-size: 1.25rem; color: var(--text-secondary);">
                    Get in touch for networking discussions, collaboration opportunities, or technical questions
                </p>
            </div>
        </section>
        
        <!-- Contact Content -->
        <section style="padding: var(--spacing-2xl) 0;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-3xl); max-width: 1000px; margin: 0 auto;">
                <!-- Contact Form -->
                <div>
                    <h2 style="color: var(--primary-blue); margin-bottom: var(--spacing-lg);">Send us a Message</h2>
                    
                    <form class="contact-form" method="post" action="#" style="display: flex; flex-direction: column; gap: var(--spacing-lg);">
                        <?php wp_nonce_field('contact_form', 'contact_nonce'); ?>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-md);">
                            <div>
                                <label for="first_name" style="display: block; margin-bottom: var(--spacing-sm); color: var(--text-primary); font-weight: 600;">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required style="width: 100%; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); font-size: 1rem; transition: border-color 0.3s ease;">
                            </div>
                            <div>
                                <label for="last_name" style="display: block; margin-bottom: var(--spacing-sm); color: var(--text-primary); font-weight: 600;">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required style="width: 100%; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); font-size: 1rem; transition: border-color 0.3s ease;">
                            </div>
                        </div>
                        
                        <div>
                            <label for="email" style="display: block; margin-bottom: var(--spacing-sm); color: var(--text-primary); font-weight: 600;">Email Address *</label>
                            <input type="email" id="email" name="email" required style="width: 100%; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); font-size: 1rem; transition: border-color 0.3s ease;">
                        </div>
                        
                        <div>
                            <label for="company" style="display: block; margin-bottom: var(--spacing-sm); color: var(--text-primary); font-weight: 600;">Company/Organization</label>
                            <input type="text" id="company" name="company" style="width: 100%; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); font-size: 1rem; transition: border-color 0.3s ease;">
                        </div>
                        
                        <div>
                            <label for="subject" style="display: block; margin-bottom: var(--spacing-sm); color: var(--text-primary); font-weight: 600;">Subject *</label>
                            <select id="subject" name="subject" required style="width: 100%; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); font-size: 1rem; background-color: white;">
                                <option value="">Select a topic...</option>
                                <option value="general">General Inquiry</option>
                                <option value="technical">Technical Question</option>
                                <option value="collaboration">Collaboration</option>
                                <option value="content">Content Suggestion</option>
                                <option value="feedback">Feedback</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" style="display: block; margin-bottom: var(--spacing-sm); color: var(--text-primary); font-weight: 600;">Message *</label>
                            <textarea id="message" name="message" rows="6" required placeholder="Tell us about your inquiry, technical question, or collaboration idea..." style="width: 100%; padding: var(--spacing-md); border: 1px solid var(--border-light); border-radius: var(--border-radius); font-size: 1rem; font-family: inherit; resize: vertical; transition: border-color 0.3s ease;"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="align-self: flex-start; display: inline-flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-md) var(--spacing-xl); background-color: var(--primary-blue); color: white; border: none; border-radius: var(--border-radius); font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22,2 15,22 11,13 2,9 22,2"></polygon>
                            </svg>
                            Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div>
                    <h2 style="color: var(--primary-blue); margin-bottom: var(--spacing-lg);">Get in Touch</h2>
                    
                    <!-- Contact Info Cards -->
                    <div style="display: flex; flex-direction: column; gap: var(--spacing-lg);">
                        <div style="background-color: var(--background-gray); padding: var(--spacing-lg); border-radius: var(--border-radius); border-left: 4px solid var(--primary-blue);">
                            <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                                <h3 style="color: var(--text-primary); margin: 0;">Email</h3>
                            </div>
                            <p style="color: var(--text-secondary); margin: 0;">contact@packetbytes.net</p>
                            <p style="color: var(--text-light); font-size: 0.875rem; margin: var(--spacing-xs) 0 0 0;">We typically respond within 24 hours</p>
                        </div>
                        
                        <div style="background-color: var(--background-gray); padding: var(--spacing-lg); border-radius: var(--border-radius); border-left: 4px solid var(--accent-green);">
                            <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent-green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 11H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2h-4m-4 0V9a2 2 0 0 1 2-2v0a2 2 0 0 1 2 2v2m-4 0h4"></path>
                                </svg>
                                <h3 style="color: var(--text-primary); margin: 0;">Technical Discussions</h3>
                            </div>
                            <p style="color: var(--text-secondary); margin: 0;">Share your networking challenges, protocol questions, or lab scenarios</p>
                        </div>
                        
                        <div style="background-color: var(--background-gray); padding: var(--spacing-lg); border-radius: var(--border-radius); border-left: 4px solid var(--accent-orange);">
                            <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87m-4-12a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                <h3 style="color: var(--text-primary); margin: 0;">Collaboration</h3>
                            </div>
                            <p style="color: var(--text-secondary); margin: 0;">Interested in guest posting, joint research, or content partnerships</p>
                        </div>
                    </div>
                    
                    <!-- Social Links -->
                    <div style="margin-top: var(--spacing-xl);">
                        <h3 style="color: var(--primary-blue); margin-bottom: var(--spacing-md);">Connect With Us</h3>
                        <div style="display: flex; gap: var(--spacing-md);">
                            <a href="#" class="social-link" style="display: flex; align-items: center; justify-content: center; width: 50px; height: 50px; background-color: var(--primary-blue); color: white; border-radius: 50%; text-decoration: none; transition: all 0.3s ease;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                            <a href="#" class="social-link" style="display: flex; align-items: center; justify-content: center; width: 50px; height: 50px; background-color: #1da1f2; color: white; border-radius: 50%; text-decoration: none; transition: all 0.3s ease;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </a>
                            <a href="#" class="social-link" style="display: flex; align-items: center; justify-content: center; width: 50px; height: 50px; background-color: #333; color: white; border-radius: 50%; text-decoration: none; transition: all 0.3s ease;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Response Time Info -->
                    <div style="margin-top: var(--spacing-xl); padding: var(--spacing-lg); background-color: #f0f9ff; border-radius: var(--border-radius); border: 1px solid var(--primary-blue);">
                        <h4 style="color: var(--primary-blue); margin-bottom: var(--spacing-sm);">Response Times</h4>
                        <ul style="color: var(--text-secondary); margin: 0; padding-left: var(--spacing-lg);">
                            <li>General inquiries: 24-48 hours</li>
                            <li>Technical questions: 48-72 hours</li>
                            <li>Collaboration requests: 3-5 business days</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Page Content from WordPress Editor -->
        <?php if (get_the_content()) : ?>
            <section style="max-width: 800px; margin: 0 auto; padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
                <div class="entry-content" style="line-height: 1.8; font-size: 1.125rem;">
                    <?php the_content(); ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>
</div>

<style>
.contact-form input:focus,
.contact-form select:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.btn:hover {
    background-color: var(--hover-blue) !important;
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.social-link:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

@media (max-width: 768px) {
    .contact-header + section > div {
        grid-template-columns: 1fr !important;
        gap: var(--spacing-xl) !important;
    }
    
    .contact-form > div:first-child {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.contact-form');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic form validation
            const required = form.querySelectorAll('[required]');
            let isValid = true;
            
            required.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ef4444';
                } else {
                    field.style.borderColor = 'var(--border-light)';
                }
            });
            
            if (isValid) {
                // Show success message
                const button = form.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;
                button.innerHTML = '✓ Message Sent!';
                button.style.backgroundColor = 'var(--accent-green)';
                
                // Reset after 3 seconds
                setTimeout(function() {
                    button.innerHTML = originalText;
                    button.style.backgroundColor = 'var(--primary-blue)';
                    form.reset();
                }, 3000);
            } else {
                alert('Please fill in all required fields.');
            }
        });
    }
});
</script>

<?php get_footer(); ?>
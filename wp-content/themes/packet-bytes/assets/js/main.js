/**
 * Main JavaScript file for Packet Bytes theme
 * @package PacketBytes
 * @version 1.0
 */

(function($) {
    'use strict';
    
    // DOM Ready
    $(document).ready(function() {
        initializeTheme();
        setupMobileMenu();
        setupSearch();
        setupScrollEffects();
        setupAnimations();
        setupNewsletterForm();
    });
    
    /**
     * Initialize theme functionality
     */
    function initializeTheme() {
        // Add loading class
        $('body').addClass('theme-loading');
        
        // Remove loading class after everything is loaded
        $(window).on('load', function() {
            $('body').removeClass('theme-loading').addClass('theme-loaded');
        });
        
        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });
        
        // External links open in new tab
        $('a[href^="http"]').not('[href*="' + window.location.hostname + '"]').attr('target', '_blank').attr('rel', 'noopener');
    }
    
    /**
     * Setup mobile menu functionality
     */
    function setupMobileMenu() {
        const mobileToggle = $('.mobile-menu-toggle');
        const mainNav = $('.main-navigation');
        const body = $('body');
        
        mobileToggle.on('click', function() {
            const isExpanded = $(this).attr('aria-expanded') === 'true';
            
            $(this).attr('aria-expanded', !isExpanded);
            mainNav.toggleClass('active');
            body.toggleClass('mobile-menu-open');
            
            // Animate hamburger icon
            $(this).find('.hamburger').toggleClass('active');
        });
        
        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.main-navigation, .mobile-menu-toggle').length) {
                mainNav.removeClass('active');
                mobileToggle.attr('aria-expanded', 'false');
                body.removeClass('mobile-menu-open');
                mobileToggle.find('.hamburger').removeClass('active');
            }
        });
        
        // Close mobile menu on window resize
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                mainNav.removeClass('active');
                mobileToggle.attr('aria-expanded', 'false');
                body.removeClass('mobile-menu-open');
                mobileToggle.find('.hamburger').removeClass('active');
            }
        });
    }
    
    /**
     * Setup search functionality
     */
    function setupSearch() {
        const searchToggle = $('.search-toggle');
        const searchContainer = $('.search-form-container');
        const searchField = searchContainer.find('.search-field');
        
        // Toggle search form
        searchToggle.on('click', function() {
            const isVisible = searchContainer.is(':visible');
            
            if (isVisible) {
                searchContainer.fadeOut(200);
            } else {
                searchContainer.fadeIn(200, function() {
                    searchField.focus();
                });
            }
        });
        
        // Close search on escape key
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && searchContainer.is(':visible')) {
                searchContainer.fadeOut(200);
            }
        });
        
        // Close search when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-form-container, .search-toggle').length) {
                searchContainer.fadeOut(200);
            }
        });
        
        // Search suggestions (if needed)
        searchField.on('input', debounce(function() {
            const query = $(this).val();
            if (query.length > 2) {
                // Implement search suggestions here
                // fetchSearchSuggestions(query);
            }
        }, 300));
    }
    
    /**
     * Setup scroll effects
     */
    function setupScrollEffects() {
        const backToTop = $('#back-to-top');
        const header = $('.site-header');
        let lastScrollTop = 0;
        
        $(window).on('scroll', function() {
            const scrollTop = $(this).scrollTop();
            
            // Back to top button
            if (scrollTop > 300) {
                backToTop.fadeIn();
            } else {
                backToTop.fadeOut();
            }
            
            // Header scroll behavior
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scrolling down
                header.addClass('header-hidden');
            } else {
                // Scrolling up
                header.removeClass('header-hidden');
            }
            
            lastScrollTop = scrollTop;
        });
        
        // Back to top click
        backToTop.on('click', function() {
            $('html, body').animate({scrollTop: 0}, 500);
        });
    }
    
    /**
     * Setup animations
     */
    function setupAnimations() {
        // Animate elements on scroll
        const animateOnScroll = function() {
            $('.topic-card, .article-card, .post-card').each(function() {
                const element = $(this);
                const elementTop = element.offset().top;
                const elementBottom = elementTop + element.outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();
                
                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    element.addClass('animate-in');
                }
            });
        };
        
        // Run on scroll
        $(window).on('scroll', debounce(animateOnScroll, 100));
        
        // Run on load
        animateOnScroll();
        
        // Hover effects for cards
        $('.topic-card, .article-card, .post-card').hover(
            function() {
                $(this).addClass('card-hover');
            },
            function() {
                $(this).removeClass('card-hover');
            }
        );
    }
    
    /**
     * Setup newsletter form
     */
    function setupNewsletterForm() {
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const email = form.find('input[type="email"]').val();
            const button = form.find('button[type="submit"]');
            const originalText = button.text();
            
            // Validate email
            if (!isValidEmail(email)) {
                showNotification('Please enter a valid email address.', 'error');
                return;
            }
            
            // Show loading state
            button.prop('disabled', true).text('Subscribing...');
            
            // AJAX request
            $.ajax({
                url: packet_bytes_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'newsletter_subscription',
                    email: email,
                    nonce: packet_bytes_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        showNotification('Thank you for subscribing!', 'success');
                        form[0].reset();
                    } else {
                        showNotification(response.data || 'Subscription failed. Please try again.', 'error');
                    }
                },
                error: function() {
                    showNotification('Network error. Please try again.', 'error');
                },
                complete: function() {
                    button.prop('disabled', false).text(originalText);
                }
            });
        });
    }
    
    /**
     * Utility functions
     */
    
    // Debounce function
    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }
    
    // Email validation
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    // Show notification
    function showNotification(message, type = 'info') {
        const notification = $('<div class="notification notification-' + type + '">' + message + '</div>');
        
        $('body').append(notification);
        
        // Animate in
        notification.fadeIn(300);
        
        // Auto remove after 5 seconds
        setTimeout(function() {
            notification.fadeOut(300, function() {
                notification.remove();
            });
        }, 5000);
        
        // Remove on click
        notification.on('click', function() {
            $(this).fadeOut(300, function() {
                $(this).remove();
            });
        });
    }
    
    /**
     * Copy to clipboard functionality
     */
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        } else {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'absolute';
            textArea.style.left = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            return new Promise((res, rej) => {
                document.execCommand('copy') ? res() : rej();
                textArea.remove();
            });
        }
    }
    
    // Make copy function globally available
    window.packetBytesCopyToClipboard = function(text, button) {
        copyToClipboard(text).then(function() {
            const originalText = button.innerHTML;
            button.innerHTML = '✓ Copied!';
            setTimeout(function() {
                button.innerHTML = originalText;
            }, 2000);
        }).catch(function() {
            showNotification('Failed to copy to clipboard', 'error');
        });
    };
    
    /**
     * Print functionality
     */
    window.packetBytesPrint = function() {
        window.print();
    };
    
    /**
     * Share functionality
     */
    window.packetBytesShare = function(title, text, url) {
        if (navigator.share) {
            navigator.share({
                title: title,
                text: text,
                url: url
            }).catch(function(error) {
                console.log('Error sharing:', error);
            });
        } else {
            // Fallback - copy URL to clipboard
            copyToClipboard(url).then(function() {
                showNotification('URL copied to clipboard!', 'success');
            });
        }
    };
    
})(jQuery);

/**
 * Add some CSS for animations and effects
 */
if (!document.getElementById('packet-bytes-dynamic-css')) {
    const style = document.createElement('style');
    style.id = 'packet-bytes-dynamic-css';
    style.textContent = `
        /* Loading animations */
        .theme-loading * {
            animation-play-state: paused !important;
        }
        
        /* Scroll animations */
        .topic-card, .article-card, .post-card {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .animate-in {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        
        /* Header scroll behavior */
        .site-header {
            transition: transform 0.3s ease;
        }
        
        .header-hidden {
            transform: translateY(-100%);
        }
        
        /* Mobile menu hamburger */
        .hamburger {
            display: flex;
            flex-direction: column;
            width: 24px;
            height: 18px;
            justify-content: space-between;
        }
        
        .hamburger span {
            display: block;
            height: 2px;
            width: 100%;
            background-color: currentColor;
            transition: all 0.3s ease;
            transform-origin: center;
        }
        
        .hamburger.active span:first-child {
            transform: rotate(45deg) translate(6px, 6px);
        }
        
        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }
        
        .hamburger.active span:last-child {
            transform: rotate(-45deg) translate(6px, -6px);
        }
        
        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            z-index: 9999;
            max-width: 400px;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: none;
        }
        
        .notification-success {
            background-color: #10b981;
        }
        
        .notification-error {
            background-color: #ef4444;
        }
        
        .notification-info {
            background-color: #2563eb;
        }
        
        /* Card hover effects */
        .card-hover {
            transform: translateY(-4px) !important;
            box-shadow: var(--shadow-lg) !important;
        }
        
        /* Mobile menu body class */
        .mobile-menu-open {
            overflow: hidden;
        }
        
        @media (max-width: 768px) {
            .notification {
                left: 20px;
                right: 20px;
                max-width: unset;
            }
        }
    `;
    document.head.appendChild(style);
}
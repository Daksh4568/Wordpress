/**
 * Single Post JavaScript functionality
 * Handles post-specific features like TOC, sharing, reading progress
 * @package PacketBytes
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        initializePostFeatures();
        setupTableOfContents();
        setupReadingProgress();
        setupCodeBlocks();
        setupImageLightbox();
        setupSocialShare();
    });
    
    /**
     * Initialize post-specific features
     */
    function initializePostFeatures() {
        // Enhance code blocks
        enhanceCodeBlocks();
        
        // Add copy buttons to code blocks
        addCopyButtonsToCode();
        
        // Setup post navigation keyboard shortcuts
        setupKeyboardNavigation();
        
        // Setup print functionality
        setupPrintStyles();
    }
    
    /**
     * Setup table of contents functionality
     */
    function setupTableOfContents() {
        const tocContainer = $('#table-of-contents');
        const tocList = $('#toc-list');
        const content = $('.entry-content');
        const headings = content.find('h2, h3, h4, h5, h6');
        
        if (headings.length < 2) {
            return; // Don't show TOC for posts with few headings
        }
        
        // Generate TOC
        let tocHTML = '';
        headings.each(function(index) {
            const heading = $(this);
            const id = 'heading-' + index;
            const text = heading.text();
            const level = parseInt(heading.prop('tagName').charAt(1));
            const indent = (level - 2) * 20;
            
            // Add ID to heading
            heading.attr('id', id);
            
            // Add to TOC
            tocHTML += `<li style="margin-bottom: 8px; padding-left: ${indent}px;">
                <a href="#${id}" class="toc-link" style="color: var(--text-secondary); text-decoration: none; font-size: 0.875rem; transition: color 0.3s ease; display: block; padding: 4px 0;">
                    ${text}
                </a>
            </li>`;
        });
        
        tocList.html(tocHTML);
        tocContainer.show();
        
        // Smooth scroll for TOC links
        $('.toc-link').on('click', function(e) {
            e.preventDefault();
            const targetId = $(this).attr('href');
            const target = $(targetId);
            
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });
        
        // Highlight current section in TOC
        $(window).on('scroll', debounce(updateTOCHighlight, 100));
    }
    
    /**
     * Update TOC highlight based on scroll position
     */
    function updateTOCHighlight() {
        const scrollTop = $(window).scrollTop();
        const headings = $('.entry-content h2, .entry-content h3, .entry-content h4, .entry-content h5, .entry-content h6');
        let current = '';
        
        headings.each(function() {
            const heading = $(this);
            const top = heading.offset().top - 120;
            
            if (scrollTop >= top) {
                current = heading.attr('id');
            }
        });
        
        // Update TOC links
        $('.toc-link').removeClass('current').css('color', 'var(--text-secondary)');
        if (current) {
            $(`.toc-link[href="#${current}"]`).addClass('current').css('color', 'var(--primary-blue)');
        }
    }
    
    /**
     * Setup reading progress indicator
     */
    function setupReadingProgress() {
        // Create progress bar
        const progressBar = $('<div class="reading-progress"></div>');
        progressBar.css({
            'position': 'fixed',
            'top': '0',
            'left': '0',
            'width': '0%',
            'height': '3px',
            'background': 'linear-gradient(90deg, var(--primary-blue), var(--secondary-blue))',
            'z-index': '9999',
            'transition': 'width 0.3s ease'
        });
        
        $('body').append(progressBar);
        
        // Update progress on scroll
        $(window).on('scroll', function() {
            const article = $('.single-post');
            if (article.length) {
                const articleTop = article.offset().top;
                const articleHeight = article.outerHeight();
                const windowHeight = $(window).height();
                const scrollTop = $(window).scrollTop();
                
                const progress = Math.min(100, Math.max(0, 
                    ((scrollTop - articleTop + windowHeight) / articleHeight) * 100
                ));
                
                progressBar.css('width', progress + '%');
            }
        });
    }
    
    /**
     * Setup code blocks enhancement
     */
    function setupCodeBlocks() {
        // Add language labels
        $('pre code').each(function() {
            const codeBlock = $(this);
            const pre = codeBlock.parent();
            const className = codeBlock.attr('class');
            
            if (className) {
                const langMatch = className.match(/language-([\w-]+)/);
                if (langMatch) {
                    const language = langMatch[1].toUpperCase();
                    const label = $(`<span class="code-language">${language}</span>`);
                    label.css({
                        'position': 'absolute',
                        'top': '10px',
                        'right': '50px',
                        'background': 'var(--primary-blue)',
                        'color': 'white',
                        'padding': '2px 8px',
                        'font-size': '0.75rem',
                        'border-radius': '4px',
                        'font-weight': '600'
                    });
                    pre.css('position', 'relative').append(label);
                }
            }
        });
    }
    
    /**
     * Add copy buttons to code blocks
     */
    function addCopyButtonsToCode() {
        $('pre').each(function() {
            const pre = $(this);
            const code = pre.find('code').text();
            
            const copyBtn = $('<button class="copy-code-btn">Copy</button>');
            copyBtn.css({
                'position': 'absolute',
                'top': '10px',
                'right': '10px',
                'background': 'rgba(255, 255, 255, 0.9)',
                'color': 'var(--text-primary)',
                'border': '1px solid var(--border-light)',
                'padding': '4px 8px',
                'font-size': '0.75rem',
                'border-radius': '4px',
                'cursor': 'pointer',
                'transition': 'all 0.3s ease'
            });
            
            copyBtn.on('click', function() {
                copyToClipboard(code).then(() => {
                    copyBtn.text('Copied!').css('background', 'var(--accent-green)');
                    setTimeout(() => {
                        copyBtn.text('Copy').css('background', 'rgba(255, 255, 255, 0.9)');
                    }, 2000);
                }).catch(() => {
                    copyBtn.text('Failed').css('background', '#ef4444');
                    setTimeout(() => {
                        copyBtn.text('Copy').css('background', 'rgba(255, 255, 255, 0.9)');
                    }, 2000);
                });
            });
            
            pre.css('position', 'relative').append(copyBtn);
        });
    }
    
    /**
     * Setup image lightbox functionality
     */
    function setupImageLightbox() {
        $('.entry-content img').each(function() {
            const img = $(this);
            const src = img.attr('src');
            
            // Skip if already wrapped or is small
            if (img.parent('a').length || img.width() < 300) {
                return;
            }
            
            // Wrap image in link
            img.wrap(`<a href="${src}" class="image-lightbox"></a>`);
        });
        
        // Lightbox click handler
        $(document).on('click', '.image-lightbox', function(e) {
            e.preventDefault();
            
            const src = $(this).attr('href');
            const alt = $(this).find('img').attr('alt') || '';
            
            createLightbox(src, alt);
        });
    }
    
    /**
     * Create image lightbox
     */
    function createLightbox(src, alt) {
        const lightbox = $(`
            <div class="lightbox-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 99999; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                <div class="lightbox-content" style="max-width: 90%; max-height: 90%; text-align: center;">
                    <img src="${src}" alt="${alt}" style="max-width: 100%; max-height: 100%; border-radius: 8px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
                    ${alt ? `<p style="color: white; margin-top: 16px; font-size: 1rem;">${alt}</p>` : ''}
                    <button class="lightbox-close" style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.2); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 20px;">&times;</button>
                </div>
            </div>
        `);
        
        $('body').append(lightbox);
        lightbox.fadeIn(300);
        
        // Close handlers
        lightbox.on('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
        
        lightbox.find('.lightbox-close').on('click', closeLightbox);
        
        $(document).on('keydown.lightbox', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
        
        function closeLightbox() {
            lightbox.fadeOut(300, function() {
                lightbox.remove();
                $(document).off('keydown.lightbox');
            });
        }
    }
    
    /**
     * Setup social sharing
     */
    function setupSocialShare() {
        // Enhanced share buttons with analytics
        $('.share-btn').on('click', function(e) {
            const url = $(this).attr('href');
            const platform = getPlatformFromUrl(url);
            
            // Track sharing event (if analytics is available)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'share', {
                    method: platform,
                    content_type: 'article',
                    item_id: window.location.pathname
                });
            }
            
            // Open in popup for social platforms
            if (platform !== 'copy') {
                e.preventDefault();
                openSharePopup(url, platform);
            }
        });
    }
    
    /**
     * Open share popup window
     */
    function openSharePopup(url, platform) {
        const width = 600;
        const height = 400;
        const left = (window.innerWidth - width) / 2;
        const top = (window.innerHeight - height) / 2;
        
        window.open(url, `share_${platform}`, 
            `width=${width},height=${height},left=${left},top=${top},scrollbars=yes,resizable=yes`
        );
    }
    
    /**
     * Get platform name from share URL
     */
    function getPlatformFromUrl(url) {
        if (url.includes('twitter.com')) return 'twitter';
        if (url.includes('linkedin.com')) return 'linkedin';
        if (url.includes('facebook.com')) return 'facebook';
        return 'other';
    }
    
    /**
     * Setup keyboard navigation
     */
    function setupKeyboardNavigation() {
        $(document).on('keydown', function(e) {
            // Only if not in input/textarea
            if ($(e.target).is('input, textarea, select')) {
                return;
            }
            
            switch(e.key) {
                case 'ArrowLeft':
                    // Previous post
                    const prevLink = $('.nav-previous a');
                    if (prevLink.length) {
                        window.location.href = prevLink.attr('href');
                    }
                    break;
                    
                case 'ArrowRight':
                    // Next post
                    const nextLink = $('.nav-next a');
                    if (nextLink.length) {
                        window.location.href = nextLink.attr('href');
                    }
                    break;
            }
        });
    }
    
    /**
     * Setup print styles
     */
    function setupPrintStyles() {
        // Add print button if needed
        const printBtn = $('<button class="print-article" style="display: none;">Print Article</button>');
        // Implementation would go here
    }
    
    /**
     * Enhance code blocks with syntax highlighting (if library is loaded)
     */
    function enhanceCodeBlocks() {
        // Check if Prism.js or highlight.js is loaded
        if (typeof Prism !== 'undefined') {
            Prism.highlightAll();
        } else if (typeof hljs !== 'undefined') {
            hljs.highlightAll();
        }
    }
    
    /**
     * Utility function for copying text to clipboard
     */
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        } else {
            // Fallback
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'absolute';
            textArea.style.left = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            return new Promise((resolve, reject) => {
                document.execCommand('copy') ? resolve() : reject();
                textArea.remove();
            });
        }
    }
    
    /**
     * Debounce utility function
     */
    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this, args = arguments;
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
    
})(jQuery);
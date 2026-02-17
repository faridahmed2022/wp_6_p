/**
 * TaxOra Feature Topbar JavaScript - Clean & Simple
 * Simple, clean interactions for topbar navigation
 */

(function ($) {
    'use strict';

    // Simple Topbar Manager
    class TaxoraTopbar {
        constructor() {
            this.init();
            this.bindEvents();
            this.setupScrollBehavior();
        }

        init() {
            this.$topbar = $('#taxora-feature-topbar');
            this.$featuresToggle = $('#taxora-features-toggle');
            this.$featuresMenu = $('#taxora-features-menu');
            this.$quickToggle = $('#taxora-quick-toggle');
            this.$quickMenu = $('#taxora-quick-menu');
            this.$closeMenu = $('#taxora-close-menu');
            this.$languageToggle = $('#taxora-features-toggle'); // Logic is generic but we add LS specifically
            this.$languageMenu = $('#taxora-features-menu');
            this.$lsToggle = $('#taxora-ls-selected');
            this.$lsDropdown = $('#taxora-ls-dropdown');

            this.isFeaturesOpen = false;
            this.isQuickOpen = false;
            this.isLanguageOpen = false;
            this.lastScrollTop = 0;

            // Adjust body padding and add class
            this.adjustBodyPadding();
            $('body').addClass('has-taxora-topbar');
        }

        bindEvents() {

            // Features dropdown
            $(document).on('click', '#taxora-features-toggle', (e) => {
                console.log('TaxOra Topbar: Features toggle clicked');
                e.preventDefault();
                e.stopPropagation();
                this.toggleFeaturesMenu();
            });

            // Quick access dropdown
            $(document).on('click', '#taxora-quick-toggle', (e) => {
                console.log('TaxOra Topbar: Quick toggle clicked');
                e.preventDefault();
                e.stopPropagation();
                this.toggleQuickMenu();
            });

            // Language Switcher dropdown
            $(document).on('click', '#taxora-ls-selected', (e) => {
                console.log('TaxOra Topbar: LS toggle clicked');
                e.preventDefault();
                e.stopPropagation();
                this.toggleLSDropdown();
            });

            // Close menu button
            $(document).on('click', '#taxora-close-menu', (e) => {
                console.log('TaxOra Topbar: Close menu clicked');
                e.preventDefault();
                this.closeAllMenus();
            });

            // Mobile menu toggle (Triggers feature-specific sidebars)
            $(document).on('click', '#taxora-mobile-menu-toggle', (e) => {
                console.log('TaxOra Topbar: Mobile menu toggle clicked');
                e.preventDefault();
                const $toggle = $(e.currentTarget);
                const $icon = $toggle.find('.taxora-icon');

                // Try to trigger Accounting sidebar
                const $obnHamburger = $('.obn-hamburger');
                if ($obnHamburger.length) {
                    $obnHamburger.trigger('click');
                    setTimeout(() => {
                        const isOpen = $('.obn-sidebar').hasClass('open');
                        $icon.text(isOpen ? '✕' : '☰');
                    }, 100);
                    return;
                }

                // Try to trigger Inventory sidebar
                const $invHamburger = $('#mobile-sidebar-toggle');
                if ($invHamburger.length) {
                    $invHamburger.trigger('click');
                    setTimeout(() => {
                        const isOpen = $('#inventory-sidebar').hasClass('mobile-open');
                        $icon.text(isOpen ? '✕' : '☰');
                    }, 100);
                    return;
                }
            });

            // Sync toggle icon if sidebar is closed via overlay or other means
            $(document).on('click', '.obn-overlay, #sidebar-overlay', () => {
                setTimeout(() => {
                    $('#taxora-mobile-menu-toggle .taxora-icon').text('☰');
                }, 100);
            });


            // Close menus when clicking outside
            $(document).on('click', (e) => {
                if (!$(e.target).closest('.taxora-features-dropdown, .taxora-quick-actions, .taxora-language-dropdown, .taxora-language-switcher-wrapper').length) {
                    this.closeAllMenus();
                }
            });

            // Handle escape key
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.closeAllMenus();
                }
            });

            // Handle window resize
            $(window).on('resize', this.debounce(() => {
                this.adjustBodyPadding();
                this.closeAllMenus();
            }, 250));

            // Handle feature item clicks
            $(document).on('click', '.taxora-feature-item:not(.taxora-locked-feature)', (e) => {
                const $item = $(e.currentTarget);
                const href = $item.attr('href');

                if (href && href !== '#') {
                    // Loading removed
                }
            });

            // Handle locked feature clicks
            $(document).on('click', '.taxora-locked-feature', (e) => {
                e.preventDefault();
                this.showLockedFeatureMessage();
            });

            // Refresh data periodically
            setInterval(() => {
                this.refreshTopbarData();
            }, 30000);
        }

        setupScrollBehavior() {
            $(window).on('scroll', this.debounce(() => {
                const scrollTop = $(window).scrollTop();

                // Hide/show on scroll
                if (scrollTop > this.lastScrollTop && scrollTop > 100) {
                    this.$topbar.addClass('scrolled-down');
                } else {
                    this.$topbar.removeClass('scrolled-down');
                }

                this.lastScrollTop = scrollTop;

                // Add shadow when scrolled
                if (scrollTop > 10) {
                    this.$topbar.addClass('scrolled');
                } else {
                    this.$topbar.removeClass('scrolled');
                }

            }, 10));
        }


        toggleFeaturesMenu() {
            if (this.isFeaturesOpen) {
                this.closeFeaturesMenu();
            } else {
                this.openFeaturesMenu();
            }
        }

        openFeaturesMenu() {
            this.closeQuickMenu();
            this.closeLSDropdown();

            this.$featuresToggle.addClass('active');
            this.$featuresMenu.addClass('show');
            this.isFeaturesOpen = true;

            // Add ARIA attributes
            this.$featuresToggle.attr('aria-expanded', 'true');
            this.$featuresMenu.attr('aria-hidden', 'false');
        }

        closeFeaturesMenu() {
            this.$featuresToggle.removeClass('active');
            this.$featuresMenu.removeClass('show');
            this.isFeaturesOpen = false;

            // Remove ARIA attributes
            this.$featuresToggle.attr('aria-expanded', 'false');
            this.$featuresMenu.attr('aria-hidden', 'true');
        }

        toggleQuickMenu() {
            if (this.isQuickOpen) {
                this.closeQuickMenu();
            } else {
                this.openQuickMenu();
            }
        }

        openQuickMenu() {
            this.closeFeaturesMenu();
            this.closeLSDropdown();

            this.$quickToggle.addClass('active');
            this.$quickMenu.addClass('show');
            this.isQuickOpen = true;

            // Add ARIA attributes
            this.$quickToggle.attr('aria-expanded', 'true');
            this.$quickMenu.attr('aria-hidden', 'false');
        }

        closeQuickMenu() {
            this.$quickToggle.removeClass('active');
            this.$quickMenu.removeClass('show');
            this.isQuickOpen = false;

            // Remove ARIA attributes
            this.$quickToggle.attr('aria-expanded', 'false');
            this.$quickMenu.attr('aria-hidden', 'true');
        }

        closeAllMenus() {
            this.closeFeaturesMenu();
            this.closeQuickMenu();
            this.closeLSDropdown();
        }

        toggleLSDropdown() {
            if (this.isLSOpen) {
                this.closeLSDropdown();
            } else {
                this.openLSDropdown();
            }
        }

        openLSDropdown() {
            this.closeFeaturesMenu();
            this.closeQuickMenu();

            const $lsToggle = $('#taxora-ls-selected');
            const $lsDropdown = $('#taxora-ls-dropdown');

            $lsToggle.addClass('active');
            $lsDropdown.addClass('show');
            this.isLSOpen = true;
        }

        closeLSDropdown() {
            const $lsToggle = $('#taxora-ls-selected');
            const $lsDropdown = $('#taxora-ls-dropdown');

            $lsToggle.removeClass('active');
            $lsDropdown.removeClass('show');
            this.isLSOpen = false;
        }

        adjustBodyPadding() {
            const topbarHeight = this.$topbar.outerHeight() || 56;
            const $body = $('body');
            const currentPadding = parseInt($body.css('padding-top')) || 0;

            if (currentPadding !== topbarHeight) {
                $body.css('padding-top', topbarHeight + 'px');
            }
        }

        showLoadingState() {
            // Loading removed
        }

        showLockedFeatureMessage() {
            if (window.confirm('This feature requires a higher subscription plan. Would you like to upgrade your plan?')) {
                window.location.href = TopbarAjax.home_url + '/pricing';
            }
        }

        refreshTopbarData() {
            if (!TopbarAjax.nonce) return;

            $.ajax({
                url: TopbarAjax.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_topbar_data',
                    nonce: TopbarAjax.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.updateTopbarContent(response.data);
                    }
                },
                error: () => {
                    // Silent fail for background refresh
                }
            });
        }

        updateTopbarContent(data) {
            // Update current feature if changed
            if (data.current_feature && data.current_feature !== TopbarAjax.current_feature) {
                TopbarAjax.current_feature = data.current_feature;
                this.updateCurrentFeature(data.current_feature);
            }
        }

        updateCurrentFeature(featureKey) {
            $('.taxora-feature-item').removeClass('current');
            $(`.taxora-feature-item[data-feature="${featureKey}"]`).addClass('current');
        }

        // Simple debounce utility
        debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Public method to destroy
        destroy() {
            this.closeAllMenus();
            $(document).off('click keydown');
            $(window).off('scroll resize');
            this.$topbar.remove();
        }
    }

    // Initialize when DOM is ready
    $(document).ready(function () {
        if ($('#taxora-feature-topbar').length) {
            window.TaxoraTopbar = new TaxoraTopbar();
        }

        // Handle dynamic content updates
        if (window.MutationObserver) {
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.type === 'childList') {
                        const $topbar = $(mutation.addedNodes).find('#taxora-feature-topbar').addBack('#taxora-feature-topbar');
                        if ($topbar.length) {
                            console.log('TaxOra Topbar: Topbar detected in DOM');
                            if (window.TaxoraTopbar) {
                                console.log('TaxOra Topbar: Re-initializing due to DOM change');
                                window.TaxoraTopbar.init();
                            } else {
                                window.TaxoraTopbar = new TaxoraTopbar();
                            }
                        }
                    }
                });
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    });

    // Handle page transitions
    $(window).on('beforeunload', function () {
        if (window.TaxoraTopbar) {
            // Loading removed
        }
    });

    // Expose utilities globally
    window.TaxoraTopbarUtils = {
        closeAllMenus: function () {
            if (window.TaxoraTopbar) {
                window.TaxoraTopbar.closeAllMenus();
            }
        },

        refreshData: function () {
            if (window.TaxoraTopbar) {
                window.TaxoraTopbar.refreshTopbarData();
            }
        },

        updateCurrentFeature: function (featureKey) {
            if (window.TaxoraTopbar) {
                window.TaxoraTopbar.updateCurrentFeature(featureKey);
            }
        }
    };

})(jQuery);

// Add minimal additional styles
const additionalStyles = `
    .taxora-topbar.scrolled-down {
        transform: translateY(-100%);
    }
    
    .taxora-topbar.scrolled {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    
    .taxora-topbar {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .taxora-feature-item.current {
        background: #f0f9ff;
        border-left: 3px solid #3b82f6;
        padding-left: 17px;
    }
    
    .taxora-feature-item.current .taxora-feature-name {
        color: #1e40af;
        font-weight: 600;
    }
`;

// Inject styles
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);

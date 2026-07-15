/**
 * Cache Management JavaScript
 */
(function($) {
    'use strict';

    var CacheManager = {
        /**
         * Initialize cache management page
         */
        init: function() {
            this.bindEvents();
        },

        /**
         * Bind event handlers
         */
        bindEvents: function() {
            // Refresh statistics
            $('#refresh-stats').on('click', this.refreshStats.bind(this));

            // Clear specific domain
            $('.btn-clear-domain').on('click', this.clearDomain.bind(this));

            // Warm specific domain
            $('.btn-warm-domain').on('click', this.warmDomain.bind(this));

            // Clear all caches
            $('#clear-all-cache').on('click', this.clearAll.bind(this));

            // Warm all caches
            $('#warm-all-cache').on('click', this.warmAll.bind(this));
        },

        /**
         * Refresh statistics
         */
        refreshStats: function() {
            var btn = $('#refresh-stats');
            var originalHtml = btn.html();
            
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + t('js.loading', {}, 'admin'));

            $.ajax({
                url: window.location.href,
                method: 'GET',
                success: function() {
                    window.location.reload();
                },
                error: function(xhr) {
                    alert(t('js.errors.update_stats', {}, 'admin'));
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        },

        /**
         * Clear cache for specific domain
         */
        clearDomain: function(e) {
            var domain = $(e.currentTarget).data('domain');
            
            if (!confirm(t('js.confirm_messages.clear_domain_cache', {domain: domain}, 'admin'))) {
                return;
            }

            var btn = $(e.currentTarget);
            var originalHtml = btn.html();
            
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + t('js.cleaning', {}, 'admin'));

            $.ajax({
                url: '/admin/sistema/cache/clear',
                method: 'POST',
                dataType: 'json',
                data: {
                    domain: domain,
                },
                success: function(response) {
                    if (response.success) {
                        swal({
                            title: t('js.success_title', {}, 'admin'),
                            text: response.message,
                            type: 'success'
                        }, function() {
                            window.location.reload();
                        });
                    } else {
                        swal(t('js.error_title', {}, 'admin'), response.message, 'error');
                        btn.prop('disabled', false).html(originalHtml);
                    }
                },
                error: function(xhr) {
                    swal(t('js.error_title', {}, 'admin'), t('js.errors.clear_cache', {}, 'admin'), 'error');
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        },

        /**
         * Warm cache for specific domain
         */
        warmDomain: function(e) {
            var domain = $(e.currentTarget).data('domain');
            var btn = $(e.currentTarget);
            var originalHtml = btn.html();
            
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + t('js.pre_loading', {}, 'admin'));

            $.ajax({
                url: '/admin/sistema/cache/warm',
                method: 'POST',
                dataType: 'json',
                data: {
                    domain: domain,
                },
                success: function(response) {
                    if (response.success) {
                        swal({
                            title: t('js.success_title', {}, 'admin'),
                            text: response.message,
                            type: 'success'
                        }, function() {
                            window.location.reload();
                        });
                    } else {
                        swal(t('js.error_title', {}, 'admin'), response.message, 'error');
                        btn.prop('disabled', false).html(originalHtml);
                    }
                },
                error: function(xhr) {
                    swal(t('js.error_title', {}, 'admin'), t('js.errors.warm_cache', {}, 'admin'), 'error');
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        },

        /**
         * Clear all caches
         */
        clearAll: function() {
            if (!confirm(t('js.confirm_messages.clear_all_cache', {}, 'admin'))) {
                return;
            }

            var btn = $('#clear-all-cache');
            var originalHtml = btn.html();
            
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + t('js.cleaning_all', {}, 'admin'));

            $.ajax({
                url: '/admin/sistema/cache/clear',
                method: 'POST',
                dataType: 'json',
                data: {
                    domain: 'all',
                },
                success: function(response) {
                    if (response.success) {
                        swal({
                            title: t('js.success_title', {}, 'admin'),
                            text: response.message,
                            type: 'success'
                        }, function() {
                            window.location.reload();
                        });
                    } else {
                        swal(t('js.error_title', {}, 'admin'), response.message, 'error');
                        btn.prop('disabled', false).html(originalHtml);
                    }
                },
                error: function(xhr) {
                    swal(t('js.error_title', {}, 'admin'), t('js.errors.clear_all_cache', {}, 'admin'), 'error');
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        },

        /**
         * Warm all caches
         */
        warmAll: function() {
            var btn = $('#warm-all-cache');
            var originalHtml = btn.html();
            
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + t('js.pre_loading_all', {}, 'admin'));

            $.ajax({
                url: '/admin/sistema/cache/warm',
                method: 'POST',
                dataType: 'json',
                data: {
                    domain: 'all',
                },
                timeout: 60000, // 60 seconds timeout for warming
                success: function(response) {
                    if (response.success) {
                        swal({
                            title: t('js.success_title', {}, 'admin'),
                            text: response.message,
                            type: 'success'
                        }, function() {
                            window.location.reload();
                        });
                    } else {
                        swal(t('js.error_title', {}, 'admin'), response.message, 'error');
                        btn.prop('disabled', false).html(originalHtml);
                    }
                },
                error: function(xhr) {
                    if (xhr.statusText === 'timeout') {
                        swal(t('js.warning_title', {}, 'admin'), t('js.errors.operation_timeout', {}, 'admin'), 'warning');
                    } else {
                        swal(t('js.error_title', {}, 'admin'), t('js.errors.warm_all_cache', {}, 'admin'), 'error');
                    }
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        if ($('#refresh-stats').length > 0) {
            CacheManager.init();
        }
    });

})(jQuery);

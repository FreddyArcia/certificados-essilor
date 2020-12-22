window.$ = window.jQuery = require('jquery');
window._ = require('lodash');
window.axios = require('axios');
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
require('bootstrap/dist/js/bootstrap.bundle');
require('jquery.easing');
require('jquery-validation');
require('jquery-confirm');
require('chart.js');
require('datatables.net');
require('datatables.net-bs4');
window.baseUrl = document.getElementsByTagName('base')[0].href;
window.form = undefined;
window.objValidator = undefined;
(function ($) {
    "use strict";
    //region Theme Initialization
    // Toggle the side navigation
    $("#sidebarToggle, #sidebarToggleTop").on('click', function(e) {
        $("body").toggleClass("sidebar-toggled");
        $(".sidebar").toggleClass("toggled");
        if ($(".sidebar").hasClass("toggled")) {
            $('.sidebar .collapse').collapse('hide');
        };
    });

    // Close any open menu accordions when window is resized below 768px
    $(window).resize(function() {
        if ($(window).width() < 768) {
            $('.sidebar .collapse').collapse('hide');
        };

        // Toggle the side navigation when window is resized below 480px
        if ($(window).width() < 480 && !$(".sidebar").hasClass("toggled")) {
            $("body").addClass("sidebar-toggled");
            $(".sidebar").addClass("toggled");
            $('.sidebar .collapse').collapse('hide');
        };
    });

    // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
    $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function(e) {
        if ($(window).width() > 768) {
            var e0 = e.originalEvent,
                delta = e0.wheelDelta || -e0.detail;
            this.scrollTop += (delta < 0 ? 1 : -1) * 30;
            e.preventDefault();
        }
    });

    // Scroll to top button appear
    $(document).on('scroll', function() {
        var scrollDistance = $(this).scrollTop();
        if (scrollDistance > 100) {
            $('.scroll-to-top').fadeIn();
        } else {
            $('.scroll-to-top').fadeOut();
        }
    });

    // Smooth scrolling using jQuery easing
    $(document).on('click', 'a.scroll-to-top', function(e) {
        var $anchor = $(this);
        $('html, body').stop().animate({
            scrollTop: ($($anchor.attr('href')).offset().top)
        }, 1000, 'easeInOutExpo');
        e.preventDefault();
    });
    //endregion
    $.fn.button = function (action) {
        if (action === 'loading' && this.data('loading-text')) {
            this.data('original-text', this.html()).html(this.data('loading-text')).prop('disabled', true);
        }
        if (action === 'reset' && this.data('original-text')) {
            this.html(this.data('original-text')).prop('disabled', false);
        }
    };
    $.errorAlert = function ($msg, $bootstrap) {
        $.alert({
            title: 'Error!',
            icon: 'fa fa-exclamation-circle ',
            content: $msg,
            type: 'red',
            typeAnimated: true,
            useBootstrap: $bootstrap,
            boxWidth: '20%'
        });
    }
    $.customConfirm = function (title, msg, _callback, btnOK, state, bootstrap, _cancelCallBack = undefined) {
        var options = {};
        if (btnOK)
            options = {
                Ok: function () {
                    if (_callback)
                        _callback();
                },
                close: function () {
                    if (_cancelCallBack)
                        _cancelCallBack();
                }
            };
        else
            options = {
                close: function () {

                }
            };

        $.confirm({
            title: title,
            content: msg,
            boxWidth: '20%',
            useBootstrap: bootstrap,
            type: state === 'ok' ? 'green' : state === 'alert' ? 'orange' : 'red',
            buttons: options
        });
    }
    $.customConfirmNoCancel = function (title, msg, _callback, btnOK, state, bootstrap, _cancelCallBack = undefined) {
        var options = {};
        if (btnOK)
            options = {
                Ok: function () {
                    if (_callback)
                        _callback();
                }
            };

        $.confirm({
            title: title,
            content: msg,
            boxWidth: '20%',
            useBootstrap: bootstrap,
            type: state === 'ok' ? 'green' : state === 'alert' ? 'orange' : 'red',
            buttons: options
        });
    }
    $.customFormConfirm = function (title, msg, _callback, btnOK, state, bootstrap, _cancelCallBack = undefined) {
        var options = {};
        if (btnOK)
            options = {
                formSubmit: {
                    text: 'Enviar',
                    btnClass: 'btn-blue',
                    action: function () {
                        window.eventSlug = this.$content.find('.name').val();
                        if (!window.eventSlug) {
                            $.alert('Ingresa una url para este evento');
                            return false;
                        } else {
                            if (_callback)
                                _callback();
                        }
                    }
                },
                Cerrar: function () {
                    if (_cancelCallBack)
                        _cancelCallBack();
                }
            };
        else
            options = {
                Cerrar: function () {

                }
            };

        $.confirm({
            title: title,
            content: msg,
            boxWidth: '20%',
            useBootstrap: bootstrap,
            type: state === 'ok' ? 'green' : state === 'alert' ? 'orange' : 'red',
            buttons: options
        });
    }
}(jQuery));

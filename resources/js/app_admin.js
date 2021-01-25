window.$ = window.jQuery = require('jquery');
window._ = require('lodash');
window.axios = require('axios');
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.moment = require('moment');
require('moment-timezone');
require('bootstrap/dist/js/bootstrap.bundle');
require('jquery.easing');
require('jquery-validation');
require('jquery-confirm');
require('chart.js');
require('datatables.net');
require('datatables.net-bs4');
require('jquery-datetimepicker');
window.baseUrl = document.getElementsByTagName('base')[0].href;
window.form = undefined;
window.objValidator = undefined;
window.$.fn.dataTable.defaults.language = {
    "decimal": ",",
    "thousands": ".",
    "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
    "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
    "infoPostFix": "",
    "infoFiltered": "(filtrado de un total de _MAX_ registros)",
    "loadingRecords": "Cargando...",
    "lengthMenu": "Mostrar _MENU_ registros",
    "paginate": {
        "first": "Primero",
        "last": "Último",
        "next": "Siguiente",
        "previous": "Anterior"
    },
    "processing": "Procesando...",
    "search": "Buscar:",
    "searchPlaceholder": "Término de búsqueda",
    "zeroRecords": "No se encontraron resultados",
    "emptyTable": "Ningún dato disponible en esta tabla",
    "aria": {
        "sortAscending":  ": Activar para ordenar la columna de manera ascendente",
        "sortDescending": ": Activar para ordenar la columna de manera descendente"
    },
    //only works for built-in buttons, not for custom buttons
    "buttons": {
        "create": "Nuevo",
        "edit": "Cambiar",
        "remove": "Borrar",
        "copy": "Copiar",
        "csv": "fichero CSV",
        "excel": "tabla Excel",
        "pdf": "documento PDF",
        "print": "Imprimir",
        "colvis": "Visibilidad columnas",
        "collection": "Colección",
        "upload": "Seleccione fichero...."
    },
    "select": {
        "rows": {
            _: '%d filas seleccionadas',
            0: 'clic fila para seleccionar',
            1: 'una fila seleccionada'
        }
    }
};
window.$.fn.dataTable.defaults.order= false;
$.datetimepicker.setLocale('es');
(function ($) {
    "use strict";
    //region Theme Initialization
    // Add active state to sidbar nav links
    var path = window.location.href; // because the 'href' property of the DOM element is the absolute path
    $("#accordionSidebar a.nav-link").each(function() {
        if (this.href === path) {
            $(this).addClass("active");
            $($(this).parent()).addClass("active");
            $.each($($(this).siblings('.collapse')).find('a'),function (index,item){
                if(item.href===path){
                    $(item).addClass("active");
                }
            });
        }
    });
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
    jQuery.validator.setDefaults({
        onfocusout: function (e) {
            this.element(e);
        },

        highlight: function (element) {
            jQuery(element).closest('.form-control').addClass('is-invalid');
        },
        unhighlight: function (element) {
            jQuery(element).closest('.form-control').removeClass('is-invalid');
            jQuery(element).closest('.form-control').addClass('is-valid');
        },

        errorElement: 'div',
        errorClass: 'invalid-feedback',
        errorPlacement: function (error, element) {
            if (element.parent('.input-group-prepend').length) {
                $(element).siblings(".invalid-feedback").append(error);
                //error.insertAfter(element.parent());
            } else {
                error.insertAfter(element);
            }
        },
    });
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
                cerrar: function () {
                    if (_cancelCallBack)
                        _cancelCallBack();
                }
            };
        else
            options = {
                cerrar: function () {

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
    $.customFormConfirm = function (title, msg, _callback, btnOK, state, bootstrap) {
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
    $('[rel=dataTable]').DataTable();
    $("[rel=eye]").on('click', function(event) {
        event.preventDefault();
        let input=$(this).parent().parent().parent().children('input');
        if($(input).attr("type") === "text"){
            $(input).attr('type', 'password');
            $(this).children('i').addClass( "fa-eye-slash" );
            $(this).children('i').removeClass( "fa-eye" );
        }else if($(input).attr("type") === "password"){
            $(input).attr('type', 'text');
            $(this).children('i').removeClass( "fa-eye-slash" );
            $(this).children('i').addClass( "fa-eye" );
        }
    });
}(jQuery));

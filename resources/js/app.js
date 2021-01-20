window.$ = window.jQuery = require('jquery');
window._ = require('lodash');
window.axios = require('axios');
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
require('jquery-validation');
require('jquery-confirm');
require('select2/dist/js/select2.full.min');
window.baseUrl = document.getElementsByTagName('base')[0].href;
window.form = undefined;
window.objValidator = undefined;
(function ($) {
    "use strict";
    $.fn.button = function (action) {
        if (action === 'loading' && this.data('loading-text')) {
            this.data('original-text', this.html()).html(this.data('loading-text')).prop('disabled', true);
        }
        if (action === 'reset' && this.data('original-text')) {
            this.html(this.data('original-text')).prop('disabled', false);
        }
    };
    jQuery.validator.setDefaults({
        highlight: function (element, errorClass) {
            if ($(element).data('select2-id') && $(element).next('.select2-container').length > 0) {
                $(element).next('.select2-container').addClass(errorClass);
            } else {
                $(element).addClass(errorClass);
            }
        },
        unhighlight: function (element, errorClass) {
            if ($(element).data('select2-id') && $(element).next('.select2-container').length > 0) {
                $(element).next('.select2-container').removeClass(errorClass);
            } else {
                $(element).removeClass(errorClass);
            }
        },
        errorPlacement: function (error, element) {
            if (element.data('select2-id') && element.next('.select2-container').length > 0) {
                error.insertAfter(element.next('.select2-container'));
            } else {
                error.insertAfter(element);
            }
        }
    });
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
    $('.convertSelect2').select2();
    $('.select2-container').addClass('campo');
    /**
     * A Javascript module to loadeding/refreshing options of a select2 list box using ajax based on selection of another select2 list box.
     *
     * @url : https://gist.github.com/ajaxray/187e7c9a00666a7ffff52a8a69b8bf31
     * @auther : Anis Uddin Ahmad <anis.programmer@gmail.com>
     *
     * Live demo - https://codepen.io/ajaxray/full/oBPbQe/
     * w: http://ajaxray.com | t: @ajaxray
     */


}(jQuery));
window.Select2Cascade = (function (window, $) {

    function Select2Cascade(parent, child, url, select2Options) {
        var afterActions = [];
        var options = select2Options || {};

        // Register functions to be called after cascading data loading done
        this.then = function (callback) {
            afterActions.push(callback);
            return this;
        };
        parent.select2(select2Options).on("change", function (e) {

            child.prop("disabled", true);

            var _this = this;
            $.getJSON(url.replace('parent_id', $(this).val()), function (items) {
                var newOptions = '<option value=""></option>';
                for (var id in items.cities) {
                    newOptions += '<option value="' + items.cities[id].id + '">' + items.cities[id].city + '</option>';
                }
                if ($(child).data('select2-id'))
                    child.select2('destroy');

                child.html(newOptions)
                    .removeAttr("disabled")
                    .select2(options)
                    .on("change", function (e) {
                        child.valid();
                    });
                $('.select2-container').addClass('campo');
                parent.valid();
                afterActions.forEach(function (callback) {
                    callback(parent, child, items);
                });
            });
        });
        child.select();
        $('.select2-container').addClass('campo');
    }

    return Select2Cascade;

})(window, $);

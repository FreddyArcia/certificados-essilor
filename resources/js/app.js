window.$ = window.jQuery = require('jquery');
window._ = require('lodash');
window.axios = require('axios');
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
require('jquery-validation');
require('jquery-confirm');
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

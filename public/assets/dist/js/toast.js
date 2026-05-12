window.AppToast = (function() {
    function configure() {
        if (typeof toastr === 'undefined') {
            return;
        }

        toastr.options = {
            closeButton: true,
            progressBar: true,
            newestOnTop: true,
            preventDuplicates: true,
            positionClass: 'toast-top-right',
            timeOut: 6000,
            extendedTimeOut: 2000,
            showDuration: 250,
            hideDuration: 250,
            showMethod: 'slideDown',
            hideMethod: 'fadeOut'
        };
    }

    function show(type, message, title, options) {
        if (typeof toastr === 'undefined' || !message) {
            return null;
        }

        var toastType = ['success', 'error', 'warning', 'info'].indexOf(type) !== -1 ? type : 'info';
        return toastr[toastType](message, title || '', options || {});
    }

    configure();

    return {
        configure: configure,
        show: show,
        success: function(message, title, options) {
            return show('success', message, title, options);
        },
        error: function(message, title, options) {
            return show('error', message, title, options);
        },
        warning: function(message, title, options) {
            return show('warning', message, title, options);
        },
        info: function(message, title, options) {
            return show('info', message, title, options);
        }
    };
})();

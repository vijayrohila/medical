// jQuery Validation for the admin forms. The same rules are checked again on the server.
jQuery(($) => {
    $('<style>').text('.field-error{display:block;margin:5px 0 10px;color:#b3261e;font-size:.85rem;font-weight:500}'
        + 'input.invalid,select.invalid{border-color:#b3261e!important}').appendTo('head');

    const v = $.validator;
    const size = (bytes) => bytes < 1048576 * 2 ? bytes / 1048576 + ' MB' : Math.round(bytes / 1048576) + ' MB';
    v.addMethod('fileType', function (value, el, types) {
        return this.optional(el) || new RegExp('\\.(' + types + ')$', 'i').test(value);
    });
    v.addMethod('fileSize', function (value, el, max) {
        return this.optional(el) || !el.files || !el.files[0] || el.files[0].size <= max;
    }, (max) => 'The file must be ' + size(max) + ' or smaller.');
    v.addMethod('differentFrom', function (value, el, other) {
        return this.optional(el) || value !== $(other).val();
    });
    // The built-in url rule rejects addresses such as http://localhost, which the server accepts.
    v.methods.url = function (value, el) {
        if (this.optional(el)) return true;
        try { return /^https?:$/.test(new URL(value).protocol) && /^https?:\/\//i.test(value); } catch (e) { return false; }
    };
    $.extend(v.messages, {
        required: 'This field is required.',
        email: 'Enter a valid email address.',
        url: 'Enter a full web address, starting with http:// or https://',
        date: 'Enter a valid date.',
    });

    function check(form, options) {
        if (!form.length) return;
        form.validate($.extend({
            errorElement: 'span',
            errorClass: 'field-error',
            // Spaces alone do not count as a value; passwords are left exactly as typed.
            normalizer: function (value) {
                return typeof value === 'string' && !/password/.test(this.name) && this.type !== 'file' ? value.trim() : value;
            },
            highlight: (el) => $(el).addClass('invalid').attr('aria-invalid', 'true'),
            unhighlight: (el) => $(el).removeClass('invalid').removeAttr('aria-invalid'),
            errorPlacement: (error, el) => {
                const row = el.closest('.row');
                if (row.length) row.after(error);
                else error.insertAfter(el.parent('.pw').length ? el.parent() : el);
            },
        }, options));
        form.find('input[type=file]').on('change', function () { $(this).valid(); });
    }

    check($('form.login'), { rules: { password: 'required' } });

    check($('input[name=current_password]').closest('form'), {
        rules: {
            password: { minlength: 10, maxlength: 72, differentFrom: '[name=current_password]' },
            password_confirmation: { equalTo: '[name=password]' },
        },
        messages: {
            password: { differentFrom: 'The new password must be different from the current one.' },
            password_confirmation: { equalTo: 'The two new passwords do not match.' },
        },
    });

    check($('input[name=file]').closest('form'), {
        rules: { file: { required: true, fileType: 'csv|txt', fileSize: 5 * 1048576 } },
        messages: { file: { required: 'Choose a CSV file.', fileType: 'Only a .csv file can be uploaded.' } },
    });

    const store = $('input[name=pharmacist_name]').closest('form');
    check(store, {
        rules: {
            name: { maxlength: 255 }, owner_name: { maxlength: 255 }, email: { maxlength: 255 },
            open_time: { required: () => $('[name=close_time]').val() !== '' },
            close_time: { required: () => $('[name=open_time]').val() !== '' },
            address: { maxlength: 500 }, district: { maxlength: 100 }, phone: { maxlength: 20 },
            pincode: { digits: true, minlength: 6, maxlength: 6 },
            pharmacist_name: { maxlength: 255 }, pharmacist_reg_no: { maxlength: 100 },
            public_url: { maxlength: 255 },
            photo: { fileType: 'jpg|jpeg|png|webp', fileSize: 2 * 1048576 },
        },
        messages: {
            pincode: { digits: 'PIN code is 6 digits.', minlength: 'PIN code is 6 digits.', maxlength: 'PIN code is 6 digits.' },
            photo: { fileType: 'Use a JPG, PNG or WEBP image.' },
        },
    });

    // Google Authenticator codes: 6 digits, or a recovery code where one is allowed.
    v.addMethod('sixDigits', function (value, el) {
        return this.optional(el) || /^\d{6}$/.test(value.replace(/\s/g, ''));
    }, 'Enter the 6 digit code.');
    check($('form.otp'), {});
    check($('form.setup'), { rules: { code: { sixDigits: true } } });
    check($('form.turn-off'), {});

    // Licence rows: form and number go together, and at least one full row is needed.
    const rows = store.find('.row');
    const field = (row, part) => $(row).find('[name$="[' + part + ']"]');
    const filled = (el) => $.trim(el.val()) !== '';
    const none = () => !rows.toArray().some((r) => filled(field(r, 'form')) || filled(field(r, 'number')));
    rows.each(function (i) {
        const name = field(this, 'form'), number = field(this, 'number');
        name.rules('add', {
            required: () => filled(number) || (i === 0 && none()), maxlength: 50,
            messages: { required: 'Enter the licence form (for example 20 or 21).' },
        });
        number.rules('add', {
            required: () => filled(name) || (i === 0 && none()), maxlength: 100,
            messages: { required: 'Enter the licence number.' },
        });
    });
});

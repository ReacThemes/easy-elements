(function($) {
    'use strict';

    var EasyElementsLoginRegister = {
        
        init: function() {
            this.login();
            this.register();
        },
        login: function () { 
            $('.eel-login-form').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const user = form.find('input#eel_user_login').val();
                const pwd = form.find('input#eel_user_pass').val();
                const remember = form.find('input#eel_rememberme').val();
                const ajaxLoader = form.find('.eel-form-ajax-loader');
                const errEl = form.find('.eel-form-status');
                const loginRedirectUrl = form.find('input[name="login_redirect_link"]').val();
                errEl.find('p').css('display', 'none');

                ajaxLoader.addClass('show');
                
                if (user == '' || pwd =='') {
                    return alert('Fill up all required fields~!');
                }

                const data = {
                    action: 'eel_login',
                    user,
                    pwd,
                    remember,
                    nonce: eelLoginRegister.nonce
                };
                

                console.log('loginRedirectUrl: ', loginRedirectUrl);
                console.log('data: ', data);
                

                $.post(eelLoginRegister.ajaxurl, data)
                .done(function(response) {
                    console.log('response', response);

                    ajaxLoader.removeClass('show');
                    if (!response.success) {
                        errEl.find('.eel-form-error-msg').css('display', 'block');
                    }else{
                        errEl.find('.eel-form-success-msg').css('display', 'block');
                        setTimeout(() => {
                           location.replace(loginRedirectUrl);
                        }, 3000);
                    }
                })
                .fail(function() {
                    ajaxLoader.removeClass('show');
                    errEl.find('.eel-form-error-msg').css('display', 'block');
                });
            });
        },
        register: function () { 
            $('.eel-register-form').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const ajaxLoader = form.find('.eel-form-ajax-loader');
                const errEl = form.find('.eel-form-status');
                const registerRedirectUrl = form.find('input[name="register_redirect_link"]').val();
               

                const user_login = form.find('input#eel_user_login').val();
                const user_email = form.find('input#eel_user_email').val();
                const user_pass = form.find('input#eel_user_pass').val();
                const first_name = form.find('input#eel_first_name').val();
                const last_name = form.find('input#eel_last_name').val();
                const display_name = form.find('input#eel_display_name').val();
                const user_nicename = form.find('input#eel_user_nicename').val();
                const description = form.find('input#eel_description').val();
                const nickname = form.find('input#eel_nickname').val();
                const user_url = form.find('input#eel_user_url').val();
                const consent = form.find('input#eel_consent').val();
                const role = form.find('input[name="role"').val();

                let custom_meta = {};

                form.find('input[name^="custom_meta["]').each(function() {
                    const name = $(this).attr('name'); // "custom_meta[phone]"
                    const key = name.match(/custom_meta\[(.*)\]/)[1]; // "phone"
                    custom_meta[key] = $(this).val();
                });

                

                const data = {
                    action: 'eel_register',
                    role,
                    user_login,
                    user_email,
                    user_pass,
                    first_name,
                    last_name,
                    display_name,
                    user_nicename,
                    nickname,
                    user_url,
                    description,
                    consent,
                    custom_meta,
                    nonce: eelLoginRegister.nonce
                };

                errEl.find('p').css('display', 'none');
                ajaxLoader.addClass('show');
                
                if (user_login == '' || user_email =='' || user_pass =='') {
                    return alert('Fill up all required fields!');
                }

                
                console.log('registerRedirectUrl: ', registerRedirectUrl);
                console.log('data: ', data);
                

               
                $.post(eelLoginRegister.ajaxurl, data)
                .done(function(response) {
                    console.log('response', response);

                    ajaxLoader.removeClass('show');
                    if (!response.success) {
                        errEl.find('.eel-form-error-msg').css('display', 'block');
                    }else{
                        errEl.find('.eel-form-success-msg').css('display', 'block');
                        setTimeout(() => {
                           location.replace(registerRedirectUrl);
                        }, 3000);
                    }
                })
                .fail(function() {
                    ajaxLoader.removeClass('show');
                    errEl.find('.eel-form-error-msg').css('display', 'block');
                });
            });
        }
       
    };

    $(document).ready(function() {
        EasyElementsLoginRegister.init();
    });

    window.EasyElementsLoginRegister = EasyElementsLoginRegister;

})(jQuery);

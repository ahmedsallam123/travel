<!doctype html>
<html lang="en">

<head>
    <title>{{ trns('login') }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('assets/auth') }}/css/style.css">

    {{-- Toastr --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <style>
        .error-text { color: #dc3545; font-size: 0.9em; margin-top: .25rem; display:block; }
    </style>
</head>

<body style="height: 100vh;">
<section class="ftco-section" style="display:flex;justify-content:center;align-items:center;height:100%;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-7">
                <div class="wrap" style="border-radius: 45px">
                    <div class="login-wrap p-4 p-md-5">
                        <div class="d-flex">
                            <div class="w-100 text-center">
                                <img src="{{ getFile($setting->where('key', 'logo')->first()?->value) }}"
                                     alt="logo" style="width:auto;height:100px;margin-bottom:20px;">
                                <h2 class="mb-4" style="font-weight:bolder;margin-bottom:50px;">
                                    {{ trns('admin_login') }}
                                </h2>
                                <div class="d-flex justify-content-center">
                                    @if (session('error'))
                                        <large class="text-danger fw-bold">{{ session('error') }}</large>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- LOGIN FORM --}}
                        <form action="{{ route('admin.login') }}"
                              id="loginform"
                              class="signin-form {{ session('2fa_required') ? 'd-none' : '' }}"
                              method="post" autocomplete="off">
                            @csrf
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="input" required>
                                <label class="form-control-placeholder">{{ trns('Username_or_email') }}</label>
                                <span class="error-text" data-for="input" style="display:none"></span>
                            </div>

                            <div class="form-group mt-5">
                                <input id="password-field" type="password" name="password" class="form-control" required>
                                <label class="form-control-placeholder">{{ trns('Password') }}</label>
                                <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                <span class="error-text" data-for="password" style="display:none"></span>
                            </div>

                            <div class="text-center">
                                <a href="{{ route('admin.showForgetPassword') }}"
                                   class="text-primary" style="text-decoration:underline;">
                                    {{ trns('Forgot_password?') }}
                                </a>
                            </div>

                            <div class="form-group mt-5">
                                <button type="submit" id="loginBtn"
                                        class="form-control btn btn-primary rounded submit px-3">
                                    {{ trns('login') }}
                                </button>
                            </div>
                        </form>

                        {{-- 2FA FORM --}}
                        <form action="{{ route('admin.2fa.verify') }}"
                              id="twofaForm"
                              class="signin-form {{ session('2fa_required') ? '' : 'd-none' }}"
                              method="post" autocomplete="off">
                            @csrf
                            <input type="hidden" name="user_id" id="twofa_user_id" value="{{ session('2fa_user_id') ?? '' }}">

                            <div class="form-group mt-3 text-center">
                                <p>{{ trns('enter_2fa_code') }}</p>
                            </div>

                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="twofa_code" required placeholder="{{ trns('verification_code') }}">
                                <span class="error-text" data-for="twofa_code" style="display:none"></span>
                            </div>

                            <div class="form-group mt-5">
                                <button type="submit" id="twofaBtn" class="form-control btn btn-primary rounded submit px-3">
                                    {{ trns('verify_code') }}
                                </button>
                            </div>

                            <div class="mt-3 text-center">
                                <a href="#" id="backToLogin">{{ trns('back_to_login') ?? 'Back to login' }}</a>
                            </div>
                            
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Scripts --}}
<script src="{{ asset('assets/auth') }}/js/jquery.min.js"></script>
<script src="{{ asset('assets/auth') }}/js/popper.js"></script>
<script src="{{ asset('assets/auth') }}/js/bootstrap.min.js"></script>
<script src="{{ asset('assets/auth') }}/js/main.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
(function($){

    function clearErrors(form) {
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.error-text').hide().text('');
    }

    function showValidationErrors(form, errors) {
        if (!errors) return;
        Object.keys(errors).forEach(function (field) {
            var input = form.find('[name="' + field + '"]');
            if (input.length) {
                input.addClass('is-invalid');
                var errEl = form.find('.error-text[data-for="' + field + '"]');
                if (errEl.length) {
                    errEl.text(errors[field][0]).show();
                } else {
                    toastr.error(errors[field][0]);
                }
            } else {
                toastr.error(errors[field][0]);
            }
        });
    }

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // LOGIN AJAX
    $(document).on('submit', '#loginform', function(e){
        e.preventDefault();
        var form = $(this), btn = form.find('#loginBtn');
        clearErrors(form);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

        $.post(form.attr('action'), form.serialize())
            .done(function(res){
                btn.prop('disabled', false).html("{{ trns('login') }}");
                if(res.status === 200){
                    toastr.success(res.message || "{{ trns('login_success') }}");
                    window.location.href = res.redirect || "{{ route('adminHome') }}";
                }else if(res.status === 202){
                    toastr.info(res.message || "{{ trns('two_fa_required') }}");
                    $('#loginform').addClass('d-none');
                    $('#twofaForm').removeClass('d-none');
                    if(res.user_id) $('#twofa_user_id').val(res.user_id);
                }else{
                    toastr.error(res.message || "{{ trns('invalid_credentials') }}");
                }
            })
            .fail(function(xhr){
                btn.prop('disabled', false).html("{{ trns('login') }}");
                if(xhr.status === 422 && xhr.responseJSON.errors){
                    showValidationErrors(form, xhr.responseJSON.errors);
                }else{
                    toastr.error(xhr.responseJSON?.message || "{{ trns('something_went_wrong') }}");
                }
            });
    });

    // 2FA AJAX
    $(document).on('submit', '#twofaForm', function(e){
        e.preventDefault();
        var form = $(this), btn = form.find('#twofaBtn');
        clearErrors(form);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

        $.post(form.attr('action'), form.serialize())
            .done(function(res){
                btn.prop('disabled', false).html("{{ trns('verify_code') }}");
                if(res.status === 200){
                    toastr.success(res.message || "{{ trns('two_fa_success') }}");
                    window.location.href = res.redirect || "{{ route('adminHome') }}";
                }else{
                    toastr.error(res.message || "{{ trns('invalid_code') }}");
                }
            })
            .fail(function(xhr){
                btn.prop('disabled', false).html("{{ trns('verify_code') }}");
                if(xhr.status === 422 && xhr.responseJSON.errors){
                    showValidationErrors(form, xhr.responseJSON.errors);
                }else{
                    toastr.error(xhr.responseJSON?.message || "{{ trns('something_went_wrong') }}");
                }
            });
    });

    // back to login
    $(document).on('click', '#backToLogin', function(e){
        e.preventDefault();
        $('#twofaForm').addClass('d-none');
        $('#loginform').removeClass('d-none');
    });

})(jQuery);
</script>
</body>
</html>

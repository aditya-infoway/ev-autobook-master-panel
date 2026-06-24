<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTOBOOK - Automobile Solution</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">


</head>

<body class="account-page">


    <!-- Main Wrapper -->
        <div class="main-wrapper">
			<div class="account-content">
				<div class="login-wrapper bg-img ">
                    <div class="col-lg-6 p-0">
                        <div class="login-content">
                            <form method="POST" action="{{ route('otp.verify') }}" id="otpForm">
                            @csrf

                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="hidden" name="otp" id="otp">
                                <div class="login-userset">
                                    <div class="">
                                        <img src="{{ asset('assets/img/logo-main.png') }}" alt="img">
                                    </div>
                                    <div class="bd-5px mb-4 mt-3">

                                    </div>
                                    <div>
                                        <div class="login-userheading">
                                            <h3>Email OTP Verification</h3></h4>
                                        </div>
                                        <div class="text-center otp-input">
                                            <div class="d-flex align-items-center mb-3">
                                                @for ($i = 0; $i < 6; $i++)
                                                    <input type="text"
                                                    class="otp-custom rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-3"
                                                    maxlength="1"
                                                    autocomplete="off">
                                                @endfor
                                            </div>
                                            @if ($errors->any())
                                                <div class="alert alert-danger mb-2" id="otpError">
                                                    {{ $errors->first() }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
			</div>
        </div>
		<!-- /Main Wrapper -->


    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>

    <!-- Feather Icon JS -->
    <script src="{{ asset('assets/js/feather.min.js" type="49a1f584c703ec30d415304c-text/javascript') }}"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js" type="49a1f584c703ec30d415304c-text/javascript') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/script.js" type="49a1f584c703ec30d415304c-text/javascript') }}"></script>

    <script src="../../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
        data-cf-settings="49a1f584c703ec30d415304c-|49" defer=""></script>

   <!-- jQuery + jQuery Validate -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <!-- Custom Validation -->
    <script>
        $(document).ready(function() {

            /* ============================
               OTP INPUT UX
            ============================ */
            $('.otp-custom').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');

                if (this.value.length === 1) {
                    $(this).next('.otp-custom').focus();
                }
            });

            $('.otp-custom').on('keydown', function(e) {
                if (e.key === 'Backspace' && this.value === '') {
                    $(this).prev('.otp-custom').focus();
                }
            });

            /* ============================
               JQUERY VALIDATE
            ============================ */
            $("#otpForm").validate({
                ignore: [], // important for hidden field
                rules: {
                    otp: {
                        required: {
                            depends: function() {

                                let otp = '';
                                $('.otp-custom').each(function() {
                                    otp += $(this).val();
                                });

                                $('#otp').val(otp); // set before validation
                                return true;
                            }
                        },
                        minlength: 6,
                        maxlength: 6,
                        digits: true
                    }
                },
                messages: {
                    otp: {
                        required: "Please enter OTP",
                        minlength: "OTP must be 6 digits",
                        maxlength: "OTP must be 6 digits",
                        digits: "Only numbers allowed"
                    }
                },
                errorClass: "invalid-feedback",
                errorElement: "div",
                errorPlacement: function(error) {
                    $("#otpError").html(error);
                },
                highlight: function() {
                    $('.otp-custom').addClass('is-invalid');
                },
                unhighlight: function() {
                    $('.otp-custom').removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });

        });
    </script>
</body>

</html>
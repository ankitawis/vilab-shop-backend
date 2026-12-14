<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Shop Admin Panel Login</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f7f9fc, #e3f2fd);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin: 0;
            padding: 20px;
        }

        .container {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            text-align: center;
        }

        .container::before,
        .container::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            z-index: -1;
        }

        .container::before {
            top: -40px;
            right: -40px;
            background: rgba(255, 196, 0, 0.6);
            animation: float 6s infinite alternate;
        }

        .container::after {
            bottom: -40px;
            left: -40px;
            background: rgba(3, 218, 198, 0.6);
            animation: float 5s infinite alternate-reverse;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(15px);
            }
        }

        .svg-icon {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            fill: #f50057;
        }

        .panel-heading h3 {
            font-size: 24px;
            font-weight: 700;
            color: #333333;
        }

        .panel-subtitle {
            font-size: 14px;
            color: #666666;
            margin-bottom: 20px;
        }

        .input-field {
            border-radius: 25px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            border: 1px solid #cccccc;
            margin-bottom: 15px;
            background-color: #f8f9fa;
        }

        .input-field input {
            border: none;
            outline: none;
            width: 100%;
            padding: 5px 10px;
            background: transparent;
            color: #333;
        }

        .input-field span {
            margin-right: 10px;
            color: #888;
        }

        .input-field i {
            cursor: pointer;
            color: #888;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background-color: #6200ea;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            color: #ffffff;
            font-weight: 500;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #3700b3;
        }

        footer {
            margin-top: 15px;
            font-size: 12px;
            color: #666666;
        }

        footer a {
            color: #6200ea;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .container {
                padding: 20px;
            }

            .svg-icon {
                width: 80px;
                height: 80px;
            }

            .panel-heading h3 {
                font-size: 20px;
            }

            .btn-primary {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <svg class="svg-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path
                d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8.01 8.01 0 0 1-8 8zm-1-11h2v6h-2zm0 8h2v2h-2z" />
        </svg>

        <div class="panel-heading">
            <h3>Admin Panel Login</h3>
            <p class="panel-subtitle">Welcome back! Manage ViLab Shop kits, orders, and coupons</p>
        </div>

        <form action="{{ route('admin.panelLoginSubmit') }}" method="POST">
            @csrf
            <div class="form-group py-2">
                <div class="input-field">
                    <span class="far fa-user"></span>
                    <input type="text" placeholder="Email/Phone No" name="adminCredentials" required>
                </div>
            </div>
            <div class="form-group py-1 pb-2">
                <div class="input-field">
                    <span class="fas fa-lock"></span>
                    <input type="password" placeholder="Password" name="adminPassword" autocomplete="off" required>
                    <i class="fas fa-eye" id="togglePassword"></i>
                </div>
            </div>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <footer>
            <p>Forgot password? <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Click here</a>
            </p>
        </footer>
    </div>

    <style>
        .form-wrapper {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
            width: 100%;
            max-width: 1100px;
        }

        .form-box {
            background: #fdfdfd;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 30px 30px 20px;
            width: 100%;
            max-width: 480px;
        }

        .form-box h2 {
            text-align: center;
            color: red;
            margin-bottom: 25px;
            font-size: 24px;
            font-weight: 600;
        }

        .form-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-box button {
            background-color: red;
            color: white;
            border: none;
            /* width: 140px; */
            padding: 12px 20px;
            font-weight: bold;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-box .action-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            font-size: 14px;
            color: #666;
        }

        .form-box .action-row a {
            text-decoration: none;
            color: red;
        }

        .form-box .action-row a:hover {
            text-decoration: underline;
        }

        .password-container {
            position: relative;
            margin-bottom: 15px;
        }

        .password-container input {
            padding-right: 40px;
            margin-bottom: 0;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-wrapper {
                flex-direction: column;
                align-items: center;
            }

            .form-box {
                width: 100%;
            }

            .form-box button {
                width: 100%;
                text-align: center;
            }

            .form-box .action-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>

    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                {{-- <div class="modal-header" style="background: #f5fafd;">
                    <h5 class="modal-title" id="forgotPasswordModalLabel" style="color: red; font-weight: 600;">
                        Forgot
                        Password</h5>
                </div> --}}
                <div class="modal-body" style="">
                    <div class="">
                        <div class="form-wrapper">
                            <div class="form-box">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    style="position: absolute; top: 12px; right: 12px; z-index: 1050; background: transparent; border: none;">
                                    <i class="fas fa-times" aria-hidden="true" style="color:#000;"></i>
                                </button>
                                <span class="visually-hidden">Close</span>
                                </button>
                                <h2 style="color:#000">Forgot Password</h2>
                                <p style="margin-top:12px; font-size:13px; color:#666; text-align:center;">Enter your
                                    registered email address below. We'll send you a One-Time Password (OTP)
                                    to help you reset your account securely.</p>

                                <!-- ✅ Message Section -->
                                <div id="forgot-success"
                                    style="display:none; color:green; margin-bottom:10px; font-weight:500;"></div>
                                <div id="forgot-error"
                                    style="display:none; color:red; margin-bottom:10px; font-weight:500;"></div>

                                <!-- ✅ Loader -->
                                <div id="forgot-loader" style="display:none; text-align:center; margin-bottom:15px;">
                                    <div class="spinner-border text-primary" role="status"
                                        style="width: 2rem; height: 2rem;">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p style="margin-top:8px;">Please wait...</p>
                                </div>

                                <!-- Step 1: Email -->
                                <div id="forgot-step-email">
                                    <label for="forgotEmail"
                                        style="display:block; margin-bottom:3px; font-weight:500; font-size:14px;">Enter
                                        Email</label>
                                    <input type="email" placeholder="Enter your email address*" name="user_email"
                                        id="forgotEmail" value="naivotech@gmail.com" required autocomplete="none"
                                        readonly />
                                    <div class="action-row justify-content-center"
                                        style="margin-top: 8px !important; border-radius:25px;">
                                        <button type="button" id="sendOtpBtn" style="width: 100%;">SEND OTP</button>
                                    </div>
                                </div>

                                <!-- Step 2: OTP -->
                                <div id="forgot-step-otp" style="display:none;">
                                    <input type="text" maxlength="6" minlength="6" pattern="\d{6}"
                                        placeholder="Enter 6-digit OTP" name="otp" id="forgotOtpIs" required />
                                    <div class="action-row justify-content-center" style="margin-top: 24px;">
                                        <button type="button" id="verifyOtpBtn" style="width: 100%;">VERIFY
                                            OTP</button>
                                    </div>
                                    <div style="text-align:center; margin-top: 12px;">
                                        <a href="#" id="resendOtpBtn" style="color:red; text-decoration:none;">Resend
                                            OTP</a>
                                    </div>
                                </div>

                                <!-- Step 3: New Password -->
                                <div id="forgot-step-password" style="display:none;">
                                    <div class="password-container" style="position:relative;">
                                        <input type="password" id="newForgotPassword" placeholder="Enter new password*"
                                            name="new_password" required />
                                        <i class="toggle-password fas fa-eye"
                                            onclick="togglePassword('newForgotPassword', this)"
                                            style="position:absolute; right:10px; top:25px; cursor:pointer;"></i>
                                    </div>
                                    <div class="action-row justify-content-center" style="margin-top: 24px;">
                                        <button type="button" id="resetPasswordBtn" style="width: 100%;">UPDATE
                                            PASSWORD</button>
                                    </div>
                                </div>

                                <div style="margin-top:18px; font-size:13px; color:#666; text-align:center;">
                                    <p style="margin-bottom:6px;">
                                        Didn’t receive the OTP? Check your spam folder or
                                        {{-- <a href="#" id="forgot-resend-link" class="text-danger"
                                            style="text-decoration:none;">resend</a>. --}}
                                    </p>
                                    <p style="margin-bottom:0;">
                                        Need help? <a href="mailto:info@vilab.co.in" class="text-danger"
                                            style="text-decoration:none;">Contact Support</a>
                                    </p>
                                </div>

                                <script>
                                    // hook the inline "resend" link to the existing resend button logic
                                    $(document).ready(function () {
                                        $('#forgot-resend-link').on('click', function (e) {
                                            e.preventDefault();
                                            $('#resendOtpBtn').trigger('click');
                                        });
                                    });
                                </script>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#togglePassword').on('click', function () {
                const passwordField = $('[name="adminPassword"]');
                const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', type);
                $(this).toggleClass('fa-eye fa-eye-slash');
            });
        });
    </script>

    <script>
        // ✅ Helper Functions
        function showError(message) {
            $("#forgot-error").html(message).show();
            $("#forgot-success").hide();
        }

        function showSuccess(message) {
            $("#forgot-success").html(message).show();
            $("#forgot-error").hide();
        }

        function showLoader() {
            $("#forgot-loader").show();
        }

        function hideLoader() {
            $("#forgot-loader").hide();
        }

        function togglePassword(fieldId, icon) {
            let input = document.getElementById(fieldId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        // ✅ Step 1: Send OTP
        $("#sendOtpBtn, #resendOtpBtn").click(function (e) {
            e.preventDefault();
            let email = $("#forgotEmail").val().trim();

            if (!email) {
                showError("Please enter your email address.");
                return;
            }

            showLoader();
            $.ajax({
                url: "{{ route('admin.sendOTP') }}",
                type: "POST",
                data: {
                    email: email,
                    _token: "{{ csrf_token() }}"
                },
                success: function (res) {
                    hideLoader();
                    if (res.success) {
                        showSuccess(res.message || "OTP sent successfully.");
                        $("#forgot-step-email").hide();
                        $("#forgot-step-otp").show();
                    } else {
                        showError(res.message || "Failed to send OTP.");
                    }
                },
                error: function (xhr) {
                    hideLoader();
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        let errorMsg = Object.values(errors).flat().join("<br>");
                        showError(errorMsg);
                    } else if (xhr.responseJSON?.message) {
                        showError(xhr.responseJSON.message);
                    } else {
                        showError("Something went wrong. Please try again.");
                    }
                }
            });
        });

        // ✅ Step 2: Verify OTP
        $("#verifyOtpBtn").click(function () {
            let otp = $("#forgotOtpIs").val().trim();
            let email = $("#forgotEmail").val().trim();

            if (!otp) {
                showError("Please enter your OTP.");
                return;
            }

            showLoader();
            $.ajax({
                url: "{{ route('admin.verifyOTP') }}",
                type: "POST",
                data: {
                    email: email,
                    otp: otp,
                    _token: "{{ csrf_token() }}"
                },
                success: function (res) {
                    hideLoader();
                    if (res.success) {
                        showSuccess(res.message || "OTP verified successfully.");
                        $("#forgot-step-otp").hide();
                        $("#forgot-step-password").show();
                    } else {
                        showError(res.message || "Invalid OTP.");
                    }
                },
                error: function (xhr) {
                    hideLoader();
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        let errorMsg = Object.values(errors).flat().join("<br>");
                        showError(errorMsg);
                    } else if (xhr.responseJSON?.message) {
                        showError(xhr.responseJSON.message);
                    } else {
                        showError("Something went wrong. Please try again.");
                    }
                }
            });
        });

        // ✅ Step 3: Reset Password
        $("#resetPasswordBtn").click(function () {
            let password = $("#newForgotPassword").val().trim();
            let email = $("#forgotEmail").val().trim();
            let otp = $("#forgotOtpIs").val().trim();
            let userType = "ADMIN"; // You can modify this if needed

            if (!password) {
                showError("Please enter your new password.");
                return;
            }

            showLoader();
            $.ajax({
                url: "{{ route('admin.updatePassword') }}",
                type: "POST",
                data: {
                    otp: otp,
                    email: email,
                    password: password,
                    _token: "{{ csrf_token() }}"
                },
                success: function (res) {
                    hideLoader();
                    if (res.success) {
                        showSuccess(res.message || "Password reset successfully. Redirecting...");
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        showError(res.message || "Failed to reset password.");
                    }
                },
                error: function (xhr) {
                    hideLoader();
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        let errorMsg = Object.values(errors).flat().join("<br>");
                        showError(errorMsg);
                    } else if (xhr.responseJSON?.message) {
                        showError(xhr.responseJSON.message);
                    } else {
                        showError("Something went wrong. Please try again.");
                    }
                }
            });
        });
    </script>

</body>

</html>
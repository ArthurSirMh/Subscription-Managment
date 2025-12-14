<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>افزودن کاربر جدید</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Vazir', sans-serif;
            direction: rtl;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 25%, #334155 50%, #1e40af 75%, #1d4ed8 100%);
        }

        .glass-effect {
            background: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .shape {
            position: absolute;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.1), rgba(147, 197, 253, 0.1));
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 120px;
            height: 120px;
            top: 15%;
            right: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 180px;
            height: 180px;
            top: 50%;
            left: 5%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 90px;
            height: 90px;
            bottom: 20%;
            right: 30%;
            animation-delay: 4s;
        }

        .shape:nth-child(4) {
            width: 140px;
            height: 140px;
            top: 25%;
            left: 15%;
            animation-delay: 1s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-25px) rotate(180deg);
            }
        }

        .form-input {
            transition: all 0.3s ease;
        }

        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-1px);
        }

        .success-animation {
            animation: successPulse 0.6s ease-out;
        }

        @keyframes successPulse {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .field-icon {
            transition: all 0.3s ease;
        }

        .form-group:focus-within .field-icon {
            color: #3b82f6;
            transform: scale(1.1);
        }

        .password-toggle {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #3b82f6;
        }

        .input-valid {
            border-color: #22c55e !important;
            box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2) !important;
        }

        .input-invalid {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.2) !important;
        }

        .validation-message {
            font-size: 0.75rem;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Main Container -->
    <div class="glass-effect rounded-2xl p-8 w-full max-w-lg relative z-10 shadow-2xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <div
                class="w-16 h-16 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">افزودن کاربر جدید</h1>
            <p class="text-blue-200">اطلاعات کاربر جدید را وارد کنید</p>
        </div>

        <!-- Form -->
        <form action="{{ route("add.user") }}" method="POST" class="space-y-6">
            @csrf
            <!-- Name Field -->
            <div class="form-group">
                <label class="block text-blue-200 text-sm font-medium mb-3">
                    <svg class="field-icon w-4 h-4 inline ml-2 text-blue-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    نام و نام خانوادگی
                </label>
                <input type="text" name="name" id="userName" required minlength="3"
                    class="form-input w-full px-4 py-4 bg-slate-800/60 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    placeholder="مثال: علی احمدی، سارا محمدی" oninput="validateName(this)">
                <div id="nameValidation" class="validation-message text-red-400 hidden">نام باید حداقل ۳ کاراکتر باشد
                </div>
            </div>

            <!-- Phone Field -->
            <div class="form-group">
                <label class="block text-blue-200 text-sm font-medium mb-3">
                    <svg class="field-icon w-4 h-4 inline ml-2 text-blue-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                        </path>
                    </svg>
                    شماره تلفن
                </label>
                <input type="tel" name="phone" id="userPhone" required
                    class="form-input w-full px-4 py-4 bg-slate-800/60 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    placeholder="مثال: 09123456789" oninput="validatePhone(this)"
                    style="direction: ltr; text-align: right;">
                <div id="phoneValidation" class="validation-message text-red-400 hidden">شماره تلفن باید ۱۱ رقم و با ۰۹
                    شروع شود</div>
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label class="block text-blue-200 text-sm font-medium mb-3">
                    <svg class="field-icon w-4 h-4 inline ml-2 text-blue-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    آدرس ایمیل
                </label>
                <input type="email" name="email" id="userEmail" required
                    class="form-input w-full px-4 py-4 bg-slate-800/60 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    placeholder="مثال: user@example.com" oninput="validateEmail(this)"
                    style="direction: ltr; text-align: right;">
                <div id="emailValidation" class="validation-message text-red-400 hidden">فرمت ایمیل صحیح نیست</div>
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label class="block text-blue-200 text-sm font-medium mb-3">
                    <svg class="field-icon w-4 h-4 inline ml-2 text-blue-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                    رمز عبور
                </label>
                <div class="relative">
                    <input name="password" type="password" id="userPassword" required minlength="6"
                        class="form-input w-full px-4 py-4 pl-12 bg-slate-800/60 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        placeholder="حداقل ۶ کاراکتر" oninput="validatePassword(this)"
                        style="direction: ltr; text-align: right;">
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                    </button>
                </div>
                <div id="passwordValidation" class="validation-message text-red-400 hidden">رمز عبور باید حداقل ۶
                    کاراکتر باشد</div>
                <div id="passwordStrength" class="validation-message text-yellow-400 hidden">رمز عبور ضعیف است</div>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-4 space-x-reverse pt-6">
                <button type="submit" id="submitBtn"
                    class="btn-primary flex-1 px-6 py-4 text-white rounded-xl font-medium text-lg shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                    ایجاد کاربر
                </button>
        </form>

        <button class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg transition-all duration-300">
            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            <a href="{{ route("main") }}"> بازگشت</a> </button>

    </div>


    <!-- Success Message (Hidden by default) -->
    <div id="successMessage" class="hidden mt-6 p-4 bg-green-500/20 border border-green-500/30 rounded-xl">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-green-400 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <p class="text-green-400 font-medium">کاربر با موفقیت ایجاد شد! 🎉</p>
                <p class="text-green-300 text-sm mt-1" id="successDetails"></p>
            </div>
        </div>
    </div>
    </div>

    <script>
        let isPasswordVisible = false;

        function togglePassword() {
            const passwordInput = document.getElementById('userPassword');
            const eyeIcon = document.getElementById('eyeIcon');

            isPasswordVisible = !isPasswordVisible;

            if (isPasswordVisible) {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                `;
            }
        }

        function validateName(input) {
            const validation = document.getElementById('nameValidation');
            if (input.value.length < 3 && input.value.length > 0) {
                input.classList.add('input-invalid');
                input.classList.remove('input-valid');
                validation.classList.remove('hidden');
            } else if (input.value.length >= 3) {
                input.classList.add('input-valid');
                input.classList.remove('input-invalid');
                validation.classList.add('hidden');
            } else {
                input.classList.remove('input-valid', 'input-invalid');
                validation.classList.add('hidden');
            }
        }

        function validatePhone(input) {
            const validation = document.getElementById('phoneValidation');
            const phoneRegex = /^09\d{9}$/;

            if (input.value && !phoneRegex.test(input.value)) {
                input.classList.add('input-invalid');
                input.classList.remove('input-valid');
                validation.classList.remove('hidden');
            } else if (phoneRegex.test(input.value)) {
                input.classList.add('input-valid');
                input.classList.remove('input-invalid');
                validation.classList.add('hidden');
            } else {
                input.classList.remove('input-valid', 'input-invalid');
                validation.classList.add('hidden');
            }
        }

        function validateEmail(input) {
            const validation = document.getElementById('emailValidation');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (input.value && !emailRegex.test(input.value)) {
                input.classList.add('input-invalid');
                input.classList.remove('input-valid');
                validation.classList.remove('hidden');
            } else if (emailRegex.test(input.value)) {
                input.classList.add('input-valid');
                input.classList.remove('input-invalid');
                validation.classList.add('hidden');
            } else {
                input.classList.remove('input-valid', 'input-invalid');
                validation.classList.add('hidden');
            }
        }

        function validatePassword(input) {
            const validation = document.getElementById('passwordValidation');
            const strengthMsg = document.getElementById('passwordStrength');

            if (input.value.length < 6 && input.value.length > 0) {
                input.classList.add('input-invalid');
                input.classList.remove('input-valid');
                validation.classList.remove('hidden');
                strengthMsg.classList.add('hidden');
            } else if (input.value.length >= 6) {
                input.classList.remove('input-invalid');
                validation.classList.add('hidden');

                // Check password strength
                const hasUpper = /[A-Z]/.test(input.value);
                const hasLower = /[a-z]/.test(input.value);
                const hasNumber = /\d/.test(input.value);
                const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(input.value);

                const strength = [hasUpper, hasLower, hasNumber, hasSpecial].filter(Boolean).length;

                if (strength < 2) {
                    strengthMsg.textContent = 'رمز عبور ضعیف است - از حروف بزرگ، کوچک، عدد و نماد استفاده کنید';
                    strengthMsg.className = 'validation-message text-red-400';
                    strengthMsg.classList.remove('hidden');
                } else if (strength < 3) {
                    input.classList.add('input-valid');
                    strengthMsg.textContent = 'رمز عبور متوسط است';
                    strengthMsg.className = 'validation-message text-yellow-400';
                    strengthMsg.classList.remove('hidden');
                } else {
                    input.classList.add('input-valid');
                    strengthMsg.textContent = 'رمز عبور قوی است ✓';
                    strengthMsg.className = 'validation-message text-green-400';
                    strengthMsg.classList.remove('hidden');
                }
            } else {
                input.classList.remove('input-valid', 'input-invalid');
                validation.classList.add('hidden');
                strengthMsg.classList.add('hidden');
            }
        }

        function submitUser(event) {
            event.preventDefault();

            const userName = document.getElementById('userName').value;
            const userPhone = document.getElementById('userPhone').value;
            const userEmail = document.getElementById('userEmail').value;
            const userPassword = document.getElementById('userPassword').value;

            // Final validation
            if (userName.length < 3 || !/^09\d{9}$/.test(userPhone) ||
                !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(userEmail) || userPassword.length < 6) {
                alert('لطفاً همه فیلدها را به درستی پر کنید');
                return;
            }

            // Show success message
            const successMessage = document.getElementById('successMessage');
            const successDetails = document.getElementById('successDetails');

            successDetails.innerHTML = `
                نام: ${userName} • تلفن: ${userPhone}<br>
                ایمیل: ${userEmail} • رمز عبور: ${'*'.repeat(userPassword.length)}
            `;

            successMessage.classList.remove('hidden');
            successMessage.classList.add('success-animation');

            // Scroll to success message
            successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Reset form after showing success
            setTimeout(() => {
                resetForm();
                successMessage.classList.add('hidden');
                successMessage.classList.remove('success-animation');
            }, 5000);
        }

        function resetForm() {
            document.getElementById('userName').value = '';
            document.getElementById('userPhone').value = '';
            document.getElementById('userEmail').value = '';
            document.getElementById('userPassword').value = '';

            // Reset all validations
            document.querySelectorAll('.input-valid, .input-invalid').forEach(el => {
                el.classList.remove('input-valid', 'input-invalid');
            });
            document.querySelectorAll('.validation-message').forEach(el => {
                el.classList.add('hidden');
            });

            // Hide success message if visible
            document.getElementById('successMessage').classList.add('hidden');

            // Reset password visibility
            if (isPasswordVisible) {
                togglePassword();
            }

            // Focus on first input
            document.getElementById('userName').focus();
        }

        // Auto-focus on first input when page loads
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('userName').focus();
        });

        // Add enter key navigation between fields
        document.querySelectorAll('input').forEach((field, index, fields) => {
            field.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const nextField = fields[index + 1];
                    if (nextField) {
                        nextField.focus();
                    } else {
                        // If last field, submit form
                        document.querySelector('form').dispatchEvent(new Event('submit'));
                    }
                }
            });
        });
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'9808778627e2dc81',t:'MTc1ODExMDY3NS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>
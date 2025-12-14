<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>افزودن پلن جدید</title>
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
            width: 100px;
            height: 100px;
            top: 10%;
            right: 15%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 60%;
            left: 10%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 80px;
            height: 80px;
            bottom: 15%;
            right: 25%;
            animation-delay: 4s;
        }

        .shape:nth-child(4) {
            width: 120px;
            height: 120px;
            top: 30%;
            left: 20%;
            animation-delay: 1s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-30px) rotate(180deg);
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

        .custom-select {
            position: relative;
        }

        .custom-select select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: left 1rem center;
            background-size: 1.2em;
            padding-left: 3rem;
        }

        .custom-select::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            width: 1.2em;
            height: 1.2em;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%233b82f6' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-size: contain;
            pointer-events: none;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .custom-select:focus-within::after {
            opacity: 1;
        }

        .custom-select select:focus {
            background-image: none;
        }

        .time-option {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 197, 253, 0.05));
            border-radius: 0.5rem;
            margin: 0.25rem 0;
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
    <div class="glass-effect rounded-2xl p-8 w-full max-w-md relative z-10 shadow-2xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <div
                class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">ادیت پلن</h1>
            <p class="text-blue-200">پلن اشتراک ویرایش دهید</p>
        </div>

        <!-- Form -->
        <form action="{{ route("edit.plan",["id"=>$subscription->id]) }}" method="post" class="space-y-6">
            @csrf
            <!-- Name Field -->
            <div class="form-group">
                <label class="block text-blue-200 text-sm font-medium mb-3">
                    <svg class="field-icon w-4 h-4 inline ml-2 text-blue-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                        </path>
                    </svg>
                    نام پلن
                </label>
                <input type="text" value="{{ $subscription->name }}" name="name" id="planName" required
                    class="form-input w-full px-4 py-4 bg-slate-800/60 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    placeholder="مثال: پلن طلایی، پلن ویژه، پلن پریمیوم">
            </div>

            <!-- Price Field -->
            <div class="form-group">
                <label class="block text-blue-200 text-sm font-medium mb-3">
                    <svg class="field-icon w-4 h-4 inline ml-2 text-blue-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                        </path>
                    </svg>
                    قیمت (تومان)
                </label>
                <input type="number" value="{{ $subscription->price }}" name="price" id="planPrice" required min="1000"
                    step="1000"
                    class="form-input w-full px-4 py-4 bg-slate-800/60 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    placeholder="مثال: 29000، 49000، 99000">
            </div>

            <!-- Day Time Field -->
            <div class="form-group">
                <label class="block text-blue-200 text-sm font-medium mb-3">
                    <svg class="field-icon w-4 h-4 inline ml-2 text-blue-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    مدت زمان (روز)
                </label>
                <div class="custom-select">
                    <select name="day_time" d id="planDayTime" required
                        class="form-input w-full px-4 py-4 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option  class="bg-slate-800 text-slate-400">{{ $subscription->day_time }}</option>
                        <option value="7" class="bg-slate-800 text-white py-2">
                            ⏰ ۷ روز (یک هفته)
                        </option>
                        <option value="30" class="bg-slate-800 text-white py-2">
                            📅 ۳۰ روز (یک ماه)
                        </option>
                        <option value="90" class="bg-slate-800 text-white py-2">
                            🗓️ ۹۰ روز (سه ماه)
                        </option>
                        <option value="180" class="bg-slate-800 text-white py-2">
                            📆 ۱۸۰ روز (شش ماه)
                        </option>
                        <option value="365" class="bg-slate-800 text-white py-2">
                            🎯 ۳۶۵ روز (یک سال)
                        </option>
                    </select>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-4 space-x-reverse pt-6">
                <button type="submit"
                    class="btn-primary flex-1 px-6 py-4 text-white rounded-xl font-medium text-lg shadow-lg">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    ایجاد پلن
                </button>
                <button type="button" onclick="resetForm()"
                    class="btn-secondary flex-1 px-6 py-4 bg-slate-600 hover:bg-slate-700 text-white rounded-xl font-medium text-lg">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                        </path>
                    </svg>
                    پاک کردن
                </button>
            </div>
        </form>

        <!-- Success Message (Hidden by default) -->
        <div id="successMessage" class="hidden mt-6 p-4 bg-green-500/20 border border-green-500/30 rounded-xl">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-400 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-green-400 font-medium">پلن با موفقیت ایجاد شد!</p>
                    <p class="text-green-300 text-sm mt-1" id="successDetails"></p>
                </div>
            </div>
        </div>
    </div>
    <script src="../js/add-plan.js"></script>
</body>

</html>
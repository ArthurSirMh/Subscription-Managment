<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد مدیریت</title>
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
            animation: float 8s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 150px;
            height: 150px;
            top: 10%;
            right: 15%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 200px;
            height: 200px;
            top: 60%;
            left: 10%;
            animation-delay: 3s;
        }

        .shape:nth-child(3) {
            width: 100px;
            height: 100px;
            bottom: 15%;
            right: 25%;
            animation-delay: 6s;
        }

        .shape:nth-child(4) {
            width: 180px;
            height: 180px;
            top: 30%;
            left: 20%;
            animation-delay: 1.5s;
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

        .dashboard-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            height: 500px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 197, 253, 0.05));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .dashboard-card:hover::before {
            opacity: 1;
        }

        .dashboard-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(59, 130, 246, 0.4);
            border-color: rgba(59, 130, 246, 0.6);
        }

        .dashboard-card:active {
            transform: translateY(-4px) scale(1.01);
        }

        .stat-number {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        .icon-container {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(139, 92, 246, 0.2));
            transition: all 0.3s ease;
        }

        .dashboard-card:hover .icon-container {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), rgba(139, 92, 246, 0.3));
            transform: scale(1.1) rotate(5deg);
        }

        .welcome-text {
            background: linear-gradient(135deg, #ffffff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle-text {
            background: linear-gradient(135deg, #94a3b8, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .loading-animation {
            animation: loading 1.5s ease-in-out infinite;
        }

        @keyframes loading {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }
    </style>
</head>

<body class="gradient-bg min-h-screen p-4">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto relative z-10">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-8 mb-8 shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="welcome-text text-4xl font-bold mb-2">داشبورد مدیریت</h1>
                    <p class="subtitle-text text-lg">خوش آمدید! آمار و گزارش‌های سیستم را مشاهده کنید</p>
                </div>
                <div class="text-left">
                    <div class="text-blue-200 text-sm" id="currentTime"></div>
                    <div class="text-blue-300 text-xs mt-1" id="currentDate"></div>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Show Users Card -->

            <div class="dashboard-card glass-effect rounded-2xl p-8 shadow-2xl"
                onclick="window.location.href='{{ route('show.users') }}'">
                <div class="flex items-center justify-between mb-6">
                    <div class="icon-container w-16 h-16 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <div class="stat-number text-3xl font-bold">{{ $total_users }}</div>
                    </div>
                </div>
                <h3 class="text-white text-xl font-bold mb-2">نمایش کاربران</h3>
                <p class="text-blue-200 text-sm mb-4">مشاهده و مدیریت تمام کاربران سیستم</p>
                <div class="flex items-center text-blue-300 text-sm">
                    <span><a href="">مشاهده جزئیات</a></span>
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </div>
            </div>

            <!-- Show Subscriptions Card -->
            <div class="dashboard-card glass-effect rounded-2xl p-8 shadow-2xl"
                onclick="window.location.href='{{ route('show.sub') }}'">
                <div class="flex items-center justify-between mb-6">
                    <div class="icon-container w-16 h-16 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <div class="stat-number text-3xl font-bold" id="subscriptionsCount">{{ $total_sub }}</div>
                        <div class="text-yellow-400 text-sm">پلن فعال</div>
                    </div>
                </div>
                <h3 class="text-white text-xl font-bold mb-2">نمایش اشتراک‌ها</h3>
                <p class="text-blue-200 text-sm mb-4">مشاهده و مدیریت پلن‌های اشتراک</p>
                <div class="flex items-center text-blue-300 text-sm">
                    <span>مشاهده پلن‌ها</span>
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </div>
            </div>
            <!-- Subscription Users Card -->
            <div class="dashboard-card glass-effect rounded-2xl p-8 shadow-2xl"
                onclick="window.location.href='{{ route('show.user.subscription') }}'">
                <div class="flex items-center justify-between mb-6">
                    <div class="icon-container w-16 h-16 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <div class="stat-number text-3xl font-bold" id="subscribedUsersCount">
                            {{ $total_user_subscriptions }}</div>
                    </div>
                </div>
                <h3 class="text-white text-xl font-bold mb-2">کاربران مشترک</h3>
                <p class="text-blue-200 text-sm mb-4">لیست کاربران دارای اشتراک فعال</p>
                <div class="flex items-center text-blue-300 text-sm">
                    <span>مشاهده مشترکین</span>
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
    </div>

    <script>
        // Navigation functions
        function navigateToUsers() {
            showLoadingAnimation();
            setTimeout(() => {
                alert('در حال انتقال به صفحه کاربران...\n\nاین قسمت شامل:\n• لیست تمام کاربران\n• جستجو و فیلتر\n• ویرایش اطلاعات\n• حذف کاربر');
                // window.location.href = '/users';
            }, 800);
        }

        function navigateToSubscriptions() {
            showLoadingAnimation();
            setTimeout(() => {
                alert('در حال انتقال به صفحه اشتراک‌ها...\n\nاین قسمت شامل:\n• لیست پلن‌های موجود\n• ایجاد پلن جدید\n• ویرایش قیمت‌ها\n• آمار فروش');
                // window.location.href = '/subscriptions';
            }, 800);
        }

        function navigateToSubscriptionUsers() {
            showLoadingAnimation();
            setTimeout(() => {
                alert('در حال انتقال به صفحه کاربران مشترک...\n\nاین قسمت شامل:\n• لیست مشترکین فعال\n• تاریخ انقضا\n• تمدید اشتراک\n• تاریخچه پرداخت‌ها');
                // window.location.href = '/subscription-users';
            }, 800);
        }

        function showLoadingAnimation() {
            document.querySelectorAll('.dashboard-card').forEach(card => {
                card.classList.add('loading-animation');
            });

            setTimeout(() => {
                document.querySelectorAll('.dashboard-card').forEach(card => {
                    card.classList.remove('loading-animation');
                });
            }, 1000);
        }

        // Update time and date
        function updateDateTime() {
            const now = new Date();
            const timeOptions = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };
            const dateOptions = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                weekday: 'long'
            };

            document.getElementById('currentTime').textContent = now.toLocaleTimeString('fa-IR', timeOptions);
            document.getElementById('currentDate').textContent = now.toLocaleDateString('fa-IR', dateOptions);
        }

        // Animate numbers on page load
        function animateNumbers() {
            const counters = [
                { id: 'usersCount', target: $total_user, suffix: '' },
                { id: 'subscriptionsCount', target: 8, suffix: '' },
                { id: 'subscribedUsersCount', target: 892, suffix: '' },
                { id: 'todayUsers', target: 23, suffix: '+' },
                { id: 'activeSubscriptions', target: 156, suffix: '' },
                { id: 'monthlyRevenue', target: 2.4, suffix: 'M' },
                { id: 'conversionRate', target: 68, suffix: '%' }
            ];

            counters.forEach(counter => {
                const element = document.getElementById(counter.id);
                const target = counter.target;
                const increment = target / 50;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }

                    if (counter.id === 'monthlyRevenue') {
                        element.textContent = current.toFixed(1) + counter.suffix;
                    } else {
                        element.textContent = counter.suffix + Math.floor(current);
                    }
                }, 50);
            });
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function () {
            updateDateTime();
            setInterval(updateDateTime, 1000);

            setTimeout(animateNumbers, 500);
        });

        // Add keyboard navigation
        document.addEventListener('keydown', function (e) {
            if (e.key === '1') navigateToUsers();
            if (e.key === '2') navigateToSubscriptions();
            if (e.key === '3') navigateToSubscriptionUsers();
        });
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'9812b801722812fa',t:'MTc1ODIxODE3My4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>
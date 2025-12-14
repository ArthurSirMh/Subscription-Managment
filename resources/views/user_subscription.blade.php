<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت اشتراک کاربران - پنل ادمین</title>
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
            width: 120px;
            height: 120px;
            top: 10%;
            right: 15%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 160px;
            height: 160px;
            top: 60%;
            left: 10%;
            animation-delay: 3s;
        }

        .shape:nth-child(3) {
            width: 80px;
            height: 80px;
            bottom: 15%;
            right: 25%;
            animation-delay: 6s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .status-active {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .status-expired {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .status-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .status-suspended {
            background: linear-gradient(135deg, #6b7280, #4b5563);
        }

        .table-row {
            transition: all 0.3s ease;
        }

        .table-row:hover {
            background: rgba(59, 130, 246, 0.1);
            transform: scale(1.01);
        }

        .action-btn {
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .modal {
            backdrop-filter: blur(10px);
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .stats-card {
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.4);
        }

        .search-input {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
        }

        .filter-btn {
            transition: all 0.3s ease;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            transform: scale(1.05);
        }

        .pagination-btn {
            transition: all 0.3s ease;
        }

        .pagination-btn:hover {
            background: rgba(59, 130, 246, 0.2);
        }

        .pagination-btn.active {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }
    </style>
</head>

<body class="gradient-bg min-h-screen">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto p-4 relative z-10">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">مدیریت اشتراک کاربران</h1>
                    <p class="text-blue-200">پنل مدیریت و نظارت بر اشتراک‌های کاربران</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="action-btn px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <a href="{{ route("form.create.order") }}"> ثبت اشتراک</a>
                    </button>
                    <a href="{{ route("main") }}">
                        <button
                            class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg transition-all duration-300">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            بازگشت
                        </button>
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="stats-card glass-effect rounded-xl p-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-200 text-sm font-medium">کل کاربران</p>
                        <p class="text-white text-2xl font-bold" id="totalUsers">۱,۲۴۵</p>
                    </div>
                    <div
                        class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stats-card glass-effect rounded-xl p-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-200 text-sm font-medium">اشتراک فعال</p>
                        <p class="text-white text-2xl font-bold">
                            {{ $total_active_subscription }}
                        </p>
                    </div>
                    <div
                        class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="stats-card glass-effect rounded-xl p-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-200 text-sm font-medium">منقضی شده</p>
                        <p class="text-white text-2xl font-bold">
                            {{ $total_active_subscription }}
                        </p>
                    </div>
                    <div
                        class="w-12 h-12 bg-gradient-to-r from-red-500 to-red-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <form action="{{ route("show.user.subscription") }}">
            <div class="glass-effect rounded-2xl p-6 mb-6 shadow-2xl">
                <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
                    <!-- Search -->
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <input type="text" name="search" id="searchInput"
                                placeholder="جستجو بر اساس نام، ایمیل یا شناسه..."
                                class="search-input w-full px-4 py-3 pr-12 text-white rounded-xl focus:outline-none">
                            <svg class="absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-blue-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <button type="submit" style="background:blue"
                        class="search-btn px-6 py-3 text-white rounded-xl font-medium flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        جستجو
                    </button>
                </div>
            </div>
        </form>
        <!-- Users Table -->
        <div class="glass-effect rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-6 border-b border-slate-600">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    لیست کاربران و اشتراک‌ها
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-800/50">
                        <tr>
                            <th class="text-right py-4 px-6 text-blue-200 font-medium">کاربر</th>
                            <th class="text-center py-4 px-6 text-blue-200 font-medium">پلن</th>
                            <th class="text-center py-4 px-6 text-blue-200 font-medium">وضعیت</th>
                            <th class="text-center py-4 px-6 text-blue-200 font-medium">روزهای باقی</th>
                            <th class="text-center py-4 px-6 text-blue-200 font-medium">تاریخ انقضا</th>
                            <th class="text-center py-4 px-6 text-blue-200 font-medium">درآمد</th>
                            <th class="text-center py-4 px-6 text-blue-200 font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <!-- Table rows will be populated here -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-slate-600">
                <div class="flex items-center justify-between">
                    <div class="text-blue-200 text-sm">
                        نمایش <span id="showingFrom">۱</span> تا <span id="showingTo">۱۰</span> از <span
                            id="totalRecords">۱۲۴۵</span> رکورد
                    </div>
                    <div class="flex gap-2" id="paginationContainer">
                        <!-- Pagination buttons will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Details Modal -->
    <div id="userDetailsModal" class="hidden fixed inset-0 bg-black/50 modal flex items-center justify-center p-4 z-50">
        <div class="glass-effect rounded-2xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white">جزئیات کاربر</h3>
                <button onclick="closeUserDetailsModal()" class="text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div id="userDetailsContent">
                <!-- User details will be populated here -->
            </div>
        </div>
    </div>

    <!-- Edit Subscription Modal -->
    <form action="{{ route("edit.order") }}" method="POST">
        @csrf
        <div id="editSubscriptionModal"
            class="hidden fixed inset-0 bg-black/50 modal flex items-center justify-center p-4 z-50">
            <div class="glass-effect rounded-2xl p-6 w-full max-w-md">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">ویرایش اشتراک</h3>
                    <button onclick="closeEditSubscriptionModal()" class="text-slate-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>
                <div class="space-y-4">
                    <div>
                        <input type="hidden" id="userId" name="id">
                        <label class="block text-blue-200 text-sm font-medium mb-2">پلن</label>
                        <select name="subscription_id" id="editPlan"
                            class="search-input w-full px-4 py-3 text-white rounded-xl focus:outline-none">
                            @foreach ($subscriptions as $subscription)
                                <option value={{ $subscription->id }}>{{ $subscription->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">وضعیت</label>
                        <select name="status" id="editStatus"
                            class="search-input w-full px-4 py-3 text-white rounded-xl focus:outline-none">
                            <option value="1">فعال</option>
                            <option value="0">منقضی</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">روزهای اضافه</label>
                        <input name="day_time" type="number" id="editDays"
                            class="search-input w-full px-4 py-3 text-white rounded-xl focus:outline-none"
                            placeholder="تعداد روز برای اضافه کردن">
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit"
                        class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-medium hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                        ذخیره تغییرات
                    </button>
                    <button type="button" onclick="closeEditSubscriptionModal()"
                        class="flex-1 px-4 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-xl font-medium transition-all duration-300">
                        انصراف
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        $order = @json($orders);
        console.log($order)
        const usersData = $order;
        let filteredUsers = [...usersData];
        let currentPage = 1;
        let itemsPerPage = 10;
        let currentFilter = 'all';
        let selectedUserId = null;

        function initializePage() {
            renderUsersTable();
            renderPagination();
            updateStatistics();
            setupEventListeners();
        }

        function setupEventListeners() {
            document.getElementById('searchInput').addEventListener('input', handleSearch);
            document.getElementById('planFilter').addEventListener('change', handlePlanFilter);
        }

        function handleSearch() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            filteredUsers = usersData.filter(user =>
                user.name.toLowerCase().includes(searchTerm) ||
                user.email.toLowerCase().includes(searchTerm) ||
                user.id.toString().includes(searchTerm)
            );

            if (currentFilter !== 'all') {
                filteredUsers = filteredUsers.filter(user => user.status === currentFilter);
            }

            const planFilter = document.getElementById('planFilter').value;
            if (planFilter !== 'all') {
                filteredUsers = filteredUsers.filter(user => user.plan === planFilter);
            }

            currentPage = 1;
            renderUsersTable();
            renderPagination();
        }

        function handlePlanFilter() {
            handleSearch(); // This will apply all filters
        }

        function filterByStatus(status) {
            currentFilter = status;

            // Update filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelector(`[data-status="${status}"]`).classList.add('active');

            handleSearch(); // This will apply all filters
        }

        function renderUsersTable() {
            const tbody = document.getElementById('usersTableBody');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const pageUsers = filteredUsers.slice(startIndex, endIndex);

            tbody.innerHTML = pageUsers.map(user => `
                <tr class="table-row border-b border-slate-700">
                    <td class="py-4 px-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gradient-to-r ${getPlanGradient(user.plan)} rounded-full flex items-center justify-center ml-3">
                                <span class="text-white text-sm font-bold">${getInitials(user.name)}</span>
                            </div>
                            <div>
                                <p class="text-white font-medium">${user.name}</p>
                                <p class="text-blue-300 text-sm">${user.email}</p>
                                <p class="text-slate-400 text-xs">ID: ${user.id}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-center py-4 px-6">
                        <span class="px-3 py-1 bg-gradient-to-r ${getPlanGradient(user.plan)} text-white rounded-full text-sm font-medium">
                            ${user.planName}
                        </span>
                    </td>
                    <td class="text-center py-4 px-6">
                        <span class="px-3 py-1 ${getStatusClass(user.status)} text-white rounded-full text-sm font-medium">
                            ${getStatusText(user.status)}
                        </span>
                    </td>
                    <td class="text-center py-4 px-6">
                        <span class="text-white font-medium ${user.daysRemaining < 0 ? 'text-red-400' : user.daysRemaining <= 7 ? 'text-yellow-400' : 'text-green-400'}">
                            ${user.daysRemaining < 0 ? `${Math.abs(user.daysRemaining)} روز گذشته` : `${user.daysRemaining} روز`}
                        </span>
                    </td>
                    <td class="text-center py-4 px-6">
                        <span class="text-blue-200">${user.expiryDate}</span>
                    </td>
                    <td class="text-center py-4 px-6">
                        <span class="text-green-400 font-medium">${formatPrice(user.revenue)} تومان</span>
                    </td>
                    <td class="text-center py-4 px-6">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="viewUserDetails(${user.id})" class="action-btn p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all duration-300" title="مشاهده جزئیات">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                            <button onclick="editSubscription(${user.id})" class="action-btn p-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-all duration-300" title="ویرایش اشتراک">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');

            // Update showing info
            document.getElementById('showingFrom').textContent = startIndex + 1;
            document.getElementById('showingTo').textContent = Math.min(endIndex, filteredUsers.length);
            document.getElementById('totalRecords').textContent = filteredUsers.length;
        }

        function renderPagination() {
            const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
            const container = document.getElementById('paginationContainer');

            let paginationHTML = '';

            // Previous button
            if (currentPage > 1) {
                paginationHTML += `
                    <button onclick="changePage(${currentPage - 1})" class="pagination-btn px-3 py-2 text-blue-200 hover:text-white rounded-lg">
                        قبلی
                    </button>
                `;
            }

            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) {
                    paginationHTML += `
                        <button class="pagination-btn active px-3 py-2 text-white rounded-lg">
                            ${i}
                        </button>
                    `;
                } else if (i <= 3 || i > totalPages - 3 || Math.abs(i - currentPage) <= 1) {
                    paginationHTML += `
                        <button onclick="changePage(${i})" class="pagination-btn px-3 py-2 text-blue-200 hover:text-white rounded-lg">
                            ${i}
                        </button>
                    `;
                } else if (i === 4 && currentPage > 6) {
                    paginationHTML += '<span class="px-3 py-2 text-slate-400">...</span>';
                } else if (i === totalPages - 3 && currentPage < totalPages - 5) {
                    paginationHTML += '<span class="px-3 py-2 text-slate-400">...</span>';
                }
            }

            // Next button
            if (currentPage < totalPages) {
                paginationHTML += `
                    <button onclick="changePage(${currentPage + 1})" class="pagination-btn px-3 py-2 text-blue-200 hover:text-white rounded-lg">
                        بعدی
                    </button>
                `;
            }

            container.innerHTML = paginationHTML;
        }

        function changePage(page) {
            currentPage = page;
            renderUsersTable();
            renderPagination();
        }

        function updateStatistics() {
            const total = usersData.length;
            const active = usersData.filter(u => u.status === 'active').length;
            const warning = usersData.filter(u => u.status === 'warning').length;
            const expired = usersData.filter(u => u.status === 'expired' || u.status === 'suspended').length;

            document.getElementById('totalUsers').textContent = total.toLocaleString('fa-IR');
            document.getElementById('activeSubscriptions').textContent = active.toLocaleString('fa-IR');
            document.getElementById('expiringSubscriptions').textContent = warning.toLocaleString('fa-IR');
            document.getElementById('expiredSubscriptions').textContent = expired.toLocaleString('fa-IR');
        }

        function viewUserDetails(userId) {
            const user = usersData.find(u => u.id === userId);
            if (!user) return;

            const content = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white mb-4">اطلاعات شخصی</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">نام:</span>
                                <span class="text-white">${user.name}</span>
                            </div>
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">ایمیل:</span>
                                <span class="text-white">${user.email}</span>
                            </div>
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">تلفن:</span>
                                <span class="text-white">${user.phone}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white mb-4">اطلاعات اشتراک</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">پلن فعلی:</span>
                                <span class="text-white">${user.planName}</span>
                            </div>
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">وضعیت:</span>
                                <span class="px-2 py-1 ${getStatusClass(user.status)} text-white rounded text-sm">
                                    ${getStatusText(user.status)}
                                </span>
                            </div>
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">روزهای باقی:</span>
                                <span class="text-white">${user.daysRemaining} روز</span>
                            </div>
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">تاریخ انقضا:</span>
                                <span class="text-white">${user.expiryDate}</span>
                            </div>
                            <div class="flex justify-between p-3 bg-slate-800/40 rounded-lg">
                                <span class="text-blue-200">کل درآمد:</span>
                                <span class="text-green-400 font-bold">${formatPrice(user.revenue)} تومان</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('userDetailsContent').innerHTML = content;
            document.getElementById('userDetailsModal').classList.remove('hidden');
        }

        function editSubscription(userId) {
            selectedUserId = userId;
            const user = usersData.find(u => u.id === userId);
            if (!user) return;

            document.getElementById('editPlan').value = user.plan;
            document.getElementById('editStatus').value = user.status;
            document.getElementById('userId').value = userId;
            document.getElementById('editDays').value = '';

            document.getElementById('editSubscriptionModal').classList.remove('hidden');
        }

        function saveSubscriptionChanges() {
            if (!selectedUserId) return;

            const user = usersData.find(u => u.id === selectedUserId);
            if (!user) return;

            const newPlan = document.getElementById('editPlan').value;
            const newStatus = document.getElementById('editStatus').value;
            const additionalDays = parseInt(document.getElementById('editDays').value) || 0;

            // Update user data
            user.plan = newPlan;
            user.planName = getPlanName(newPlan);
            user.status = newStatus;
            user.daysRemaining += additionalDays;

            // Recalculate expiry date if days were added
            if (additionalDays > 0) {
                // This is a simplified calculation - in real app you'd use proper date handling
                user.expiryDate = `${user.expiryDate} + ${additionalDays} روز`;
            }

            closeEditSubscriptionModal();
            renderUsersTable();
            updateStatistics();

            alert(`✅ اشتراک کاربر "${user.name}" با موفقیت به‌روزرسانی شد!`);
        }

        function toggleUserStatus(userId) {
            const user = usersData.find(u => u.id === userId);
            if (!user) return;

            if (user.status === 'suspended') {
                user.status = 'active';
                alert(`✅ کاربر "${user.name}" فعال شد!`);
            } else {
                user.status = 'suspended';
                alert(`⚠️ کاربر "${user.name}" تعلیق شد!`);
            }

            renderUsersTable();
            updateStatistics();
        }

        function closeUserDetailsModal() {
            document.getElementById('userDetailsModal').classList.add('hidden');
        }

        function closeEditSubscriptionModal() {
            document.getElementById('editSubscriptionModal').classList.add('hidden');
            selectedUserId = null;
        }

        function exportData() {
            alert('📊 خروجی Excel\n\nفایل Excel حاوی اطلاعات تمام کاربران و اشتراک‌ها در حال آماده‌سازی است...\n\n📁 فایل شامل:\n• اطلاعات کاربران\n• جزئیات اشتراک‌ها\n• آمار درآمد\n• تاریخچه فعالیت‌ها\n\nدانلود شروع می‌شود...');
        }

        function refreshData() {
            alert('🔄 بروزرسانی داده‌ها\n\nاطلاعات از سرور دریافت شد.\nآخرین تغییرات اعمال شده است.\n\n✅ داده‌ها به‌روزرسانی شدند!');
            renderUsersTable();
            updateStatistics();
        }

        // Helper functions
        function getPlanGradient(plan) {
            const gradients = {
                basic: 'from-blue-500 to-blue-600',
                premium: 'from-purple-500 to-purple-600',
                gold: 'from-yellow-500 to-yellow-600',
                diamond: 'from-pink-500 to-pink-600'
            };
            return gradients[plan] || 'from-gray-500 to-gray-600';
        }

        function getPlanName(plan) {
            const names = {
                basic: 'پایه',
                premium: 'پریمیوم',
                gold: 'طلایی',
                diamond: 'الماسی'
            };
            return names[plan] || 'نامشخص';
        }

        function getStatusClass(status) {
            const classes = {
                active: 'status-active',
                warning: 'status-warning',
                expired: 'status-expired',
                suspended: 'status-suspended'
            };
            return classes[status] || 'bg-gray-500';
        }

        function getStatusText(status) {
            const texts = {
                '1': 'فعال',
                '0': 'منقضی',
            };
            return texts[status] || 'نامشخص';
        }

        function getInitials(name) {
            return name.split(' ').map(word => word.charAt(0)).join('');
        }

        function formatPrice(price) {
            return price.toLocaleString('fa-IR');
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function () {
            initializePage();
        });

        // Close modals when clicking outside
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('modal')) {
                closeUserDetailsModal();
                closeEditSubscriptionModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeUserDetailsModal();
                closeEditSubscriptionModal();
            }
        });
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'98138a8887a59f72',t:'MTc1ODIyNjc5Ny4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>
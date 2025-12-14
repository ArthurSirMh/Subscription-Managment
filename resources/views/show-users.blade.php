<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت کاربران</title>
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

        .user-card {
            transition: all 0.3s ease;
        }

        .user-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.3);
        }

        .action-btn {
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: scale(1.05);
        }

        .status-active {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .status-inactive {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .status-expired {
            background: linear-gradient(135deg, #f59e0b, #d97706);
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

        .search-input {
            transition: all 0.3s ease;
        }

        .search-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .custom-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: left 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-left: 2.5rem;
            appearance: none;
            transition: all 0.3s ease;
        }

        .custom-select:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%233b82f6' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        }

        .search-btn {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }

        .search-btn:active {
            transform: translateY(0);
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="gradient-bg min-h-screen p-4">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto relative z-10">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div
                        class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center ml-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white">مدیریت کاربران</h1>
                        <p class="text-blue-200">مشاهده و مدیریت تمام کاربران سیستم</p>
                    </div>
                </div>
                <button
                    class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg transition-all duration-300">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <a href="{{ route("main") }}"> بازگشت</a> </button>
            </div>

            <!-- Search and Filter -->
            <form action="{{ route("show.users") }}">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 flex gap-3">
                        <input type="text" name="search" id="searchInput" placeholder="ایمیل..."
                            class="search-input flex-1 px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none"
                            onkeypress="handleSearchKeyPress(event)">
                        <button type="submit"
                            class="search-btn px-6 py-3 text-white rounded-xl font-medium flex items-center gap-2 whitespace-nowrap">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            جستجو
                        </button>
            </form>
            <a href="{{ route("add.user") }}"
                class="search-btn px-6 py-3 text-white rounded-xl font-medium flex items-center gap-2 whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9a3 3 0 11-6 0 3 3 0 016 0zM6 20v-2a4 4 0 014-4h0a4 4 0 014 4v2M20 12h-2m-2 0h-2" />
                </svg>
                افزودن کاربر
            </a>
        </div>
    </div>
    </div>

    <!-- Users Grid -->
    <div id="usersContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Users will be populated here -->
    </div>

    <!-- Empty State -->
    <div id="emptyState" class="hidden glass-effect rounded-2xl p-12 text-center shadow-2xl">
        <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <h3 class="text-xl font-bold text-white mb-2">کاربری یافت نشد</h3>
        <p class="text-slate-400">جستجوی خود را تغییر دهید یا فیلتر را حذف کنید</p>
    </div>
    </div>

    <!-- Add Plan Modal -->
    <div id="addPlanModal" class="hidden fixed inset-0 bg-black/50 modal flex items-center justify-center p-4 z-50">
        <div class="glass-effect rounded-2xl p-6 w-full max-w-md">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white">افزودن پلن اشتراک</h3>
                <button onclick="closeAddPlanModal()" class="text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="mb-4">
                <p class="text-blue-200 mb-2">کاربر: <span id="selectedUserName" class="font-bold text-white"></span>
                </p>
            </div>
            <form action="{{ route("create.order") }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" id="userId">
                <div class="mb-6">
                    <label class="block text-blue-200 text-sm font-medium mb-3">انتخاب پلن اشتراک</label>
                    <select name="subscription_id" id="planSelect"
                        class="custom-select w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none">
                        <option value="">انتخاب کنید...</option>
                        @foreach ($subscriptions as $subscription)
                            <option value={{ $subscription->id }}>{{ $subscription->name }} {{ $subscription->day_time }} {{ $subscription->price }} </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-medium hover:from-green-600 hover:to-green-700 transition-all duration-300">
                        تأیید و افزودن
                    </button>
            </form>
            <button type="button" onclick="closeAddPlanModal()"
                class="flex-1 px-4 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-xl font-medium transition-all duration-300">
                انصراف
            </button>
        </div>
    </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="hidden fixed inset-0 bg-black/50 modal flex items-center justify-center p-4 z-50">
        <div class="glass-effect rounded-2xl p-6 w-full max-w-md">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white">ویرایش اطلاعات کاربر</h3>
                <button onclick="closeEditUserModal()" class="text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <form action="{{ route("edit.user") }}" method="POST">
                    @csrf
                    <div>
                        <input type="hidden" name="user_id" id="editUserId">
                        <label class="block text-blue-200 text-sm font-medium mb-2">نام و نام خانوادگی</label>
                        <input name="name" type="text" id="editUserName"
                            class="w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">ایمیل</label>
                        <input name="email" type="email" id="editUserEmail"
                            class="w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">شماره تلفن</label>
                        <input name="phone" type="tel" id="editUserPhone"
                            class="w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none">
                    </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit"
                    class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-medium hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                    ذخیره تغییرات
                </button>
                </form>
                <button type="button" onclick="closeEditUserModal()"
                    class="flex-1 px-4 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-xl font-medium transition-all duration-300">
                    انصراف
                </button>
            </div>
        </div>
    </div>

    <script>
        const users = @json($users);
        let filteredUsers = [...users];
        let selectedUserId = null;
        console.log(users)
        function renderUsers() {
            const container = document.getElementById('usersContainer');
            const emptyState = document.getElementById('emptyState');

            if (filteredUsers.length === 0) {
                container.classList.add('hidden');
                emptyState.classList.remove('hidden');
                return;
            }

            container.classList.remove('hidden');
            emptyState.classList.add('hidden');

            container.innerHTML = filteredUsers.map(user => `
                <div class="user-card glass-effect rounded-2xl p-6 shadow-2xl">
                    <input type="hidden" name"id" value=${user.id}>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center ml-3">
                                <span class="text-white font-bold text-lg">${user.name.charAt(0)}</span>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">${user.name}</h3>
                                <p class="text-blue-200 text-sm">${user.email}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-blue-200 text-sm">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            ${user.phone}
                        </div>
                    </div>      
                    <div class="flex gap-2">
                        <button onclick="openAddPlanModal(${user.id})" class="action-btn flex-1 px-3 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg text-sm font-medium hover:from-green-600 hover:to-green-700 transition-all duration-300">
                            <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            افزودن پلن
                        </button>
                        <button onclick="openEditUserModal(${user.id})" class="action-btn px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-sm font-medium hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <form action="/users/delete-user/${user.id}" method="POST" onsubmit="return confirm('آیا حذف شود؟');">
                        @csrf
                        <button type="submit" class="action-btn px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                        </form>
                    </div>
            </div>
            `).join('');
        }

        function getStatusClass(status) {
            switch (status) {
                case 'active': return 'status-active';
                case 'inactive': return 'status-inactive';
                case 'expired': return 'status-expired';
                default: return 'status-inactive';
            }
        }

        function searchUsers() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;

            filteredUsers = users.filter(user => {
                const matchesSearch = user.name.toLowerCase().includes(searchTerm) ||
                    user.email.toLowerCase().includes(searchTerm) ||
                    user.phone.includes(searchTerm);
                const matchesStatus = !statusFilter || user.status === statusFilter;

                return matchesSearch && matchesStatus;
            });

            renderUsers();
        }

        function performSearch() {
            const searchInput = document.getElementById('searchInput');
            const searchTerm = searchInput.value.trim();

            if (searchTerm === '') {
                alert('لطفاً متن جستجو را وارد کنید');
                searchInput.focus();
                return;
            }

            // Add visual feedback
            const searchBtn = document.querySelector('.search-btn');
            searchBtn.innerHTML = `
                <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                در حال جستجو...
            `;

            setTimeout(() => {
                searchUsers();
                searchBtn.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    جستجو
                `;

                if (filteredUsers.length > 0) {
                    alert(`${filteredUsers.length} کاربر یافت شد! 🔍`);
                }
            }, 500);
        }

        function handleSearchKeyPress(event) {
            if (event.key === 'Enter') {
                performSearch();
            }
        }

        function filterUsers() {
            searchUsers();
        }

        function openAddPlanModal(userId) {
            selectedUserId = userId;
            const user = users.find(u => u.id === userId);
            document.getElementById('selectedUserName').textContent = user.name;
            document.getElementById('userId').value = userId
            document.getElementById('addPlanModal').classList.remove('hidden');
        }

        function closeAddPlanModal() {
            document.getElementById('addPlanModal').classList.add('hidden');
            document.getElementById('planSelect').value = '';
            selectedUserId = null;
        }

        function openEditUserModal(userId) {
            selectedUserId = userId;
            const user = users.find(u => u.id === userId);

            document.getElementById('editUserName').value = user.name;
            document.getElementById('editUserId').value = userId
            document.getElementById('editUserEmail').value = user.email;
            document.getElementById('editUserPhone').value = user.phone;
            document.getElementById('editUserModal').classList.remove('hidden');
        }

        function closeEditUserModal() {
            document.getElementById('editUserModal').classList.add('hidden');
            selectedUserId = null;
        }

        function confirmEditUser() {
            const name = document.getElementById('editUserName').value;
            const email = document.getElementById('editUserEmail').value;
            const phone = document.getElementById('editUserPhone').value;

            if (!name || !email || !phone) {
                alert('لطفاً همه فیلدها را پر کنید');
                return;
            }

            const user = users.find(u => u.id === selectedUserId);
            user.name = name;
            user.email = email;
            user.phone = phone;

            alert(`اطلاعات ${user.name} با موفقیت به‌روزرسانی شد! ✅`);

            closeEditUserModal();
            searchUsers(); // Refresh the display
        }

        function deleteUser(userId) {
            const user = users.find(u => u.id === userId);

            if (confirm(`آیا مطمئن هستید که می‌خواهید کاربر "${user.name}" را حذف کنید؟\n\nاین عمل قابل بازگشت نیست!`)) {
                users = users.filter(u => u.id !== userId);
                alert(`کاربر ${user.name} با موفقیت حذف شد! 🗑️`);
                searchUsers(); // Refresh the display
            }
        }
        // Initialize page
        document.addEventListener('DOMContentLoaded', function () {
            renderUsers();
        });

        // Close modals when clicking outside
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('modal')) {
                closeAddPlanModal();
                closeEditUserModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAddPlanModal();
                closeEditUserModal();
            }
        });
    </script>

</html>
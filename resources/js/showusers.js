let users = [
    {
        id: 1,
        name: "علی احمدی",
        email: "ali@example.com",
        phone: "09123456789",
        status: "active",
        plan: "پلن پریمیوم",
        expiry: "۱۴۰۳/۰۶/۱۵",
    },
    {
        id: 2,
        name: "سارا محمدی",
        email: "sara@example.com",
        phone: "09987654321",
        status: "inactive",
        plan: "بدون اشتراک",
        expiry: "-",
    },
    {
        id: 3,
        name: "حسین رضایی",
        email: "hossein@example.com",
        phone: "09111222333",
        status: "expired",
        plan: "پلن پایه",
        expiry: "۱۴۰۳/۰۳/۱۰",
    },
    {
        id: 4,
        name: "فاطمه کریمی",
        email: "fateme@example.com",
        phone: "09444555666",
        status: "active",
        plan: "پلن طلایی",
        expiry: "۱۴۰۳/۰۸/۲۰",
    },
    {
        id: 5,
        name: "محمد نوری",
        email: "mohammad@example.com",
        phone: "09777888999",
        status: "active",
        plan: "پلن الماسی",
        expiry: "۱۴۰۴/۰۲/۰۵",
    },
    {
        id: 6,
        name: "زهرا حسینی",
        email: "zahra@example.com",
        phone: "09333444555",
        status: "inactive",
        plan: "بدون اشتراک",
        expiry: "-",
    },
];

let filteredUsers = [...users];
let selectedUserId = null;

function renderUsers() {
    const container = document.getElementById("usersContainer");
    const emptyState = document.getElementById("emptyState");

    if (filteredUsers.length === 0) {
        container.classList.add("hidden");
        emptyState.classList.remove("hidden");
        return;
    }

    container.classList.remove("hidden");
    emptyState.classList.add("hidden");

    container.innerHTML = filteredUsers
        .map(
            (user) => `
                <div class="user-card glass-effect rounded-2xl p-6 shadow-2xl">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center ml-3">
                                <span class="text-white font-bold text-lg">${user.name.charAt(
                                    0
                                )}</span>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">${
                                    user.name
                                }</h3>
                                <p class="text-blue-200 text-sm">${
                                    user.email
                                }</p>
                            </div>
                        </div>
                        <div class="status-badge px-3 py-1 rounded-full text-xs font-medium text-white ${getStatusClass(
                            user.status
                        )}">
                            ${getStatusText(user.status)}
                        </div>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-blue-200 text-sm">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            ${user.phone}
                        </div>
                        <div class="flex items-center text-blue-200 text-sm">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            ${user.plan}
                        </div>
                        ${
                            user.expiry !== "-"
                                ? `
                        <div class="flex items-center text-blue-200 text-sm">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            انقضا: ${user.expiry}
                        </div>
                        `
                                : ""
                        }
                    </div>
                    
                    <div class="flex gap-2">
                        <button onclick="openAddPlanModal(${
                            user.id
                        })" class="action-btn flex-1 px-3 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg text-sm font-medium hover:from-green-600 hover:to-green-700 transition-all duration-300">
                            <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            افزودن پلن
                        </button>
                        <button onclick="openEditUserModal(${
                            user.id
                        })" class="action-btn px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-sm font-medium hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteUser(${
                            user.id
                        })" class="action-btn px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `
        )
        .join("");
}

function getStatusClass(status) {
    switch (status) {
        case "active":
            return "status-active";
        case "inactive":
            return "status-inactive";
        case "expired":
            return "status-expired";
        default:
            return "status-inactive";
    }
}

function getStatusText(status) {
    switch (status) {
        case "active":
            return "فعال";
        case "inactive":
            return "غیرفعال";
        case "expired":
            return "منقضی";
        default:
            return "نامشخص";
    }
}

function searchUsers() {
    const searchTerm = document
        .getElementById("searchInput")
        .value.toLowerCase();
    const statusFilter = document.getElementById("statusFilter").value;

    filteredUsers = users.filter((user) => {
        const matchesSearch =
            user.name.toLowerCase().includes(searchTerm) ||
            user.email.toLowerCase().includes(searchTerm) ||
            user.phone.includes(searchTerm);
        const matchesStatus = !statusFilter || user.status === statusFilter;

        return matchesSearch && matchesStatus;
    });

    renderUsers();
}

function performSearch() {
    const searchInput = document.getElementById("searchInput");
    const searchTerm = searchInput.value.trim();

    if (searchTerm === "") {
        alert("لطفاً متن جستجو را وارد کنید");
        searchInput.focus();
        return;
    }

    // Add visual feedback
    const searchBtn = document.querySelector(".search-btn");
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
    if (event.key === "Enter") {
        performSearch();
    }
}

function filterUsers() {
    searchUsers();
}

function openAddPlanModal(userId) {
    selectedUserId = userId;
    const user = users.find((u) => u.id === userId);
    document.getElementById("selectedUserName").textContent = user.name;
    document.getElementById("addPlanModal").classList.remove("hidden");
}

function closeAddPlanModal() {
    document.getElementById("addPlanModal").classList.add("hidden");
    document.getElementById("planSelect").value = "";
    selectedUserId = null;
}

function confirmAddPlan() {
    const planValue = document.getElementById("planSelect").value;
    if (!planValue) {
        alert("لطفاً یک پلن انتخاب کنید");
        return;
    }

    const user = users.find((u) => u.id === selectedUserId);
    const planNames = {
        basic: "پلن پایه",
        premium: "پلن پریمیوم",
        gold: "پلن طلایی",
        diamond: "پلن الماسی",
    };

    user.plan = planNames[planValue];
    user.status = "active";
    user.expiry = "۱۴۰۳/۰۹/۱۵"; // Sample expiry date

    alert(
        `پلن ${planNames[planValue]} با موفقیت برای ${user.name} فعال شد! 🎉`
    );

    closeAddPlanModal();
    searchUsers(); // Refresh the display
}

function openEditUserModal(userId) {
    selectedUserId = userId;
    const user = users.find((u) => u.id === userId);

    document.getElementById("editUserName").value = user.name;
    document.getElementById("editUserEmail").value = user.email;
    document.getElementById("editUserPhone").value = user.phone;
    document.getElementById("editUserModal").classList.remove("hidden");
}

function closeEditUserModal() {
    document.getElementById("editUserModal").classList.add("hidden");
    selectedUserId = null;
}

function confirmEditUser() {
    const name = document.getElementById("editUserName").value;
    const email = document.getElementById("editUserEmail").value;
    const phone = document.getElementById("editUserPhone").value;

    if (!name || !email || !phone) {
        alert("لطفاً همه فیلدها را پر کنید");
        return;
    }

    const user = users.find((u) => u.id === selectedUserId);
    user.name = name;
    user.email = email;
    user.phone = phone;

    alert(`اطلاعات ${user.name} با موفقیت به‌روزرسانی شد! ✅`);

    closeEditUserModal();
    searchUsers(); // Refresh the display
}

function deleteUser(userId) {
    const user = users.find((u) => u.id === userId);

    if (
        confirm(
            `آیا مطمئن هستید که می‌خواهید کاربر "${user.name}" را حذف کنید؟\n\nاین عمل قابل بازگشت نیست!`
        )
    ) {
        users = users.filter((u) => u.id !== userId);
        alert(`کاربر ${user.name} با موفقیت حذف شد! 🗑️`);
        searchUsers(); // Refresh the display
    }
}

function goBack() {
    if (confirm("آیا مطمئن هستید که می‌خواهید به داشبورد بازگردید؟")) {
        alert("در حال بازگشت به داشبورد...");
        // window.history.back();
    }
}

// Initialize page
document.addEventListener("DOMContentLoaded", function () {
    renderUsers();
});

// Close modals when clicking outside
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("modal")) {
        closeAddPlanModal();
        closeEditUserModal();
    }
});

// Keyboard shortcuts
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        closeAddPlanModal();
        closeEditUserModal();
    }
});
(function () {
    function c() {
        var b = a.contentDocument || a.contentWindow.document;
        if (b) {
            var d = b.createElement("script");
            d.innerHTML =
                "window.__CF$cv$params={r:'981309f985e50ba4',t:'MTc1ODIyMTUzMS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
            b.getElementsByTagName("head")[0].appendChild(d);
        }
    }
    if (document.body) {
        var a = document.createElement("iframe");
        a.height = 1;
        a.width = 1;
        a.style.position = "absolute";
        a.style.top = 0;
        a.style.left = 0;
        a.style.border = "none";
        a.style.visibility = "hidden";
        document.body.appendChild(a);
        if ("loading" !== document.readyState) c();
        else if (window.addEventListener)
            document.addEventListener("DOMContentLoaded", c);
        else {
            var e = document.onreadystatechange || function () {};
            document.onreadystatechange = function (b) {
                e(b);
                "loading" !== document.readyState &&
                    ((document.onreadystatechange = e), c());
            };
        }
    }
})();

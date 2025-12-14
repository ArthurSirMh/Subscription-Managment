<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت پلن‌های اشتراک</title>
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

        .plan-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.4);
        }

        .plan-card.popular {
            border: 2px solid #f59e0b;
            box-shadow: 0 0 30px rgba(245, 158, 11, 0.3);
        }

        .plan-card.popular::before {
            content: 'محبوب‌ترین';
            position: absolute;
            top: 15px;
            left: -25px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 5px 30px;
            font-size: 12px;
            font-weight: bold;
            transform: rotate(-45deg);
            z-index: 10;
        }

        .action-btn {
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: scale(1.05);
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

        .feature-item {
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            background: rgba(59, 130, 246, 0.1);
            border-radius: 8px;
            padding: 8px;
            margin: -8px;
        }

        .price-animation {
            animation: priceGlow 2s ease-in-out infinite alternate;
        }

        @keyframes priceGlow {
            from {
                text-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
            }

            to {
                text-shadow: 0 0 20px rgba(59, 130, 246, 0.8);
            }
        }

        .stats-card {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 197, 253, 0.05));
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
    </style>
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
                        class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center ml-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white">مدیریت پلن‌های اشتراک</h1>
                        <p class="text-blue-200">مشاهده و مدیریت تمام پلن‌های اشتراک سیستم</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button onclick="openAddPlanModal()"
                        class="px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        افزودن پلن جدید
                    </button>
                    <button
                        class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg transition-all duration-300">
                        <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <a href="{{ route("main") }}"> بازگشت </a> </button>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="stats-card glass-effect rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-200 text-sm">کل پلن‌ها</p>
                        <p class="text-2xl font-bold text-white" id="totalPlans">4</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="stats-card glass-effect rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-200 text-sm">پلن‌های فعال</p>
                        <p class="text-2xl font-bold text-green-400" id="activePlans">4</p>
                    </div>
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="stats-card glass-effect rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-200 text-sm">اشتراک‌های فعال</p>
                        <p class="text-2xl font-bold text-purple-400">{{ $total_user_active_subscription }}</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plans Grid -->
        <div id="plansContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Plans will be populated here -->
        </div>
    </div>

    <!-- Add/Edit Plan Modal -->
    <form action="{{ route("add.plan") }}" method="POST">
        @csrf
        <div id="planModal" class="hidden fixed inset-0 bg-black/50 modal flex items-center justify-center p-4 z-50">
            <div class="glass-effect rounded-2xl p-6 w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h3 id="modalTitle" class="text-xl font-bold text-white"> افزودن پلن جدید</h3>
                    <button onclick="closePlanModal()" class="text-slate-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-4">
                    <input name="id" id="id" type="hidden">
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">نام پلن</label>
                        <input type="text" name="name" id="planName"
                            class="w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none"
                            placeholder="مثال: پلن پریمیوم">
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">قیمت (تومان)</label>
                        <input type="number" name="price" id="planPrice"
                            class="w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none"
                            placeholder="۷۹۰۰۰">
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">مدت زمان (روز)</label>
                        <input type="number" name="day_time" id="planDuration"
                            class="w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none"
                            placeholder="۹۰">
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-2">توضیحات</label>
                        <textarea id="planDescription" name="description" rows="3"
                            class="w-full px-4 py-3 bg-slate-800/60 border border-slate-600 rounded-xl text-white focus:border-blue-500 focus:outline-none resize-none"
                            placeholder="توضیحات پلن..."></textarea>
                    </div>
                    <div>
                        <label class="block text-blue-200 text-sm font-medium mb-3">ویژگی‌ها</label>
                        <div id="featuresContainer" class="space-y-2">
                            <div class="flex gap-2">
                                <input type="text"
                                    class="feature-input flex-1 px-3 py-2 bg-slate-800/60 border border-slate-600 rounded-lg text-white text-sm focus:border-blue-500 focus:outline-none"
                                    placeholder="ویژگی جدید...">
                                <button onclick="addFeature()"
                                    class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
    </form>
    <div id="featuresList" class="mt-3 space-y-1">
        <!-- Features will be added here -->
    </div>
    </div>
    <div class="flex items-center gap-3">
        <input type="checkbox" id="planPopular"
            class="w-4 h-4 text-blue-600 bg-slate-800 border-slate-600 rounded focus:ring-blue-500">
        <label for="planPopular" class="text-blue-200 text-sm">پلن محبوب</label>
    </div>
    </div>

    <div class="flex gap-3 mt-6">
        <button onclick="savePlan()"
            class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-medium hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
            ذخیره پلن
        </button>
        <button onclick="closePlanModal()"
            class="flex-1 px-4 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-xl font-medium transition-all duration-300">
            انصراف
        </button>
    </div>
    </div>
    </div>

    <script>
        const sub = @json($subscriptions);
        let plans = sub;
        let editingPlanId = null;
        let currentFeatures = [];

        function renderPlans() {
            const container = document.getElementById('plansContainer');

            container.innerHTML = plans.map(plan => `
                <div class="plan-card glass-effect rounded-2xl p-6 shadow-2xl ${plan.popular ? 'popular' : ''}">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-r ${getPlanGradient(plan.id)} rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                ${getPlanIcon(plan.id)}
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">${plan.name}</h3>
                        <p class="text-blue-200 text-sm mb-4">${plan.description}</p>
                        <div class="price-animation">

                            <span class="text-3xl font-bold text-white">${formatPrice(plan.price)}</span>
                            <span class="text-blue-200 text-sm">تومان</span>
                        </div>
                        <p class="text-blue-300 text-sm mt-1">${plan.duration} روز</p>
                    </div>
                    
                    <div class="space-y-3 mb-6">
                        ${plan.features.map(feature => `
                            <div class="feature-item flex items-center text-blue-200 text-sm">
                                <svg class="w-4 h-4 text-green-400 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                ${feature}
                            </div>
                        `).join('')}
                    </div>
                                        
                    <div class="flex gap-2">
                        <button onclick="editPlan(${plan.id})" class="action-btn flex-1 px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-sm font-medium hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                            <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            ویرایش
                        </button>
                    <form action="/subscription/edit-status/${plan.id}" method="POST">
                        @csrf
                            <button name="status" value=${plan.active}  class="action-btn px-3 py-2 ${plan.active ? 'bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700' : 'bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700'} text-white rounded-lg text-sm font-medium transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                ${plan.active ?
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
                    :
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h8m-9-4h10a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2z"></path>'
                }
                            </button >
                    </form >
            <form action="/subscription/delete/${plan.id}" method="POST" onsubmit="return confirm('آیا حذف شود؟');">
                @csrf
                <button type="submit" class="action-btn px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg text-sm font-medium hover:from-red-600 hover:to-red-700 transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </form>
                    </div >
                </div >
            `).join('');

            updateStats();
        }

        function getPlanGradient(id) {
            const gradients = [
                'from-blue-500 to-blue-600',
                'from-purple-500 to-purple-600',
                'from-yellow-500 to-yellow-600',
                'from-pink-500 to-pink-600'
            ];
            return gradients[(id - 1) % gradients.length];
        }

        function getPlanIcon(id) {
            const icons = [
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>',
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>',
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>',
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>'
            ];
            return icons[(id - 1) % icons.length];
        }

        function formatPrice(price) {
            return price.toLocaleString('fa-IR');
        }

        function updateStats() {
            document.getElementById('totalPlans').textContent = plans.length;
            document.getElementById('activePlans').textContent = plans.filter(p => p.active).length;
        }

        function openAddPlanModal() {
            editingPlanId = null;
            currentFeatures = [];
            document.getElementById('modalTitle').textContent = 'افزودن پلن جدید';
            clearModalForm();
            document.getElementById('planModal').classList.remove('hidden');
        }

        function editPlan(planId) {
            editingPlanId = planId;
            const plan = plans.find(p => p.id === planId);
            currentFeatures = [...plan.features];

            document.getElementById('modalTitle').textContent = 'ویرایش پلن';
            document.getElementById('planName').value = plan.name;
            document.getElementById('planPrice').value = plan.price;
            document.getElementById('planDuration').value = plan.duration;
            document.getElementById('planDescription').value = plan.description;
            document.getElementById('planPopular').checked = plan.popular;
            document.getElementById('id').value = plan.id;
            renderFeaturesList();
            document.getElementById('planModal').classList.remove('hidden');
        }

        function closePlanModal() {
            document.getElementById('planModal').classList.add('hidden');
            clearModalForm();
        }

        function clearModalForm() {
            document.getElementById('planName').value = '';
            document.getElementById('planPrice').value = '';
            document.getElementById('planDuration').value = '';
            document.getElementById('planDescription').value = '';
            document.getElementById('planPopular').checked = false;
            document.querySelector('.feature-input').value = '';
            currentFeatures = [];
            renderFeaturesList();
        }

        function addFeature() {
            const input = document.querySelector('.feature-input');
            const feature = input.value.trim();

            if (feature && !currentFeatures.includes(feature)) {
                currentFeatures.push(feature);
                input.value = '';
                renderFeaturesList();
            }
        }

        function removeFeature(index) {
            currentFeatures.splice(index, 1);
            renderFeaturesList();
        }

        function renderFeaturesList() {
            const container = document.getElementById('featuresList');
            container.innerHTML = currentFeatures.map((feature, index) => `
            < div class="flex items-center justify-between bg-slate-800/40 rounded-lg p-2" >
                    <span class="text-blue-200 text-sm">${feature}</span>
                    <button onclick="removeFeature(${index})" class="text-red-400 hover:text-red-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div >
            `).join('');
        }

        function savePlan() {
            const name = document.getElementById('planName').value.trim();
            const price = parseInt(document.getElementById('planPrice').value);
            const duration = parseInt(document.getElementById('planDuration').value);
            const description = document.getElementById('planDescription').value.trim();
            const popular = document.getElementById('planPopular').checked;

            if (!name || !price || !duration || !description || currentFeatures.length === 0) {
                alert('لطفاً همه فیلدها را پر کنید و حداقل یک ویژگی اضافه کنید');
                return;
            }

            const planData = {
                name,
                price,
                duration,
                description,
                features: [...currentFeatures],
                popular,
                active: true,
                subscribers: 0
            };

            if (editingPlanId) {
                const planIndex = plans.findIndex(p => p.id === editingPlanId);
                plans[planIndex] = { ...plans[planIndex], ...planData };
                alert(`پلن "${name}" با موفقیت به‌روزرسانی شد! ✅`);
            } else {
                const newId = Math.max(...plans.map(p => p.id)) + 1;
                plans.push({ id: newId, ...planData });
                alert(`پلن "${name}" با موفقیت اضافه شد! 🎉`);
            }

            closePlanModal();
            renderPlans();
        }

        function togglePlanStatus(planId) {
            const plan = plans.find(p => p.id === planId);
            plan.active = !plan.active;

            const status = plan.active ? 'فعال' : 'غیرفعال';
            alert(`پلن "${plan.name}" ${status} شد! ${plan.active ? '✅' : '⏸️'} `);

            renderPlans();
        }

        function deletePlan(planId) {
            const plan = plans.find(p => p.id === planId);

            if (confirm(`آیا مطمئن هستید که می‌خواهید پلن "${plan.name}" را حذف کنید؟\n\nاین عمل قابل بازگشت نیست!`)) {
                plans = plans.filter(p => p.id !== planId);
                alert(`پلن "${plan.name}" با موفقیت حذف شد! 🗑️`);
                renderPlans();
            }
        }

        function goBack() {
            if (confirm('آیا مطمئن هستید که می‌خواهید به داشبورد بازگردید؟')) {
                alert('در حال بازگشت به داشبورد...');
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function () {
            renderPlans();
        });

        // Close modal when clicking outside
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('modal')) {
                closePlanModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closePlanModal();
            }
        });

        // Add feature on Enter key
        document.addEventListener('keydown', function (e) {
            if (e.target.classList.contains('feature-input') && e.key === 'Enter') {
                addFeature();
            }
        });
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'98132b34f0e9f5ef',t:'MTc1ODIyMjg5Mi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>
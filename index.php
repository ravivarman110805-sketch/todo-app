<?php // TodoFlow v1.1 - User Profile Update
require_once __DIR__ . '/config/session.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — Smart Task Manager</title>
    <meta name="description" content="A beautiful, feature-rich todo app to manage tasks, priorities, and categories.">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81' },
                        surface: { 800:'#1e1f2e',850:'#181926',900:'#13141f',950:'#0d0e17' }
                    },
                    fontFamily: { sans: ['Inter','system-ui','sans-serif'] },
                    animation: {
                        'slide-in': 'slideIn 0.3s ease-out',
                        'fade-in': 'fadeIn 0.2s ease-out',
                        'bounce-in': 'bounceIn 0.4s cubic-bezier(0.68,-0.55,0.27,1.55)',
                        'shimmer': 'shimmer 2s infinite linear',
                    },
                    keyframes: {
                        slideIn: { '0%':'translateX(-20px);opacity:0', '100%':'translateX(0);opacity:1' },
                        fadeIn: { '0%':'opacity:0;transform:translateY(8px)', '100%':'opacity:1;transform:translateY(0)' },
                        bounceIn: { '0%':'scale(0.8);opacity:0', '100%':'scale(1);opacity:1' },
                        shimmer: { '0%':'background-position:-200% 0', '100%':'background-position:200% 0' },
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #0d0e17; }
        .glass { background: rgba(255,255,255,0.04); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.08); }
        .glass-light { background: rgba(255,255,255,0.85); backdrop-filter: blur(20px); border: 1px solid rgba(0,0,0,0.08); }
        .gradient-text { background: linear-gradient(135deg, #818cf8, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .glow { box-shadow: 0 0 30px rgba(99,102,241,0.15); }
        .glow-sm { box-shadow: 0 0 15px rgba(99,102,241,0.1); }
        .progress-bar { background: linear-gradient(90deg, #6366f1, #a855f7, #ec4899); background-size: 200% 100%; animation: shimmer 3s infinite linear; }
        /* Notification Panel */
        @keyframes slideDown { from{opacity:0;transform:translateY(-10px) scale(0.97)} to{opacity:1;transform:translateY(0) scale(1)} }
        .notif-panel { animation: slideDown 0.25s cubic-bezier(0.16,1,0.3,1); transform-origin: top right; }
        @keyframes bellRing { 0%,100%{transform:rotate(0)} 15%{transform:rotate(18deg)} 30%{transform:rotate(-14deg)} 45%{transform:rotate(10deg)} 60%{transform:rotate(-6deg)} 75%{transform:rotate(3deg)} }
        .bell-ring { animation: bellRing 0.7s ease; }
        .notif-item { transition: all 0.2s ease; border-left: 3px solid transparent; }
        .notif-item:hover { background: rgba(255,255,255,0.05); }
        .notif-item.overdue { border-left-color: #ef4444; }
        .notif-item.due-today { border-left-color: #f59e0b; }
        .notif-item.due-soon { border-left-color: #6366f1; }
        .notif-badge { position:absolute; top:-4px; right:-4px; min-width:18px; height:18px; border-radius:9px; font-size:10px; font-weight:700; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#ef4444,#dc2626); border:2px solid #0d0e17; padding:0 4px; }
        @keyframes badgePop { 0%{transform:scale(0)} 60%{transform:scale(1.3)} 100%{transform:scale(1)} }
        .badge-pop { animation: badgePop 0.35s cubic-bezier(.68,-.55,.27,1.55); }
        @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
        @keyframes slideIn { from{opacity:0;transform:translateX(-16px)} to{opacity:1;transform:translateX(0)} }
        @keyframes fadeUp { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
        @keyframes pop { 0%{transform:scale(0.9);opacity:0} 60%{transform:scale(1.05)} 100%{transform:scale(1);opacity:1} }
        .animate-slide-in { animation: slideIn 0.3s ease-out; }
        .animate-fade-up { animation: fadeUp 0.3s ease-out; }
        .animate-pop { animation: pop 0.35s cubic-bezier(.68,-.55,.27,1.55); }
        .todo-card { transition: all 0.25s ease; }
        .todo-card:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(99,102,241,0.15); }
        .todo-card.completed-card { opacity: 0.6; }
        .priority-badge-high { background: linear-gradient(135deg, #ef444480, #dc262680); border: 1px solid #ef444460; }
        .priority-badge-medium { background: linear-gradient(135deg, #f59e0b80, #d9770680); border: 1px solid #f59e0b60; }
        .priority-badge-low { background: linear-gradient(135deg, #10b98180, #05966980); border: 1px solid #10b98160; }
        .sidebar-item { transition: all 0.2s ease; }
        .sidebar-item:hover { padding-left: 1rem; background: rgba(99,102,241,0.1); }
        .sidebar-item.active { background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(168,85,247,0.1)); border-left: 3px solid #6366f1; padding-left: calc(0.75rem - 3px); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.3); border-radius: 3px; }
        .checkbox-custom { appearance: none; width: 20px; height: 20px; border: 2px solid #4f46e5; border-radius: 50%; cursor: pointer; transition: all 0.25s ease; flex-shrink: 0; }
        .checkbox-custom:checked { background: linear-gradient(135deg, #6366f1, #a855f7); border-color: transparent; box-shadow: 0 0 10px rgba(99,102,241,0.4); }
        .checkbox-custom:checked::after { content: '✓'; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: bold; height: 100%; }
        .modal-overlay { backdrop-filter: blur(8px); background: rgba(0,0,0,0.7); }
        input[type=date]::-webkit-calendar-picker-indicator { filter: invert(1); }
        .search-glow:focus { box-shadow: 0 0 0 3px rgba(99,102,241,0.25); }
        select option { background: #1e1f2e; color: white; }
        .tooltip { position: relative; }
        .tooltip:hover::after { content: attr(data-tip); position: absolute; bottom: 120%; left: 50%; transform: translateX(-50%); background: #1e1f2e; color: #a5b4fc; padding: 4px 8px; border-radius: 6px; font-size: 12px; white-space: nowrap; pointer-events: none; z-index: 50; border: 1px solid rgba(99,102,241,0.3); }
        .light-mode body { background: #f1f5f9; }
        .tag-chip { display: inline-flex; align-items: center; gap: 4px; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; letter-spacing: 0.03em; }
        @media (max-width: 768px) { .sidebar { transform: translateX(-100%); position: fixed; z-index: 50; height: 100vh; transition: transform 0.3s ease; } .sidebar.open { transform: translateX(0); } }
    </style>
</head>
<body class="min-h-screen text-slate-100">

<!-- Mobile Overlay -->
<div id="mobileOverlay" class="fixed inset-0 bg-black/60 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

<!-- Layout -->
<div class="flex h-screen overflow-hidden">

    <!-- ===== SIDEBAR ===== -->
    <aside id="sidebar" class="sidebar glass w-72 flex-shrink-0 flex flex-col p-6 overflow-y-auto custom-scrollbar" style="border-right: 1px solid rgba(255,255,255,0.06); background: rgba(13,14,23,0.95);">
        <!-- Logo -->
        <div class="flex items-center gap-3 mb-8">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #6366f1, #a855f7)">
                <i class="fa-solid fa-check-double text-white text-sm"></i>
            </div>
            <div>
                <h1 class="font-bold text-lg tracking-tight gradient-text">TodoFlow</h1>
                <p class="text-xs text-slate-500">Smart Task Manager</p>
            </div>
            <button class="ml-auto md:hidden text-slate-400 hover:text-white" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 gap-2 mb-6">
            <div class="glass rounded-xl p-3 text-center">
                <div id="statTotal" class="text-2xl font-bold text-indigo-400">0</div>
                <div class="text-xs text-slate-500 mt-0.5">Total</div>
            </div>
            <div class="glass rounded-xl p-3 text-center">
                <div id="statCompleted" class="text-2xl font-bold text-emerald-400">0</div>
                <div class="text-xs text-slate-500 mt-0.5">Done</div>
            </div>
            <div class="glass rounded-xl p-3 text-center">
                <div id="statActive" class="text-2xl font-bold text-amber-400">0</div>
                <div class="text-xs text-slate-500 mt-0.5">Active</div>
            </div>
            <div class="glass rounded-xl p-3 text-center">
                <div id="statOverdue" class="text-2xl font-bold text-rose-400">0</div>
                <div class="text-xs text-slate-500 mt-0.5">Overdue</div>
            </div>
        </div>

        <!-- Progress -->
        <div class="mb-6">
            <div class="flex justify-between text-xs text-slate-500 mb-2">
                <span>Progress</span>
                <span id="progressPct">0%</span>
            </div>
            <div class="h-2 rounded-full bg-slate-800 overflow-hidden">
                <div id="progressBar" class="h-full progress-bar rounded-full transition-all duration-700" style="width:0%"></div>
            </div>
        </div>

        <!-- Filter: Status -->
        <div class="mb-5">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2 px-1">Status</p>
            <div class="space-y-1">
                <button onclick="setFilter('status','')" data-filter-status="" class="sidebar-item w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 active">
                    <i class="fas fa-border-all text-indigo-400 w-4"></i> All Tasks
                </button>
                <button onclick="setFilter('status','active')" data-filter-status="active" class="sidebar-item w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
                    <i class="fas fa-circle-dot text-amber-400 w-4"></i> Active
                </button>
                <button onclick="setFilter('status','completed')" data-filter-status="completed" class="sidebar-item w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
                    <i class="fas fa-circle-check text-emerald-400 w-4"></i> Completed
                </button>
            </div>
        </div>

        <!-- Filter: Priority -->
        <div class="mb-5">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2 px-1">Priority</p>
            <div class="space-y-1">
                <button onclick="setFilter('priority','')" data-filter-priority="" class="sidebar-item active w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
                    <i class="fas fa-layer-group text-indigo-400 w-4"></i> All Priorities
                </button>
                <button onclick="setFilter('priority','high')" data-filter-priority="high" class="sidebar-item w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
                    <i class="fas fa-fire text-rose-400 w-4"></i> High
                </button>
                <button onclick="setFilter('priority','medium')" data-filter-priority="medium" class="sidebar-item w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
                    <i class="fas fa-minus-circle text-amber-400 w-4"></i> Medium
                </button>
                <button onclick="setFilter('priority','low')" data-filter-priority="low" class="sidebar-item w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
                    <i class="fas fa-arrow-down-circle text-emerald-400 w-4"></i> Low
                </button>
            </div>
        </div>

        <!-- Categories -->
        <div class="mb-5">
            <div class="flex items-center justify-between mb-2 px-1">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest">Categories</p>
                <button onclick="openCategoryModal()" class="text-indigo-400 hover:text-indigo-300 text-xs tooltip" data-tip="Add Category">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <div id="categorySidebar" class="space-y-1">
                <button onclick="setFilter('category','')" data-filter-category="" class="sidebar-item active w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
                    <i class="fas fa-th-large text-indigo-400 w-4"></i> All Categories
                </button>
            </div>
        </div>

        <!-- Bottom -->
        <div class="mt-auto pt-4 border-t border-white/5 space-y-2">
            <button onclick="toggleTheme()" id="themeBtn" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                <i class="fas fa-sun w-4"></i> Light Mode
            </button>
            <a href="setup.php" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                <i class="fas fa-database w-4"></i> Reset Database
            </a>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="flex-1 flex flex-col overflow-hidden">

        <!-- Top Bar -->
        <header class="glass flex items-center gap-4 px-6 py-4 flex-shrink-0 relative z-30" style="border-bottom: 1px solid rgba(255,255,255,0.06)">
            <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white">
                <i class="fas fa-bars text-lg"></i>
            </button>
            <!-- Search -->
            <div class="flex-1 relative max-w-lg">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input id="searchInput" type="text" placeholder="Search tasks..." oninput="debounceSearch()" class="search-glow w-full bg-white/5 border border-white/10 rounded-2xl pl-11 pr-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition-all">
            </div>
            <!-- View Toggle -->
            <div class="flex items-center glass rounded-xl p-1 gap-1">
                <button onclick="setView('list')" id="viewList" class="px-3 py-1.5 rounded-lg text-sm transition-all" class="active">
                    <i class="fas fa-list"></i>
                </button>
                <button onclick="setView('grid')" id="viewGrid" class="px-3 py-1.5 rounded-lg text-sm transition-all">
                    <i class="fas fa-grid-2"></i>
                </button>
            </div>
            <!-- Sort -->
            <select id="sortSelect" onchange="fetchTodos()" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-sm text-slate-300 focus:outline-none focus:border-indigo-500 cursor-pointer">
                <option value="default">Sort: Default</option>
                <option value="priority">Sort: Priority</option>
                <option value="due_date">Sort: Due Date</option>
                <option value="created_at">Sort: Created</option>
            </select>
            <!-- Notification Bell -->
            <div class="relative" id="notifWrapper">
                <button id="notifBell" onclick="toggleNotifPanel()" class="relative w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-all tooltip" data-tip="Reminders">
                    <i id="bellIcon" class="fas fa-bell text-base"></i>
                    <span id="notifBadge" class="notif-badge hidden">0</span>
                </button>
            </div>
            <!-- New Todo -->
            <button onclick="openModal()" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-semibold text-white transition-all hover:opacity-90 hover:scale-105 active:scale-95" style="background: linear-gradient(135deg, #6366f1, #a855f7)">
                <i class="fas fa-plus"></i>
                <span class="hidden sm:inline">New Task</span>
            </button>

            <!-- User Profile Dropdown -->
            <div class="relative z-[100] ml-2" id="profileWrapper">
                <button onclick="toggleProfileDropdown()" class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm text-white hover:opacity-90 hover:scale-105 transition-all outline-none border-2 border-transparent focus:border-indigo-500 flex-shrink-0 shadow-lg" style="background:<?= htmlspecialchars($user['color'] ?? '#6366f1') ?>">
                    <?= htmlspecialchars($user['initials']) ?>
                </button>
                
                <!-- Dropdown Menu -->
                <div id="profileDropdown" class="hidden absolute right-0 top-full mt-3 w-56 rounded-2xl glass-panel border border-white/10 shadow-2xl overflow-hidden transform origin-top-right transition-all opacity-0 scale-95" style="background: rgba(18, 19, 30, 0.98);">
                    <div class="p-4 border-b border-white/5 bg-white/5">
                        <p class="text-sm font-semibold text-white truncate"><?= htmlspecialchars($user['name']) ?></p>
                        <p class="text-xs text-slate-400 truncate mt-0.5"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                    <div class="p-2 space-y-1">
                        <a href="profile.php" class="flex items-center gap-3 w-full text-left px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white transition-all">
                            <i class="fas fa-user-circle w-4 text-indigo-400"></i> My Profile
                        </a>
                        <a href="setup.php" class="flex items-center gap-3 w-full text-left px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white transition-all md:hidden">
                            <i class="fas fa-database w-4 text-emerald-400"></i> Reset DB
                        </a>
                        <div class="h-px bg-white/5 my-1"></div>
                        <a href="/todo-app/auth/logout.php" onclick="return confirm('Sign out of TodoFlow?')" class="flex items-center gap-3 w-full text-left px-3 py-2 rounded-xl text-sm font-medium text-rose-400 hover:bg-rose-500/15 hover:text-rose-300 transition-all">
                            <i class="fas fa-right-from-bracket w-4"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto custom-scrollbar p-6">
            <!-- Page Title -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 id="pageTitle" class="text-2xl font-bold text-white">All Tasks</h2>
                    <p id="pageSubtitle" class="text-sm text-slate-500 mt-0.5">Showing all your tasks</p>
                </div>
                <div id="resultCount" class="text-sm text-slate-500"></div>
            </div>

            <!-- Todo List -->
            <div id="todoContainer" class="space-y-3"></div>
            <!-- Empty State -->
            <div id="emptyState" class="hidden flex-col items-center justify-center py-24 text-center">
                <div class="w-24 h-24 rounded-full flex items-center justify-center mb-6 mx-auto" style="background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(168,85,247,0.1))">
                    <i class="fas fa-clipboard-list text-4xl text-indigo-400/60"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-400 mb-2">No tasks found</h3>
                <p class="text-slate-600 mb-6">Create your first task to get started</p>
                <button onclick="openModal()" class="px-6 py-3 rounded-2xl text-sm font-semibold text-white" style="background: linear-gradient(135deg, #6366f1, #a855f7)">
                    <i class="fas fa-plus mr-2"></i> Add Task
                </button>
            </div>
            <!-- Loading -->
            <div id="loadingState" class="flex flex-col items-center justify-center py-24">
                <div class="flex gap-2 mb-4">
                    <div class="w-3 h-3 rounded-full bg-indigo-500 animate-bounce" style="animation-delay:0s"></div>
                    <div class="w-3 h-3 rounded-full bg-purple-500 animate-bounce" style="animation-delay:0.15s"></div>
                    <div class="w-3 h-3 rounded-full bg-pink-500 animate-bounce" style="animation-delay:0.3s"></div>
                </div>
                <p class="text-slate-500 text-sm">Loading tasks...</p>
            </div>
        </div>
    </main>
</div>

<!-- ===== ADD/EDIT MODAL ===== -->
<div id="todoModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-overlay absolute inset-0" onclick="closeModal()"></div>
    <div class="relative w-full max-w-lg animate-pop">
        <div class="glass rounded-3xl p-8 glow" style="background: rgba(18,19,30,0.96)">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 id="modalTitle" class="text-xl font-bold text-white">New Task</h3>
                    <p class="text-sm text-slate-500 mt-0.5">Fill in the task details below</p>
                </div>
                <button onclick="closeModal()" class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="todoForm" onsubmit="saveTodo(event)" class="space-y-4">
                <input type="hidden" id="todoId">
                <!-- Title -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Task Title *</label>
                    <input id="todoTitle" type="text" required placeholder="What needs to be done?" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all">
                </div>
                <!-- Description -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Description</label>
                    <textarea id="todoDesc" rows="2" placeholder="Add more details..." class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all resize-none"></textarea>
                </div>
                <!-- Priority + Due Date -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Priority</label>
                        <select id="todoPriority" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all cursor-pointer">
                            <option value="low">🟢 Low</option>
                            <option value="medium" selected>🟡 Medium</option>
                            <option value="high">🔴 High</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Due Date</label>
                        <input id="todoDue" type="date" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all">
                    </div>
                </div>
                <!-- Category -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Category</label>
                    <select id="todoCat" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all cursor-pointer">
                        <option value="">No Category</option>
                    </select>
                </div>
                <!-- Buttons -->
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal()" class="flex-1 py-3 rounded-2xl text-sm font-semibold border border-white/10 text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 py-3 rounded-2xl text-sm font-semibold text-white transition-all hover:opacity-90" style="background: linear-gradient(135deg, #6366f1, #a855f7)">
                        <i class="fas fa-save mr-2"></i> Save Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== DELETE CONFIRMATION MODAL ===== -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-overlay absolute inset-0" onclick="closeDeleteModal()"></div>
    <div class="relative w-full max-w-sm animate-pop">
        <div class="glass rounded-3xl p-8 text-center" style="background: rgba(18,19,30,0.96)">
            <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(239,68,68,0.15)">
                <i class="fas fa-trash text-2xl text-rose-400"></i>
            </div>
            <h3 class="text-lg font-bold text-white mb-2">Delete Task?</h3>
            <p class="text-sm text-slate-500 mb-6">This action cannot be undone.</p>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 py-3 rounded-2xl text-sm font-semibold border border-white/10 text-slate-400 hover:bg-white/5 transition-all">Cancel</button>
                <button onclick="confirmDelete()" class="flex-1 py-3 rounded-2xl text-sm font-semibold text-white transition-all hover:opacity-90" style="background: linear-gradient(135deg, #ef4444, #dc2626)">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ===== CATEGORY MODAL ===== -->
<div id="categoryModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-overlay absolute inset-0" onclick="closeCategoryModal()"></div>
    <div class="relative w-full max-w-sm animate-pop">
        <div class="glass rounded-3xl p-8" style="background: rgba(18,19,30,0.96)">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-white">Add Category</h3>
                <button onclick="closeCategoryModal()" class="text-slate-400 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
            <form onsubmit="saveCategory(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Name</label>
                    <input id="catName" required type="text" placeholder="Category name" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Color</label>
                    <input id="catColor" type="color" value="#6366f1" class="h-12 w-full rounded-2xl cursor-pointer bg-transparent border border-white/10 p-1">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeCategoryModal()" class="flex-1 py-3 rounded-2xl text-sm font-semibold border border-white/10 text-slate-400 hover:bg-white/5 transition-all">Cancel</button>
                    <button type="submit" class="flex-1 py-3 rounded-2xl text-sm font-semibold text-white" style="background: linear-gradient(135deg, #6366f1, #a855f7)">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== NOTIFICATION PANEL ===== -->
<div id="notifPanel" class="fixed top-20 right-6 z-[90] hidden w-96 max-h-[80vh] flex flex-col">
    <div class="notif-panel glass rounded-3xl overflow-hidden flex flex-col" style="background:rgba(13,14,23,0.97);box-shadow:0 25px 60px rgba(0,0,0,0.5),0 0 0 1px rgba(255,255,255,0.08)">
        <!-- Header -->
        <div class="flex items-center justify-between px-5 py-4" style="border-bottom:1px solid rgba(255,255,255,0.06)">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,rgba(239,68,68,0.2),rgba(251,146,60,0.15))">
                    <i class="fas fa-bell text-rose-400 text-sm"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-white text-sm">Reminders</h4>
                    <p id="notifSubtitle" class="text-xs text-slate-500">Checking tasks...</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="markAllRead()" id="markAllBtn" class="hidden text-xs text-indigo-400 hover:text-indigo-300 font-medium px-2 py-1 rounded-lg hover:bg-indigo-500/10 transition-all">Mark all read</button>
                <button onclick="closeNotifPanel()" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-500 hover:text-white hover:bg-white/10 transition-all">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        </div>
        <!-- List -->
        <div id="notifList" class="overflow-y-auto custom-scrollbar flex-1" style="max-height:60vh"></div>
        <!-- Empty state -->
        <div id="notifEmpty" class="hidden flex flex-col items-center justify-center py-10 px-5 text-center">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-3" style="background:rgba(16,185,129,0.1)">
                <i class="fas fa-party-horn text-2xl text-emerald-400"></i>
            </div>
            <p class="font-semibold text-slate-300 text-sm">All caught up!</p>
            <p class="text-xs text-slate-600 mt-1">No upcoming or overdue tasks</p>
        </div>
    </div>
</div>

<!-- ===== TOAST NOTIFICATION ===== -->
<div id="toast" class="fixed bottom-6 right-6 z-[100] hidden">
    <div class="flex items-center gap-3 glass rounded-2xl px-5 py-4 animate-fade-up shadow-2xl">
        <i id="toastIcon" class="fas fa-check-circle text-emerald-400"></i>
        <span id="toastMsg" class="text-sm font-medium text-white"></span>
    </div>
</div>

<script>
// ==================== STATE ====================
let state = {
    todos: [], categories: [], stats: {},
    filters: { status: '', priority: '', category: '' },
    search: '', view: 'list', sort: 'default',
    editId: null, deleteId: null,
    searchTimer: null
};

// ==================== API ====================
const API = {
    todos: 'api/todos.php',
    categories: 'api/categories.php'
};

async function request(url, method = 'GET', body = null) {
    const opts = { method, headers: { 'Content-Type': 'application/json' } };
    if (body) opts.body = JSON.stringify(body);
    const res = await fetch(url, opts);
    return res.json();
}

// ==================== FETCH + RENDER ====================
async function fetchTodos() {
    showLoading(true);
    const p = new URLSearchParams();
    if (state.filters.status) p.set('status', state.filters.status);
    if (state.filters.priority) p.set('priority', state.filters.priority);
    if (state.filters.category) p.set('category_id', state.filters.category);
    if (state.search) p.set('search', state.search);

    const data = await request(`${API.todos}?${p}`);
    state.todos = data.todos || [];
    state.stats = data.stats || {};

    // Sort
    const sort = document.getElementById('sortSelect').value;
    if (sort === 'priority') {
        const ord = { high: 0, medium: 1, low: 2 };
        state.todos.sort((a, b) => (ord[a.priority] || 1) - (ord[b.priority] || 1));
    } else if (sort === 'due_date') {
        state.todos.sort((a, b) => {
            if (!a.due_date) return 1; if (!b.due_date) return -1;
            return new Date(a.due_date) - new Date(b.due_date);
        });
    } else if (sort === 'created_at') {
        state.todos.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    }

    updateStats();
    renderTodos();
    showLoading(false);
}

async function fetchCategories() {
    const data = await request(API.categories);
    state.categories = data.categories || [];
    renderCategorySidebar();
    renderCategoryDropdown();
}

function updateStats() {
    const s = state.stats;
    document.getElementById('statTotal').textContent = s.total || 0;
    document.getElementById('statCompleted').textContent = s.completed || 0;
    document.getElementById('statActive').textContent = s.active || 0;
    document.getElementById('statOverdue').textContent = s.overdue || 0;
    const pct = s.total > 0 ? Math.round((s.completed / s.total) * 100) : 0;
    document.getElementById('progressPct').textContent = pct + '%';
    document.getElementById('progressBar').style.width = pct + '%';
}

function renderTodos() {
    const container = document.getElementById('todoContainer');
    const empty = document.getElementById('emptyState');

    if (state.todos.length === 0) {
        container.innerHTML = '';
        empty.classList.remove('hidden');
        empty.classList.add('flex');
        document.getElementById('resultCount').textContent = '';
        return;
    }
    empty.classList.add('hidden');
    empty.classList.remove('flex');
    document.getElementById('resultCount').textContent = `${state.todos.length} task${state.todos.length !== 1 ? 's' : ''}`;

    if (state.view === 'grid') {
        container.className = 'grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4';
    } else {
        container.className = 'space-y-3';
    }

    container.innerHTML = state.todos.map(t => renderTodoCard(t)).join('');
}

function renderTodoCard(t) {
    const isCompleted = t.status === 'completed';
    const priorityIcons = { high: 'fa-fire text-rose-400', medium: 'fa-minus-circle text-amber-400', low: 'fa-arrow-down-circle text-emerald-400' };
    const priorityLabels = { high: 'High', medium: 'Medium', low: 'Low' };
    const today = new Date().toISOString().split('T')[0];
    const isOverdue = t.due_date && t.due_date < today && !isCompleted;
    const isDueToday = t.due_date === today && !isCompleted;
    const dueDisplay = t.due_date ? new Date(t.due_date + 'T00:00:00').toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : null;

    const catStyle = t.category_color ? `background:${t.category_color}22;border:1px solid ${t.category_color}44;color:${t.category_color}` : '';

    return `
    <div class="todo-card glass rounded-2xl p-5 ${isCompleted ? 'completed-card' : ''} animate-slide-in" data-id="${t.id}">
        <div class="flex items-start gap-4">
            <input type="checkbox" class="checkbox-custom mt-0.5" ${isCompleted ? 'checked' : ''} onchange="toggleStatus(${t.id}, this.checked)" title="Mark complete">
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-3">
                    <h4 class="font-semibold text-white ${isCompleted ? 'line-through text-slate-500' : ''} leading-snug cursor-pointer hover:text-indigo-300 transition-colors" onclick="openEditModal(${t.id})">${escHtml(t.title)}</h4>
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <button onclick="openEditModal(${t.id})" class="tooltip w-8 h-8 rounded-xl flex items-center justify-center text-slate-500 hover:text-indigo-400 hover:bg-white/10 transition-all" data-tip="Edit">
                            <i class="fas fa-pen text-xs"></i>
                        </button>
                        <button onclick="openDeleteModal(${t.id})" class="tooltip w-8 h-8 rounded-xl flex items-center justify-center text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 transition-all" data-tip="Delete">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
                ${t.description ? `<p class="text-sm text-slate-500 mt-1 leading-relaxed line-clamp-2">${escHtml(t.description)}</p>` : ''}
                <div class="flex flex-wrap items-center gap-2 mt-3">
                    <span class="tag-chip priority-badge-${t.priority}">
                        <i class="fas ${priorityIcons[t.priority]} text-xs"></i> ${priorityLabels[t.priority]}
                    </span>
                    ${t.category_name ? `<span class="tag-chip" style="${catStyle}"><i class="fas fa-tag text-xs"></i>${escHtml(t.category_name)}</span>` : ''}
                    ${dueDisplay ? `<span class="tag-chip ${isOverdue ? 'bg-rose-500/20 border border-rose-500/30 text-rose-400' : isDueToday ? 'bg-amber-500/20 border border-amber-500/30 text-amber-400' : 'bg-slate-700/50 border border-white/10 text-slate-400'}">
                        <i class="fas ${isOverdue ? 'fa-exclamation-circle' : 'fa-calendar-day'} text-xs"></i>${isOverdue ? 'Overdue · ' : isDueToday ? 'Today · ' : ''}${dueDisplay}
                    </span>` : ''}
                    ${isCompleted ? `<span class="tag-chip bg-emerald-500/20 border border-emerald-500/30 text-emerald-400"><i class="fas fa-check text-xs"></i>Done</span>` : ''}
                </div>
            </div>
        </div>
    </div>`;
}

function renderCategorySidebar() {
    const el = document.getElementById('categorySidebar');
    el.innerHTML = `<button onclick="setFilter('category','')" data-filter-category="" class="sidebar-item ${!state.filters.category ? 'active' : ''} w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
        <i class="fas fa-th-large text-indigo-400 w-4"></i> All Categories
    </button>`;
    state.categories.forEach(c => {
        el.innerHTML += `<button onclick="setFilter('category','${c.id}')" data-filter-category="${c.id}" class="sidebar-item ${state.filters.category == c.id ? 'active' : ''} w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300">
            <span class="w-3 h-3 rounded-full flex-shrink-0" style="background:${c.color}"></span>
            <span class="flex-1 truncate">${escHtml(c.name)}</span>
            <span class="text-xs text-slate-600">${c.todo_count}</span>
        </button>`;
    });
}

function renderCategoryDropdown() {
    const el = document.getElementById('todoCat');
    el.innerHTML = '<option value="">No Category</option>';
    state.categories.forEach(c => {
        el.innerHTML += `<option value="${c.id}">${c.name}</option>`;
    });
}

// ==================== FILTERS + SEARCH ====================
function setFilter(type, value) {
    state.filters[type] = value;
    // Update sidebar active state
    document.querySelectorAll(`[data-filter-${type}]`).forEach(el => {
        const isActive = el.dataset[`filter${type.charAt(0).toUpperCase() + type.slice(1)}`] == value;
        el.classList.toggle('active', isActive);
    });
    updatePageTitle();
    fetchTodos();
}

function updatePageTitle() {
    const titles = { '': 'All Tasks', active: 'Active Tasks', completed: 'Completed Tasks' };
    document.getElementById('pageTitle').textContent = titles[state.filters.status] || 'Tasks';
}

function debounceSearch() {
    clearTimeout(state.searchTimer);
    state.search = document.getElementById('searchInput').value;
    state.searchTimer = setTimeout(fetchTodos, 350);
}

function setView(v) {
    state.view = v;
    document.getElementById('viewList').className = `px-3 py-1.5 rounded-lg text-sm transition-all ${v === 'list' ? 'bg-indigo-500/20 text-indigo-400' : 'text-slate-500 hover:text-white'}`;
    document.getElementById('viewGrid').className = `px-3 py-1.5 rounded-lg text-sm transition-all ${v === 'grid' ? 'bg-indigo-500/20 text-indigo-400' : 'text-slate-500 hover:text-white'}`;
    renderTodos();
}

// ==================== CRUD ====================
async function toggleStatus(id, checked) {
    const status = checked ? 'completed' : 'active';
    await request(`${API.todos}?id=${id}`, 'PUT', { status });
    showToast(checked ? '✓ Task completed!' : 'Task reactivated', checked ? 'check-circle text-emerald-400' : 'rotate-left text-amber-400');
    fetchTodos();
}

async function saveTodo(e) {
    e.preventDefault();
    const id = document.getElementById('todoId').value;
    const data = {
        title: document.getElementById('todoTitle').value.trim(),
        description: document.getElementById('todoDesc').value.trim(),
        priority: document.getElementById('todoPriority').value,
        due_date: document.getElementById('todoDue').value || null,
        category_id: document.getElementById('todoCat').value || null
    };
    if (!data.title) return;

    if (id) {
        await request(`${API.todos}?id=${id}`, 'PUT', data);
        showToast('Task updated!', 'pen text-indigo-400');
    } else {
        await request(API.todos, 'POST', data);
        showToast('Task created!', 'sparkles text-purple-400');
    }
    closeModal();
    fetchTodos();
    fetchCategories();
}

function openModal() {
    state.editId = null;
    document.getElementById('todoId').value = '';
    document.getElementById('todoTitle').value = '';
    document.getElementById('todoDesc').value = '';
    document.getElementById('todoPriority').value = 'medium';
    document.getElementById('todoDue').value = '';
    document.getElementById('todoCat').value = '';
    document.getElementById('modalTitle').textContent = 'New Task';
    document.getElementById('todoModal').classList.remove('hidden');
    setTimeout(() => document.getElementById('todoTitle').focus(), 100);
}

function openEditModal(id) {
    const todo = state.todos.find(t => t.id == id);
    if (!todo) return;
    state.editId = id;
    document.getElementById('todoId').value = id;
    document.getElementById('todoTitle').value = todo.title;
    document.getElementById('todoDesc').value = todo.description || '';
    document.getElementById('todoPriority').value = todo.priority;
    document.getElementById('todoDue').value = todo.due_date || '';
    document.getElementById('todoCat').value = todo.category_id || '';
    document.getElementById('modalTitle').textContent = 'Edit Task';
    document.getElementById('todoModal').classList.remove('hidden');
}

function closeModal() { document.getElementById('todoModal').classList.add('hidden'); }

function openDeleteModal(id) {
    state.deleteId = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}
function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); state.deleteId = null; }
async function confirmDelete() {
    if (!state.deleteId) return;
    await request(`${API.todos}?id=${state.deleteId}`, 'DELETE');
    closeDeleteModal();
    showToast('Task deleted', 'trash text-rose-400');
    fetchTodos();
}

// ==================== CATEGORIES ====================
function openCategoryModal() { document.getElementById('categoryModal').classList.remove('hidden'); document.getElementById('catName').value = ''; document.getElementById('catColor').value = '#6366f1'; }
function closeCategoryModal() { document.getElementById('categoryModal').classList.add('hidden'); }
async function saveCategory(e) {
    e.preventDefault();
    const data = { name: document.getElementById('catName').value, color: document.getElementById('catColor').value };
    await request(API.categories, 'POST', data);
    closeCategoryModal();
    showToast('Category added!', 'tag text-indigo-400');
    fetchCategories();
}

// ==================== THEME ====================
function toggleTheme() {
    const isDark = document.documentElement.classList.toggle('dark');
    document.body.style.background = isDark ? '#0d0e17' : '#f1f5f9';
    document.getElementById('themeBtn').innerHTML = isDark ? '<i class="fas fa-sun w-4"></i> Light Mode' : '<i class="fas fa-moon w-4"></i> Dark Mode';
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
}
function initTheme() {
    const saved = localStorage.getItem('theme');
    if (saved === 'light') {
        document.documentElement.classList.remove('dark');
        document.body.style.background = '#f1f5f9';
        document.getElementById('themeBtn').innerHTML = '<i class="fas fa-moon w-4"></i> Dark Mode';
    }
}

// ==================== UI HELPERS ====================
function showLoading(show) {
    document.getElementById('loadingState').classList.toggle('hidden', !show);
    document.getElementById('todoContainer').classList.toggle('hidden', show);
}
function showToast(msg, icon = 'check-circle text-emerald-400') {
    const toast = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    document.getElementById('toastIcon').className = `fas fa-${icon}`;
    toast.classList.remove('hidden');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
}
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('mobileOverlay').classList.toggle('hidden');
}
function escHtml(str) {
    if (!str) return '';
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ==================== NOTIFICATIONS ====================
const NOTIF_KEY = 'todoflow_dismissed';

function getDismissed() {
    try { return JSON.parse(localStorage.getItem(NOTIF_KEY) || '[]'); } catch { return []; }
}
function saveDismissed(ids) {
    localStorage.setItem(NOTIF_KEY, JSON.stringify(ids));
}

function getNotifTodos() {
    const today = new Date();
    today.setHours(0,0,0,0);
    const dismissed = getDismissed();
    const result = [];

    (state.todos || []).forEach(t => {
        if (t.status === 'completed' || !t.due_date) return;
        if (dismissed.includes(String(t.id))) return;

        const due = new Date(t.due_date + 'T00:00:00');
        const diffDays = Math.round((due - today) / 86400000);

        if (diffDays < 0) {
            result.push({ ...t, urgency: 'overdue', diffDays });
        } else if (diffDays === 0) {
            result.push({ ...t, urgency: 'due-today', diffDays });
        } else if (diffDays <= 2) {
            result.push({ ...t, urgency: 'due-soon', diffDays });
        }
    });

    // Sort: overdue first, then today, then soon
    const order = { overdue: 0, 'due-today': 1, 'due-soon': 2 };
    result.sort((a,b) => order[a.urgency] - order[b.urgency] || a.diffDays - b.diffDays);
    return result;
}

function checkNotifications() {
    const alerts = getNotifTodos();
    const badge = document.getElementById('notifBadge');
    const bell = document.getElementById('bellIcon');

    if (alerts.length > 0) {
        badge.textContent = alerts.length > 9 ? '9+' : alerts.length;
        badge.classList.remove('hidden');
        badge.classList.add('badge-pop');
        bell.classList.add('bell-ring');
        setTimeout(() => { badge.classList.remove('badge-pop'); bell.classList.remove('bell-ring'); }, 700);
    } else {
        badge.classList.add('hidden');
    }

    // Auto-show a toast for new overdue/today items
    const fresh = alerts.filter(t => t.urgency === 'overdue' || t.urgency === 'due-today');
    if (fresh.length > 0 && !window._notifShown) {
        window._notifShown = true;
        const label = fresh.length === 1 ? `"${fresh[0].title}" needs attention` : `${fresh.length} tasks need your attention`;
        showToast(label, 'bell text-rose-400');
    }

    renderNotifPanel(alerts);
}

function renderNotifPanel(alerts) {
    const list = document.getElementById('notifList');
    const empty = document.getElementById('notifEmpty');
    const subtitle = document.getElementById('notifSubtitle');
    const markBtn = document.getElementById('markAllBtn');

    if (alerts.length === 0) {
        list.innerHTML = '';
        empty.classList.remove('hidden');
        empty.classList.add('flex');
        subtitle.textContent = 'No pending reminders';
        markBtn.classList.add('hidden');
        return;
    }

    empty.classList.add('hidden');
    empty.classList.remove('flex');
    const total = alerts.length;
    subtitle.textContent = `${total} task${total !== 1 ? 's' : ''} need attention`;
    markBtn.classList.remove('hidden');

    const urgencyGroups = [
        { key: 'overdue',   label: 'Overdue',          icon: 'fa-exclamation-circle', color: '#ef4444', bg: 'rgba(239,68,68,0.08)' },
        { key: 'due-today', label: 'Due Today',         icon: 'fa-clock',              color: '#f59e0b', bg: 'rgba(245,158,11,0.08)' },
        { key: 'due-soon',  label: 'Due Soon (2 days)', icon: 'fa-calendar-day',       color: '#818cf8', bg: 'rgba(99,102,241,0.08)' },
    ];

    let html = '';
    urgencyGroups.forEach(g => {
        const group = alerts.filter(a => a.urgency === g.key);
        if (!group.length) return;

        html += `<div class="px-4 py-2" style="background:${g.bg}">
            <p class="text-xs font-bold uppercase tracking-widest flex items-center gap-1.5" style="color:${g.color}">
                <i class="fas ${g.icon} text-xs"></i> ${g.label}
            </p>
        </div>`;

        group.forEach(t => {
            const dueDate = new Date(t.due_date + 'T00:00:00').toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            const daysText = t.urgency === 'overdue'
                ? `${Math.abs(t.diffDays)} day${Math.abs(t.diffDays) !== 1 ? 's' : ''} overdue`
                : t.urgency === 'due-today' ? 'Due today' : `Due in ${t.diffDays} day${t.diffDays !== 1 ? 's' : ''}`;
            const priorityColors = { high: '#ef4444', medium: '#f59e0b', low: '#10b981' };

            html += `<div class="notif-item ${t.urgency} flex items-start gap-3 px-4 py-3 cursor-pointer" onclick="notifGoToTask(${t.id})">
                <div class="mt-0.5 w-8 h-8 rounded-xl flex-shrink-0 flex items-center justify-center" style="background:${g.color}18">
                    <i class="fas ${g.icon} text-xs" style="color:${g.color}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white leading-snug truncate">${escHtml(t.title)}</p>
                    <div class="flex items-center gap-2 mt-1 flex-wrap">
                        <span class="text-xs font-medium" style="color:${g.color}">${daysText}</span>
                        <span class="text-slate-600">·</span>
                        <span class="text-xs text-slate-500">${dueDate}</span>
                        <span class="w-1.5 h-1.5 rounded-full" style="background:${priorityColors[t.priority] || '#6366f1'}" title="${t.priority} priority"></span>
                    </div>
                </div>
                <button onclick="event.stopPropagation();dismissNotif(${t.id})" class="flex-shrink-0 w-6 h-6 rounded-lg flex items-center justify-center text-slate-600 hover:text-slate-300 hover:bg-white/10 transition-all mt-0.5" title="Dismiss">
                    <i class="fas fa-xmark text-xs"></i>
                </button>
            </div>`;
        });
    });

    list.innerHTML = html;
}

function toggleNotifPanel() {
    const panel = document.getElementById('notifPanel');
    const isOpen = !panel.classList.contains('hidden');
    if (isOpen) { closeNotifPanel(); }
    else {
        panel.classList.remove('hidden');
        renderNotifPanel(getNotifTodos());
    }
}

function closeNotifPanel() {
    document.getElementById('notifPanel').classList.add('hidden');
}

function dismissNotif(id) {
    const dismissed = getDismissed();
    if (!dismissed.includes(String(id))) dismissed.push(String(id));
    saveDismissed(dismissed);
    const alerts = getNotifTodos();
    checkNotifications();
    renderNotifPanel(alerts);
    if (alerts.length === 0) setTimeout(closeNotifPanel, 400);
}

function markAllRead() {
    const alerts = getNotifTodos();
    const dismissed = getDismissed();
    alerts.forEach(t => { if (!dismissed.includes(String(t.id))) dismissed.push(String(t.id)); });
    saveDismissed(dismissed);
    checkNotifications();
    renderNotifPanel([]);
    setTimeout(closeNotifPanel, 400);
}

function notifGoToTask(id) {
    closeNotifPanel();
    // Scroll task into view and highlight it
    const card = document.querySelector(`[data-id="${id}"]`);
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        card.style.boxShadow = '0 0 0 2px #f59e0b, 0 0 20px rgba(245,158,11,0.3)';
        setTimeout(() => card.style.boxShadow = '', 2500);
    } else {
        // Clear filters and try again
        state.filters = { status: '', priority: '', category: '' };
        fetchTodos().then(() => {
            const c = document.querySelector(`[data-id="${id}"]`);
            if (c) { c.scrollIntoView({ behavior: 'smooth', block: 'center' }); c.style.boxShadow = '0 0 0 2px #f59e0b, 0 0 20px rgba(245,158,11,0.3)'; setTimeout(() => c.style.boxShadow = '', 2500); }
        });
    }
}

// Close notif panel and profile dropdown when clicking outside
document.addEventListener('click', e => {
    const nPanel = document.getElementById('notifPanel');
    const nWrapper = document.getElementById('notifWrapper');
    if (nPanel && nWrapper && !nPanel.contains(e.target) && !nWrapper.contains(e.target)) closeNotifPanel();

    const pDropdown = document.getElementById('profileDropdown');
    const pWrapper = document.getElementById('profileWrapper');
    if (pDropdown && pWrapper && !pDropdown.contains(e.target) && !pWrapper.contains(e.target)) closeProfileDropdown();
});

// Auto-refresh notifications every 60s
setInterval(checkNotifications, 60000);

// ==================== DROPDOWN LOGIC ====================
function toggleProfileDropdown() {
    const d = document.getElementById('profileDropdown');
    if (d.classList.contains('hidden')) {
        d.classList.remove('hidden');
        setTimeout(() => { d.classList.remove('opacity-0', 'scale-95'); d.classList.add('opacity-100', 'scale-100'); }, 10);
    } else {
        closeProfileDropdown();
    }
}
function closeProfileDropdown() {
    const d = document.getElementById('profileDropdown');
    if (d && !d.classList.contains('hidden')) {
        d.classList.remove('opacity-100', 'scale-100'); d.classList.add('opacity-0', 'scale-95');
        setTimeout(() => { d.classList.add('hidden'); }, 150);
    }
}

// ==================== KEYBOARD ====================
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeModal(); closeDeleteModal(); closeCategoryModal(); closeNotifPanel(); closeProfileDropdown(); }
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') { e.preventDefault(); document.getElementById('searchInput').focus(); }
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') { e.preventDefault(); openModal(); }
});

// ==================== INIT ====================
setView('list');
initTheme();
fetchCategories().then(() => fetchTodos().then(() => checkNotifications()));
</script>
</body>
</html>

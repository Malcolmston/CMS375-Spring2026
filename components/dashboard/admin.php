<?php
require_once __DIR__ . '/../../account/role.php';
require_once __DIR__ . '/../../account/Admin.php';
require_once __DIR__ . '/../../account/Account.php';

use account\Admin;
use account\role;

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /index');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ── Load admin data ──────────────────────────────────────────────────────────
$admin = Admin::getUserById($user_id);

// ── Flash messages ──────────────────────────────────────────────────────────
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ── POST handling (PRG) ────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid request. Please try again.'];
        header('Location: /dashboard/admin');
        exit;
    }

    $action = $_POST['action'] ?? '';

    // ── Profile update ──────────────────────────────────────────────────────
    if ($action === 'update_profile') {

        $ok = $admin->updateUserProfile(
            $user_id,
            trim($_POST['firstname']  ?? ''),
            trim($_POST['lastname']   ?? ''),
            trim($_POST['middlename'] ?? ''),
            null, // prefix
            null, // suffix
            trim($_POST['gender']     ?? ''),
            trim($_POST['phone']      ?? ''),
            (float) ($_POST['loc_x']  ?? 0),
            (float) ($_POST['loc_y']  ?? 0),
            trim($_POST['email']      ?? ''),
            (int)   ($_POST['age']    ?? 0),
            null, // blood
            trim($_POST['extra']      ?? '') ?: null
        );
        $_SESSION['flash'] = $ok
            ? ['type' => 'success', 'msg' => 'Profile updated successfully.']
            : ['type' => 'error',   'msg' => 'Update failed. Please check your details and try again.'];
        header('Location: /dashboard/admin#account');
        exit;
    }

    // ── Password change ─────────────────────────────────────────────────────
    if ($action === 'change_password') {
        $old     = $_POST['old_password']     ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($new !== $confirm) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'New passwords do not match.'];
        } elseif (strlen($new) < 8) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Password must be at least 8 characters.'];
        } else {
            $ok = $admin->changePassword($old, $new);
            $_SESSION['flash'] = $ok
                ? ['type' => 'success', 'msg' => 'Password changed successfully.']
                : ['type' => 'error',   'msg' => 'Current password is incorrect.'];
        }
        header('Location: /dashboard/admin#access-control');
        exit;
    }
}

// ── Helpers ────────────────────────────────────────────────────────────────
$initials = strtoupper(
    substr($admin->getFirstName(), 0, 1) .
    substr($admin->getLastName(),  0, 1)
);
$fullName = trim(
    $admin->getFirstName() . ' ' .
    $admin->getMiddleName() . ' ' .
    $admin->getLastName()
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | MedHealth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://kit.fontawesome.com/1ad3aa32da.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'DM Sans', sans-serif; }

        #dashboard-sidebar { width:64px; transition:width 0.3s ease; overflow:hidden; white-space:nowrap; }
        #dashboard-sidebar.expanded { width:224px; }

        #dashboard-main { margin-left:64px; transition:margin-left 0.3s ease; }
        #dashboard-sidebar.expanded ~ #dashboard-main { margin-left:224px; }

        .sidebar-label { opacity:0; transform:translateX(-6px); transition:opacity 0.2s ease 0.05s, transform 0.2s ease 0.05s; pointer-events:none; }
        #dashboard-sidebar.expanded .sidebar-label { opacity:1; transform:translateX(0); }

        .sidebar-section-label { opacity:0; max-height:0; overflow:hidden; transition:opacity 0.2s ease, max-height 0.3s ease; }
        #dashboard-sidebar.expanded .sidebar-section-label { opacity:1; max-height:24px; }

        .sidebar-nav-item { position:relative; }
        .sidebar-nav-item.active { background:rgba(15,23,42,0.07); color:#0f172a; }
        .sidebar-nav-item.active .sidebar-icon { color:#0f172a; }
        .sidebar-nav-item:hover { background:rgba(15,23,42,0.05); color:#0f172a; }
        .sidebar-nav-item:hover .sidebar-icon { color:#334155; }
        .sidebar-nav-item.active::before { content:''; position:absolute; left:0; top:20%; height:60%; width:3px; background:linear-gradient(180deg,#1e293b,#475569); border-radius:0 3px 3px 0; }

        .avatar-ring { box-shadow:0 0 0 2px #e2e8f0, 0 0 0 4px rgba(30,41,59,0.08); }
        #sidebar-toggle i { transition:transform 0.3s ease; }
        #dashboard-sidebar.expanded #sidebar-toggle i { transform:rotate(180deg); }

        #dashboard-sidebar:not(.expanded) .sidebar-nav-item:hover::after {
            content:attr(data-tooltip); position:absolute; left:calc(100% + 10px); top:50%;
            transform:translateY(-50%); background:#1e293b; color:#f8fafc;
            font-size:11px; font-weight:500; padding:4px 10px; border-radius:6px;
            white-space:nowrap; pointer-events:none; z-index:100;
        }

        @media (max-width: 768px) {
            #dashboard-sidebar { position:fixed; z-index:50; height:100%; }
            #dashboard-main { margin-left:0; }
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

<!-- ── Sidebar ─────────────────────────────────────────────────────────────── -->
<aside id="dashboard-sidebar" class="fixed left-0 top-0 h-full z-40 bg-white border-r border-slate-200/80 shadow-sm flex flex-col select-none">

    <div class="flex items-center justify-between px-3 pt-5 pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3 min-w-0">
            <div class="avatar-ring w-9 h-9 rounded-full bg-gradient-to-br from-indigo-600 to-indigo-400 flex-shrink-0 flex items-center justify-center text-white text-xs font-semibold tracking-wide">
                <?= htmlspecialchars($initials) ?>
            </div>
            <div class="sidebar-label min-w-0">
                <p class="text-xs font-semibold text-slate-800 truncate leading-tight"><?= htmlspecialchars($fullName) ?></p>
                <p class="text-[10px] text-slate-400 font-medium tracking-wide uppercase">Admin</p>
            </div>
        </div>
        <button id="sidebar-toggle" class="flex-shrink-0 w-6 h-6 rounded-md flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-200">
            <i class="fas fa-chevron-right text-xs"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto overflow-x-hidden py-3 px-2 space-y-0.5">
        <div class="sidebar-section-label px-2 pb-1">
            <span class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest">Dashboard</span>
        </div>

        <button class="sidebar-nav-item w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-500 transition-all duration-200 active" data-panel="account" data-tooltip="Account">
            <i class="sidebar-icon fas fa-user w-5 h-5 flex-shrink-0 text-slate-600 transition-colors duration-200"></i>
            <span class="sidebar-label text-sm font-medium text-slate-700">Account</span>
        </button>

        <div class="py-3 px-2">
            <div class="relative flex items-center">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="sidebar-section-label flex-shrink mx-2 text-[9px] font-semibold text-slate-400 uppercase tracking-widest">Admin</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>
        </div>

        <a href="/admin/users" class="sidebar-nav-item w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-500 hover:bg-slate-50 transition-all duration-200" data-tooltip="User Management">
            <i class="fas fa-users w-5 h-5 flex-shrink-0 text-slate-600"></i>
            <span class="sidebar-label text-sm font-medium text-slate-700">User Management</span>
        </a>

        <a href="/admin/institutions" class="sidebar-nav-item w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-500 hover:bg-slate-50 transition-all duration-200" data-tooltip="Institutions">
            <i class="fas fa-hospital w-5 h-5 flex-shrink-0 text-slate-600"></i>
            <span class="sidebar-label text-sm font-medium text-slate-700">Institutions</span>
        </a>

        <button class="sidebar-nav-item w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-500 transition-all duration-200" data-panel="access-control" data-tooltip="Security">
            <i class="sidebar-icon fas fa-shield-alt w-5 h-5 flex-shrink-0 text-slate-600 transition-colors duration-200"></i>
            <span class="sidebar-label text-sm font-medium text-slate-700">Security</span>
        </button>
    </nav>

    <div class="p-2 border-t border-slate-100">
        <a href="/logout" class="flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-400 hover:text-red-500 hover:bg-red-50">
            <i class="fas fa-sign-out-alt w-5"></i><span class="sidebar-label text-sm font-medium">Logout</span>
        </a>
    </div>
</aside>

<!-- ── Main Content ───────────────────────────────────────────────────────── -->
<main id="dashboard-main" class="ml-16 p-8">
    <div class="max-w-5xl mx-auto">
    <!-- Header -->
    <header class="mb-8">
        <h1 class="text-2xl font-light text-slate-800" style="font-family: 'DM Serif Display', serif;">Admin Dashboard</h1>
        <p class="text-sm text-slate-500 mt-1">Welcome back, <?= htmlspecialchars($fullName) ?></p>
    </header>

    <!-- Flash Message -->
    <?php if ($flash): ?>
    <div class="mb-6 p-4 rounded-xl animate__animated animate__fadeIn <?= $flash['type'] === 'success' ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-red-50 border border-red-200 text-red-800' ?>">
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <!-- Panels Grid -->
    <div id="panel-account" class="panel grid grid-cols-1 lg:grid-cols-3 gap-6 active">

        <!-- Account Panel -->
        <section class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Account Information</h2>

            <form method="POST" action="/dashboard/admin" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="action" value="update_profile">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">First Name</label>
                        <input type="text" name="firstname" value="<?= htmlspecialchars($admin->getFirstName() ?? '') ?>"
                               class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Middle Name</label>
                        <input type="text" name="middlename" value="<?= htmlspecialchars($admin->getMiddleName() ?? '') ?>"
                               class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Last Name</label>
                        <input type="text" name="lastname" value="<?= htmlspecialchars($admin->getLastName() ?? '') ?>"
                               class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($admin->getEmail() ?? '') ?>"
                               class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Phone</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($admin->getPhone() ?? '') ?>"
                               class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Gender</label>
                        <select name="gender" class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            <option value="">Select...</option>
                            <option value="Male" <?= ($admin->getGender() ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($admin->getGender() ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($admin->getGender() ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Age</label>
                        <input type="number" name="age" value="<?= (int) ($admin->getAge() ?? 0) ?>"
                               class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Department</label>
                        <input type="text" value="Not assigned" disabled
                               class="w-full px-4 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Additional Info</label>
                    <textarea name="extra" rows="2"
                              class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition"><?= htmlspecialchars($admin->getExtra() ?? '') ?></textarea>
                </div>

                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                    Update Profile
                </button>
            </form>
        </section>

        <!-- Quick Info Panel -->
        <aside class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl p-6 text-white">
            <h3 class="text-lg font-semibold mb-4">Quick Info</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-id-badge w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center"></i>
                    <div>
                        <p class="text-xs text-indigo-200">Admin ID</p>
                        <p class="font-medium"><?= htmlspecialchars($admin->getAdminId() ?? '—') ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-envelope w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center"></i>
                    <div>
                        <p class="text-xs text-indigo-200">Email</p>
                        <p class="font-medium truncate"><?= htmlspecialchars($admin->getEmail() ?? '—') ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-calendar w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center"></i>
                    <div>
                        <p class="text-xs text-indigo-200">Joined</p>
                        <p class="font-medium"><?= $admin->getCreatedAt() ? (($admin->getCreatedAt() instanceof DateTime) ? $admin->getCreatedAt()->format('M j, Y') : date('M j, Y', strtotime($admin->getCreatedAt()))) : '—' ?></p>
                    </div>
                </div>
            </div>
        </aside>

    </div>

    <!-- Security Panel -->
    <div id="panel-access-control" class="panel hidden">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Security</h2>
                <form method="POST" action="/dashboard/admin" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="action" value="change_password">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Current Password</label>
                        <input type="password" name="old_password" class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">New Password</label>
                        <input type="password" name="new_password" class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                    <button type="submit" class="w-full px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-lg transition-colors">Change Password</button>
                </form>
            </section>
        </div>
    </div>
</main>

<script>
$(document).ready(function() {
    // Sidebar toggle
    $('#sidebar-toggle').on('click', function() {
        $('#dashboard-sidebar').toggleClass('expanded');
    });

    // Navigation - toggle panels
    $('.sidebar-nav-item[data-panel]').on('click', function() {
        var panel = $(this).data('panel');
        if (panel) {
            $('.panel').removeClass('active animate__fadeIn').addClass('hidden');
            $('#panel-' + panel).removeClass('hidden').addClass('active animate__animated animate__fadeIn');
            $('.sidebar-nav-item').removeClass('active');
            $(this).addClass('active');
        }
    });
});
</script>

</body>
</html>
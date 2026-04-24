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
$role = $_SESSION['role'] ?? '';

if ($role !== 'ADMIN') {
    header('Location: /dashboard');
    exit;
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$admin = Admin::getUserById($user_id);

$initials = strtoupper(
    substr($admin->getFirstName(), 0, 1) .
    substr($admin->getLastName(),  0, 1)
);
$fullName = trim(
    $admin->getFirstName() . ' ' .
    $admin->getMiddleName() . ' ' .
    $admin->getLastName()
);

// Get user's institution
$institution = $admin->getInstitution();

// Get filter params
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$perPage = (int)($_GET['limit'] ?? 100);

// Get users using Admin class method
$counts = $admin->getUserCounts();
$totalUsers = (int) ($counts['total'] ?? 0);
$totalPages = ceil($totalUsers / $perPage);
$users = $admin->getUsers($filter, $search, $page, $perPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | MedHealth</title>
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
        .sidebar-label { opacity:0; transform:translateX(-6px); transition:opacity 0.2s ease 0.05s, transform 0.2s ease 0.05s; pointer-events:none; }
        #dashboard-sidebar.expanded .sidebar-label { opacity:1; transform:translateX(0); }
    </style>
</head>
<body class="min-h-screen bg-slate-50">

<aside id="dashboard-sidebar" class="fixed left-0 top-0 h-full z-40 bg-white border-r border-slate-200/80 shadow-sm flex flex-col select-none">
    <div class="flex items-center justify-between px-3 pt-5 pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-semibold"><?= htmlspecialchars($initials) ?></div>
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
            <span class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest">Admin</span>
        </div>
        <a href="/dashboard/admin" class="sidebar-nav-item w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-500 hover:bg-slate-50 transition-all duration-200">
            <i class="fas fa-home w-5 h-5 flex-shrink-0 text-slate-600"></i>
            <span class="sidebar-label text-sm font-medium text-slate-700">Dashboard</span>
        </a>
        <a href="/admin/users" class="sidebar-nav-item w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl bg-indigo-50 text-indigo-600">
            <i class="fas fa-users w-5 h-5 flex-shrink-0 text-indigo-600"></i>
            <span class="sidebar-label text-sm font-medium text-indigo-700">Users</span>
        </a>
        <a href="/admin/institutions" class="sidebar-nav-item w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-500 hover:bg-slate-50 transition-all duration-200">
            <i class="fas fa-hospital w-5 h-5 flex-shrink-0 text-slate-600"></i>
            <span class="sidebar-label text-sm font-medium text-slate-700">Institutions</span>
        </a>
    </nav>
    <div class="p-2 border-t border-slate-100">
        <a href="/logout" class="flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-slate-400 hover:text-red-500 hover:bg-red-50">
            <i class="fas fa-sign-out-alt w-5"></i><span class="sidebar-label text-sm font-medium">Logout</span>
        </a>
    </div>
</aside>

<main class="ml-16 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-light text-slate-800" style="font-family: 'DM Serif Display', serif;">User Management</h1>
                <p class="text-sm text-slate-500 mt-1">
                    <?php if ($institution): ?>
                        <span class="text-indigo-600"><?= htmlspecialchars($institution['name']) ?></span> —
                    <?php endif; ?>
                    Manage all system users
                </p>
            </div>
            <a href="/admin/users/create" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Add User
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-medium text-slate-400 uppercase">Total Users</p>
                <p class="text-2xl font-semibold text-slate-800"><?= number_format($counts['total']) ?></p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-medium text-slate-400 uppercase">Patients</p>
                <p class="text-2xl font-semibold text-slate-800"><?= number_format($counts['patients']) ?></p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-medium text-slate-400 uppercase">Staff</p>
                <p class="text-2xl font-semibold text-slate-800"><?= number_format($counts['staff']) ?></p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-medium text-slate-400 uppercase">Admins</p>
                <p class="text-2xl font-semibold text-slate-800"><?= number_format($counts['admins']) ?></p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
            <form method="GET" class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2">
                    <a href="/admin/users?<?= http_build_query(array_diff_key($_GET, ['filter' => ''])) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors <?= !$filter || $filter === 'all' ? 'bg-indigo-100 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' ?>">All</a>
                    <a href="/admin/users?<?= http_build_query(array_merge($_GET, ['filter' => 'patients'])) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors <?= $filter === 'patients' ? 'bg-indigo-100 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' ?>">Patients</a>
                    <a href="/admin/users?<?= http_build_query(array_merge($_GET, ['filter' => 'staff'])) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors <?= $filter === 'staff' ? 'bg-indigo-100 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' ?>">Staff</a>
                    <a href="/admin/users?<?= http_build_query(array_merge($_GET, ['filter' => 'admins'])) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors <?= $filter === 'admins' ? 'bg-indigo-100 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' ?>">Admins</a>
                </div>
                <div class="flex-1">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name or email..."
                           class="w-full max-w-xs px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-slate-500">Show:</span>
                    <?php foreach ([25, 50, 100, 250] as $count): ?>
                        <a href="?<?= http_build_query(array_merge($_GET, ['limit' => $count, 'page' => 1])) ?>" class="px-2 py-1 rounded text-xs font-medium transition-colors <?= $perPage === $count ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>"><?= $count ?></a>
                    <?php endforeach; ?>
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-lg transition-colors">Search</button>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Role</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Joined</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">No users found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <?php
                            $roleColors = [
                                'PATIENT' => 'bg-blue-100 text-blue-700',
                                'PHYSICIAN' => 'bg-green-100 text-green-700',
                                'NURSE' => 'bg-purple-100 text-purple-700',
                                'PHARMACIST' => 'bg-amber-100 text-amber-700',
                                'ADMIN' => 'bg-red-100 text-red-700',
                            ];
                            $roleColor = $roleColors[$user['role']] ?? 'bg-slate-100 text-slate-700';
                            ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-medium">
                                            <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                                        </div>
                                        <span class="font-medium text-slate-800"><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600"><?= htmlspecialchars($user['email'] ?? '—') ?></td>
                                <td class="px-4 py-3 text-slate-600"><?= htmlspecialchars($user['phone'] ?? '—') ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium <?= $roleColor ?>"><?= htmlspecialchars($user['role']) ?></span>
                                </td>
                                <td class="px-4 py-3 text-slate-600"><?= $user['created_at'] ? date('M j, Y', strtotime($user['created_at'])) : '—' ?></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="/admin/users/view?id=<?= $user['id'] ?>" class="text-indigo-600 hover:text-indigo-800 mr-3"><i class="fas fa-eye"></i></a>
                                    <a href="/admin/users/edit?id=<?= $user['id'] ?>" class="text-slate-400 hover:text-slate-600 mr-3"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="flex items-center justify-between mt-4 px-4 py-3 bg-white border border-slate-200 rounded-xl">
            <p class="text-sm text-slate-500">
                Showing <?= (($page - 1) * $perPage) + 1 ?> - <?= min($page * $perPage, $totalUsers) ?> of <?= $totalUsers ?>
            </p>
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Previous</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $i === $page ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Next</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
$(document).ready(function() {
    $('#sidebar-toggle').on('click', function() {
        $('#dashboard-sidebar').toggleClass('expanded');
    });
});
</script>

</body>
</html>
<?php
// Determine the current page for active highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['user_name'] ?? 'Admin User'; 
$initials = strtoupper(substr($userName, 0, 2));

function navClass($page, $current) {
    $base = "flex items-center px-6 py-3.5 my-1 mx-2 rounded-lg transition-all duration-200 group ";
    // Check if the current page matches the link
    if ($current === $page) {
        return $base . "bg-orange-500 text-white shadow-lg shadow-orange-500/30";
    }
    return $base . "text-slate-400 hover:bg-slate-800 hover:text-white";
}
?>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-72 bg-slate-900 text-white transform -translate-x-full transition-transform duration-300 ease-in-out md:relative md:translate-x-0 flex flex-col h-screen border-r border-slate-800">
    
    <div class="h-20 flex-shrink-0 flex items-center px-8 border-b border-slate-800 bg-slate-900">
        <div class="flex items-center gap-3">
            <div class="bg-gradient-to-tr from-orange-500 to-red-500 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <span class="text-xl font-bold tracking-wide font-inter">Snack<span class="text-orange-500">Dash</span></span>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto py-6">
        <div class="px-4 mb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider font-inter">Menu</div>
        
        <ul>
            <li>
                <a href="../../food-ordering-dashboard/public/index.php" class="<?= navClass('index.php', $currentPage) ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="../../food-ordering-dashboard/public/products.php" class="<?= navClass('products.php', $currentPage) ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Products
                </a>
            </li>
            <li>
                <a href="../../food-ordering-dashboard/public/orders.php" class="<?= navClass('orders.php', $currentPage) ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Orders
                </a>
            </li>
        </ul>
        
        <div class="px-4 mt-8 mb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider font-inter">System</div>
        <ul>
            <li>
                <a href="../../food-ordering-dashboard/public/users.php" class="<?= navClass('users.php', $currentPage) ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Users
                </a>
            </li>
            <li>
                <a href="../../food-ordering-dashboard/public/settings.php" class="<?= navClass('settings.php', $currentPage) ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Settings
                </a>
            </li>
        </ul>
    </nav>

    <div class="flex-shrink-0 p-4 border-t border-slate-800 bg-slate-900">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-400 to-indigo-500 flex items-center justify-center text-white font-bold shadow-lg">
                <?= $initials ?>
            </div>
            <div class="overflow-hidden">
                <p class="text-sm font-medium text-white truncate"><?= htmlspecialchars($userName) ?></p>
                <p class="text-xs text-slate-400">admin@snackdash.com</p>
            </div>
        </div>
        <a href="../../food-ordering-dashboard/public/logout.php" class="flex items-center justify-center w-full px-4 py-2 text-sm text-slate-300 bg-slate-800 hover:bg-slate-700 hover:text-white rounded-lg transition-colors border border-slate-700">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            Sign Out
        </a>
    </div>
</aside>
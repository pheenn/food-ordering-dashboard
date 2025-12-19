<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 w-full font-inter">
    
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-4 md:px-8 sticky top-0 z-20 shadow-sm">
        <div class="flex items-center gap-3">
            <button id="sidebarToggle" class="md:hidden text-slate-500 hover:text-slate-700 focus:outline-none transition-transform active:scale-95 p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div>
                <h2 class="text-lg md:text-xl font-bold text-slate-800 tracking-tight">Account Settings</h2>
                <p class="text-xs text-slate-500 font-medium hidden md:block">Manage your profile and security</p>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 md:px-6 py-8 max-w-5xl">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Navigation / Info -->
            <div class="lg:col-span-1 space-y-6">
                <!-- User Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-orange-400 to-red-500"></div>
                    <div class="relative z-10 -mt-2">
                        <?php 
                            $initials = strtoupper(substr($user['name'], 0, 2));
                        ?>
                        <div class="mx-auto h-24 w-24 rounded-full bg-white p-1.5 shadow-lg">
                            <div class="h-full w-full rounded-full bg-slate-900 flex items-center justify-center text-2xl font-bold text-white">
                                <?= $initials ?>
                            </div>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-800"><?= htmlspecialchars($user['name']) ?></h3>
                        <p class="text-sm text-slate-500 font-mono">@<?= htmlspecialchars($user['username']) ?></p>
                        <span class="inline-block mt-3 px-3 py-1 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full border border-indigo-100 uppercase tracking-wide">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </div>
                </div>

                <!-- Navigation Tabs (Visual only for this simple page) -->
                <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-4 font-bold text-slate-800 border-b border-slate-50 text-sm">Quick Links</div>
                    <nav class="flex flex-col p-2 space-y-1">
                        <a href="#profile" class="flex items-center px-4 py-3 bg-slate-50 text-orange-600 font-bold rounded-xl transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            General Profile
                        </a>
                        <a href="#security" class="flex items-center px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-slate-700 font-medium rounded-xl transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Security & Password
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Right Column: Forms -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Profile Section -->
                <section id="profile" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Profile Information</h3>
                    </div>
                    <form action="../../food-ordering-dashboard/public/settings.php?action=updateProfile" method="POST" class="p-6 space-y-5">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Full Name</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Username</label>
                                <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" required>
                            </div>
                        </div>

                        <div class="pt-2 text-right">
                            <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-slate-800 hover:bg-slate-900 rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5">
                                Update Profile
                            </button>
                        </div>
                    </form>
                </section>

                <!-- Security Section -->
                <section id="security" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-50 flex justify-between items-center bg-orange-50/50">
                        <h3 class="font-bold text-slate-800">Change Password</h3>
                        <span class="text-xs text-orange-600 font-bold bg-orange-100 px-2 py-1 rounded">Secure</span>
                    </div>
                    <form action="../../food-ordering-dashboard/public/settings.php?action=updatePassword" method="POST" class="p-6 space-y-5">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Current Password</label>
                            <input type="password" name="current_password" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" placeholder="Enter current password" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 border-t border-slate-100 pt-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">New Password</label>
                                <input type="password" name="new_password" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" placeholder="New password" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Confirm Password</label>
                                <input type="password" name="confirm_password" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" placeholder="Confirm new password" required>
                            </div>
                        </div>

                        <div class="pt-2 text-right">
                            <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5">
                                Change Password
                            </button>
                        </div>
                    </form>
                </section>

                <!-- System Info (Static) -->
                <div class="text-center text-slate-400 text-xs py-4">
                    <p>SnackDash v1.0.0 &copy; <?= date('Y') ?></p>
                    <p>Running on PHP <?= phpversion() ?></p>
                </div>

            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
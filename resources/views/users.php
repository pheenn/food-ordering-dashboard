<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 w-full font-inter">
    
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-4 md:px-8 sticky top-0 z-20 shadow-sm">
        <div class="flex items-center gap-3 md:gap-4">
            <button id="sidebarToggle" class="md:hidden text-slate-500 hover:text-slate-700 focus:outline-none transition-transform active:scale-95 p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div>
                <h2 class="text-lg md:text-xl font-bold text-slate-800 tracking-tight">
                    <span class="md:hidden">Users</span>
                    <span class="hidden md:inline">User Management</span>
                </h2>
                <p class="text-xs text-slate-500 font-medium ">Control system access and roles</p>
            </div>
        </div>
        
        <button onclick="openModal('add')" class="flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 md:px-5 md:py-2.5 rounded-xl font-bold text-xs md:text-sm shadow-lg shadow-slate-500/20 transition-all transform hover:-translate-y-0.5 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            <span class="hidden md:inline">Add New User</span>
            <span class="md:hidden">Add User</span>
        </button>
    </header>

    <div class="container mx-auto px-4 md:px-6 py-8 max-w-7xl">
        
        <!-- Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-6">
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm flex items-center">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <div class="text-2xl font-bold text-slate-800"><?= count($users) ?></div>
                    <div class="text-xs text-slate-500 font-bold uppercase tracking-wide">Total Users</div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">User Profile</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <?php foreach ($users as $u): ?>
                        <?php 
                            $initials = strtoupper(substr($u['name'], 0, 2));
                            $colors = ['bg-indigo-500', 'bg-rose-500', 'bg-emerald-500', 'bg-amber-500', 'bg-sky-500'];
                            $avatarColor = $colors[$u['id'] % count($colors)];
                            $isMe = ($_SESSION['user_id'] == $u['id']);

                            // Role Styles
                            $roleClass = match($u['role']) {
                                'admin' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                                'customer' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                default => 'bg-slate-50 text-slate-700 border-slate-100'
                            };
                            $dotClass = match($u['role']) {
                                'admin' => 'bg-indigo-500',
                                'customer' => 'bg-emerald-500',
                                default => 'bg-slate-500'
                            };
                        ?>
                        <tr class="group hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 align-middle">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full <?= $avatarColor ?> flex items-center justify-center text-xs font-bold text-white shadow-sm ring-2 ring-white mr-3">
                                        <?= $initials ?>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800 flex items-center gap-2">
                                            <?= htmlspecialchars($u['name']) ?>
                                            <?php if($isMe): ?>
                                                <span class="text-[10px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded border border-slate-200">YOU</span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-xs text-slate-400 font-mono">@<?= htmlspecialchars($u['username']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border <?= $roleClass ?>">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 <?= $dotClass ?>"></span>
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-md">Active</span>
                            </td>
                            <td class="px-6 py-4 align-middle text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick='openModal("edit", <?= json_encode($u) ?>)' class="p-2 text-slate-400 hover:text-orange-500 hover:bg-orange-50 rounded-lg transition-all" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    
                                    <?php if(!$isMe): ?>
                                    <button onclick="confirmDelete(<?= $u['id'] ?>)" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Unified User Modal -->
<div id="userModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
    
    <div class="relative bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden transform transition-all scale-100">
        <div class="px-6 py-4 border-b border-slate-100 bg-white flex justify-between items-center">
            <h2 id="modalTitle" class="text-lg font-bold text-slate-800">New User</h2>
            <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="userForm" action="" method="POST" class="p-6">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <input type="hidden" name="id" id="userId"> <!-- For Update -->
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Full Name</label>
                    <input type="text" name="name" id="name" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 transition-all" placeholder="John Doe" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Username</label>
                    <input type="text" name="username" id="username" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 transition-all" placeholder="johndoe" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Role</label>
                    <select name="role" id="role" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 transition-all cursor-pointer">
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                        <option value="customer">Customer</option> <!-- Added Customer Option -->
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" class="w-full pl-4 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 transition-all" placeholder="••••••••">
                        <!-- Password Toggle -->
                        <button type="button" onclick="toggleModalPassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg id="modalEyeOpen" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg id="modalEyeClosed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        </button>
                    </div>
                    <p id="passwordHint" class="text-[10px] text-slate-400 mt-1 hidden">Leave blank to keep current password.</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors">Cancel</button>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-slate-800 hover:bg-slate-900 rounded-xl shadow-lg transition-colors">Save User</button>
            </div>
        </form>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteForm" method="POST" action="../../food-ordering-dashboard/public/users.php?action=delete">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input type="hidden" name="id" id="deleteInputId">
</form>

<script>
    function toggleModalPassword() {
        const input = document.getElementById('password');
        const eyeOpen = document.getElementById('modalEyeOpen');
        const eyeClosed = document.getElementById('modalEyeClosed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        }
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Delete User?',
            text: "This user will lose access to the system immediately.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: 'Yes, delete user',
            customClass: {
                popup: 'rounded-2xl',
                title: 'font-bold text-slate-800',
                confirmButton: 'rounded-lg px-6 py-2.5 font-bold',
                cancelButton: 'rounded-lg px-6 py-2.5 font-bold text-slate-600'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteInputId').value = id;
                document.getElementById('deleteForm').submit();
            }
        });
    }

    function openModal(mode, user = null) {
        const modal = document.getElementById('userModal');
        const form = document.getElementById('userForm');
        const title = document.getElementById('modalTitle');
        const passwordInput = document.getElementById('password');
        const passwordHint = document.getElementById('passwordHint');
        
        modal.classList.remove('hidden');
        
        // Reset password visibility state when opening modal
        passwordInput.type = 'password';
        document.getElementById('modalEyeOpen').classList.add('hidden');
        document.getElementById('modalEyeClosed').classList.remove('hidden');
        
        if (mode === 'edit' && user) {
            title.textContent = 'Edit User';
            form.action = '../../food-ordering-dashboard/public/users.php?action=update';
            
            document.getElementById('userId').value = user.id;
            document.getElementById('name').value = user.name;
            document.getElementById('username').value = user.username;
            document.getElementById('role').value = user.role;
            
            passwordInput.removeAttribute('required');
            passwordInput.placeholder = "Leave blank to keep current";
            passwordHint.classList.remove('hidden');
        } else {
            title.textContent = 'New User';
            form.action = '../../food-ordering-dashboard/public/users.php?action=store';
            form.reset();
            document.getElementById('userId').value = '';
            
            passwordInput.setAttribute('required', 'required');
            passwordInput.placeholder = "••••••••";
            passwordHint.classList.add('hidden');
        }
    }

    function closeModal() {
        document.getElementById('userModal').classList.add('hidden');
    }
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
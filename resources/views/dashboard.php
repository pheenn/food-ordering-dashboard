<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 w-full relative font-inter">
    
    <!-- Modern Top Bar -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-8 sticky top-0 z-20">
        <div class="flex items-center gap-4">
            <button id="sidebarToggle" class="md:hidden text-slate-500 hover:text-slate-700 focus:outline-none transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">Dashboard</h2>
                <p class="text-xs text-slate-500 font-medium"><?= date('l, F j, Y') ?></p>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <!-- Notification Bell -->
            <button class="relative p-2 text-slate-400 hover:text-orange-500 transition-colors">
                <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white animate-pulse"></span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            </button>
            
            <!-- User Profile -->
            <div class="flex items-center gap-3 pl-6 border-l border-slate-200">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-700">Admin User</p>
                    <p class="text-xs text-slate-500">Super Admin</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-orange-400 to-red-500 p-0.5 shadow-md">
                    <div class="h-full w-full rounded-full bg-white flex items-center justify-center">
                        <span class="font-bold text-orange-600 text-sm">AD</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-6 py-8 max-w-7xl">
        
        <!-- Welcome Banner -->
        <div class="bg-slate-900 rounded-2xl p-8 mb-10 shadow-xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -mr-16 -mt-10 animate-blob"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -ml-16 -mb-10 animate-blob animation-delay-2000"></div>
            
            <div class="relative z-10 flex justify-between items-end">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Welcome back, Admin! 👋</h1>
                    <p class="text-slate-300 max-w-xl">Here's what's happening with your store today. You have <span class="text-orange-400 font-bold"><?= count($recentOrders) ?> new orders</span> to review.</p>
                </div>
<button onclick="window.location.href='../../food-ordering-dashboard/public/products.php'"  class="hidden md:flex items-center gap-2 bg-white text-slate-900 px-5 py-2.5 rounded-lg font-bold text-sm hover:bg-orange-50 transition-colors shadow-lg">
                    <span>Manage Products</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </div>

        <!-- KPI Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Revenue Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Revenue</p>
                        <h3 class="text-2xl font-extrabold text-slate-800 mt-1">₱<?= number_format($stats['revenue'], 2) ?></h3>
                    </div>
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="flex items-center text-xs">
                    <span class="text-emerald-500 font-bold flex items-center bg-emerald-50 px-1.5 py-0.5 rounded">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        +12.5%
                    </span>
                    <span class="text-slate-400 ml-2">from last month</span>
                </div>
            </div>

            <!-- Orders Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Orders</p>
                        <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?= $stats['orders'] ?></h3>
                    </div>
                    <div class="p-2 bg-orange-50 text-orange-600 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                </div>
                <div class="flex items-center text-xs">
                    <span class="text-emerald-500 font-bold flex items-center bg-emerald-50 px-1.5 py-0.5 rounded">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        +4.2%
                    </span>
                    <span class="text-slate-400 ml-2">from last month</span>
                </div>
            </div>

            <!-- Products Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Active Products</p>
                        <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?= $stats['products'] ?></h3>
                    </div>
                    <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>
                <div class="flex items-center text-xs">
                    <span class="text-slate-400">Inventory Status:</span>
                    <span class="text-blue-600 font-bold ml-1">Healthy</span>
                </div>
            </div>

            <!-- Low Stock Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Low Stock Alerts</p>
                        <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?= $stats['low_stock'] ?></h3>
                    </div>
                    <div class="p-2 bg-red-50 text-red-600 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                </div>
                <div class="flex items-center text-xs">
                    <?php if($stats['low_stock'] > 0): ?>
                        <span class="text-red-500 font-bold flex items-center bg-red-50 px-1.5 py-0.5 rounded animate-pulse">
                            Action Required
                        </span>
                    <?php else: ?>
                        <span class="text-emerald-500 font-bold">All Good</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Content Split -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Chart Section -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Revenue Analytics</h3>
                        <p class="text-sm text-slate-400">Income performance over the last 7 days</p>
                    </div>
                    <div class="bg-slate-50 p-1 rounded-lg flex text-xs font-semibold">
                        <button class="px-3 py-1 bg-white shadow-sm rounded-md text-slate-800">7 Days</button>
                        <button class="px-3 py-1 text-slate-500 hover:text-slate-800">30 Days</button>
                    </div>
                </div>
                <div class="relative flex-1 min-h-[300px] w-full">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Recent Orders Widget -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Recent Orders</h3>
                    <a href="../../food-ordering-dashboard/public/orders.php" class="text-xs font-bold text-orange-500 hover:text-orange-600 tracking-wide uppercase">View All</a>
                </div>
                
                <div class="flex-1 overflow-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 sticky top-0">
                            <tr>
                                <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php foreach ($recentOrders as $order): ?>
                            <?php 
                                $statusStyles = match($order['status']) {
                                    'completed' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-500'],
                                    'pending' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'dot' => 'bg-amber-500'],
                                    'cancelled' => ['bg' => 'bg-rose-100', 'text' => 'text-rose-700', 'dot' => 'bg-rose-500'],
                                    default => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'dot' => 'bg-slate-500']
                                };
                                $initials = strtoupper(substr($order['customer_name'], 0, 2));
                                // Generate a deterministic color based on name length for avatar
                                $colors = ['bg-blue-500', 'bg-purple-500', 'bg-pink-500', 'bg-indigo-500', 'bg-teal-500'];
                                $avatarColor = $colors[strlen($order['customer_name']) % count($colors)];
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors group cursor-pointer">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-9 w-9 rounded-full <?= $avatarColor ?> flex items-center justify-center text-xs font-bold text-white shadow-sm ring-2 ring-white mr-3">
                                            <?= $initials ?>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-700 group-hover:text-orange-600 transition-colors"><?= htmlspecialchars($order['customer_name']) ?></p>
                                            <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wide"><?= date('M d, H:i', strtotime($order['created_at'])) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold <?= $statusStyles['bg'] ?> <?= $statusStyles['text'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $statusStyles['dot'] ?> mr-1.5"></span>
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-sm font-bold text-slate-700 font-mono">₱<?= number_format($order['total_amount'], 2) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart');
        if (ctx) {
            // Premium Gradient Styling
            const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(249, 115, 22, 0.5)'); // Orange 500 opacity
            gradient.addColorStop(1, 'rgba(249, 115, 22, 0.0)'); // Fade to transparent

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($chartLabels) ?>,
                    datasets: [{
                        label: 'Revenue',
                        data: <?= json_encode($chartValues) ?>,
                        borderColor: '#f97316', // Orange 500
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#f97316',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.4, // Luxuriously smooth curves
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleColor: '#e2e8f0',
                            bodyColor: '#ffffff',
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { 
                                color: '#f1f5f9',
                                borderDash: [5, 5]
                            },
                            ticks: { 
                                color: '#94a3b8', 
                                font: { family: 'Inter', size: 11 },
                                callback: function(value) {
                                    return '₱' + value;
                                }
                            },
                            border: { display: false }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { 
                                color: '#94a3b8', 
                                font: { family: 'Inter', size: 11 } 
                            },
                            border: { display: false }
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    }
                }
            });
        }
    });
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
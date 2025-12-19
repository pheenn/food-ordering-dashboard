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
                <h2 class="text-lg md:text-xl font-bold text-slate-800 tracking-tight">Order Management</h2>
                <p class="text-xs text-slate-500 font-medium hidden md:block">Process new orders and track status</p>
            </div>
        </div>
        
        <button onclick="openWizard()" class="flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl font-bold text-xs md:text-sm shadow-lg shadow-slate-900/20 transition-all transform hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Create Order</span>
        </button>
    </header>

    <div class="container mx-auto px-4 md:px-6 py-8 max-w-7xl">

        <!-- Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm flex items-center">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <div class="text-2xl font-bold text-slate-800"><?= count(array_filter($orders, fn($o) => $o['status'] === 'completed')) ?></div>
                    <div class="text-xs text-slate-500 font-bold uppercase tracking-wide">Completed</div>
                </div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm flex items-center">
                <div class="p-3 bg-amber-50 text-amber-600 rounded-lg mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <div class="text-2xl font-bold text-slate-800"><?= count(array_filter($orders, fn($o) => $o['status'] === 'pending')) ?></div>
                    <div class="text-xs text-slate-500 font-bold uppercase tracking-wide">Pending</div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Order ID</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4 text-center">Items</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Total</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <?php foreach ($orders as $order): ?>
                        <?php 
                            $statusClass = match($order['status']) {
                                'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                'cancelled' => 'bg-red-50 text-red-700 border-red-100',
                                default => 'bg-slate-50 text-slate-700 border-slate-100'
                            };
                        ?>
                        <tr class="group hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 align-middle">
                                <span class="text-sm font-mono text-slate-500">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                <div class="text-[10px] text-slate-400"><?= date('M d, Y', strtotime($order['created_at'])) ?></div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">
                                        <?= strtoupper(substr($order['customer_name'], 0, 1)) ?>
                                    </div>
                                    <span class="text-sm font-bold text-slate-800"><?= htmlspecialchars($order['customer_name']) ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle text-center">
                                <span class="bg-slate-100 text-slate-600 text-xs font-bold px-2 py-1 rounded border border-slate-200"><?= $order['item_count'] ?></span>
                            </td>
                            <td class="px-6 py-4 align-middle text-center">
                                <form action="../../food-ordering-dashboard/public/orders.php?action=updateStatus" method="POST" class="inline-block">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <input type="hidden" name="id" value="<?= $order['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" class="text-xs font-bold border-0 rounded-full px-2 py-1 cursor-pointer focus:ring-0 <?= $statusClass ?>">
                                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 align-middle text-right">
                                <span class="text-sm font-bold text-slate-700">₱<?= number_format($order['total_amount'], 2) ?></span>
                            </td>
                            <td class="px-6 py-4 align-middle text-right">
                                <button onclick="confirmDelete(<?= $order['id'] ?>)" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Multi-Step Create Wizard -->
<div id="orderWizard" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeWizard()"></div>
    
    <div class="relative bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-slate-800">New Order</h2>
                <p class="text-xs text-slate-500">Step <span id="currentStepNum">1</span> of 3</p>
            </div>
            <button onclick="closeWizard()" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="w-full bg-slate-100 h-1.5">
            <div id="progressBar" class="bg-orange-500 h-1.5 transition-all duration-300" style="width: 33%"></div>
        </div>
        
        <form action="../../food-ordering-dashboard/public/orders.php?action=store" method="POST" id="wizardForm" class="flex-1 overflow-y-auto flex flex-col">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="p-8 flex-1">
                
                <!-- Step 1: Customer Details -->
                <div id="step1" class="step-content space-y-6">
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-50 text-blue-500 mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Who is this order for?</h3>
                        <p class="text-sm text-slate-500">Select a registered customer</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Select Customer</label>
                        <select name="customer_name" id="customerSelect" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all cursor-pointer">
                            <option value="">-- Choose Customer --</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= htmlspecialchars($c['name']) ?>"><?= htmlspecialchars($c['name']) ?> (@<?= htmlspecialchars($c['username']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <?php if(empty($customers)): ?>
                            <p class="text-xs text-red-500 mt-2">No customers found. Please add a user with 'Customer' role first.</p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Initial Status</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="pending" class="peer sr-only" checked>
                                <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700 transition-all text-center">
                                    <span class="font-bold text-sm">Pending</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="completed" class="peer sr-only">
                                <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition-all text-center">
                                    <span class="font-bold text-sm">Completed</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Add Items -->
                <div id="step2" class="step-content hidden space-y-4">
                    <div class="flex justify-between items-end mb-4 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Add Products</h3>
                            <p class="text-sm text-slate-500">Build the order basket</p>
                        </div>
                        <button type="button" onclick="addProductRow()" class="text-sm font-bold text-orange-600 hover:text-orange-700 bg-orange-50 px-3 py-1.5 rounded-lg transition-colors">+ Add Item</button>
                    </div>

                    <div id="itemsContainer" class="space-y-3 max-h-[300px] overflow-y-auto pr-2">
                        <!-- Initial Row -->
                        <div class="flex gap-3 items-start product-row bg-slate-50 p-3 rounded-lg border border-slate-100 group">
                            <div class="flex-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Product</label>
                                <select name="product_id[]" onchange="updatePrice(this)" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    <option value="" data-price="0">Select Product</option>
                                    <?php foreach ($products as $p): ?>
                                    <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>">
                                        <?= htmlspecialchars($p['name']) ?> (₱<?= $p['price'] ?>) - Stock: <?= $p['stock'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="w-20">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Qty</label>
                                <input type="number" name="quantity[]" min="1" value="1" onchange="updateTotal()" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm text-center focus:outline-none focus:border-orange-500">
                            </div>
                            <div class="w-24 text-right">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Total</label>
                                <div class="pt-2 font-mono text-sm font-bold text-slate-700 line-total">₱0.00</div>
                            </div>
                            <button type="button" onclick="removeRow(this)" class="mt-6 text-slate-300 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="text-right pt-2">
                         <span class="text-xs text-slate-500 uppercase font-bold mr-2">Running Total:</span>
                         <span class="text-xl font-bold text-slate-800" id="runningTotal">₱0.00</span>
                    </div>
                </div>

                <!-- Step 3: Review -->
                <div id="step3" class="step-content hidden text-center space-y-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-50 text-emerald-500 mb-2 animate-bounce">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-slate-800">Ready to Submit?</h3>
                    <p class="text-slate-500">Please review the details below.</p>
                    
                    <div class="bg-slate-50 rounded-xl p-6 text-left border border-slate-200 max-w-sm mx-auto">
                        <div class="flex justify-between mb-2">
                            <span class="text-xs text-slate-500 uppercase font-bold">Customer</span>
                            <span class="text-sm font-bold text-slate-800" id="reviewCustomer">...</span>
                        </div>
                        <div class="flex justify-between mb-4 pb-4 border-b border-slate-200">
                            <span class="text-xs text-slate-500 uppercase font-bold">Status</span>
                            <span class="text-sm font-bold text-slate-800" id="reviewStatus">...</span>
                        </div>
                        <div class="space-y-1 mb-4" id="reviewItems">
                            <!-- Items injected via JS -->
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-200">
                            <span class="text-sm font-bold text-slate-800">Grand Total</span>
                            <span class="text-lg font-bold text-orange-600" id="reviewTotal">₱0.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Navigation -->
            <div class="px-6 py-4 bg-white border-t border-slate-100 flex justify-between items-center">
                <button type="button" id="prevBtn" onclick="changeStep(-1)" class="hidden px-5 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">Back</button>
                <div class="ml-auto flex gap-3">
                     <button type="button" onclick="closeWizard()" class="px-5 py-2 text-sm font-bold text-slate-400 hover:text-slate-600">Cancel</button>
                     <button type="button" id="nextBtn" onclick="changeStep(1)" class="px-8 py-2 text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 rounded-lg shadow-lg transition-all">Next Step</button>
                     <button type="submit" id="submitBtn" class="hidden px-8 py-2 text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg shadow-lg transition-all">Confirm Order</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" action="../../food-ordering-dashboard/public/orders.php?action=delete">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input type="hidden" name="id" id="deleteInputId">
</form>

<script>
    // --- Wizard Logic ---
    let currentStep = 1;

    function openWizard() {
        document.getElementById('orderWizard').classList.remove('hidden');
        resetWizard();
    }

    function closeWizard() {
        document.getElementById('orderWizard').classList.add('hidden');
    }

    function resetWizard() {
        currentStep = 1;
        showStep(1);
        document.getElementById('wizardForm').reset();
        // Reset rows to 1
        const container = document.getElementById('itemsContainer');
        const firstRow = container.querySelector('.product-row').cloneNode(true);
        container.innerHTML = '';
        container.appendChild(firstRow);
        updateTotal();
    }

    function changeStep(n) {
        if (n === 1 && !validateStep(currentStep)) return;
        
        currentStep += n;
        showStep(currentStep);
    }

    function showStep(n) {
        // Hide all steps
        document.querySelectorAll('.step-content').forEach(el => el.classList.add('hidden'));
        // Show current
        document.getElementById('step' + n).classList.remove('hidden');
        
        // Update Header
        document.getElementById('currentStepNum').innerText = n;
        
        // Update Progress Bar
        const bar = document.getElementById('progressBar');
        if (n === 1) bar.style.width = '33%';
        if (n === 2) bar.style.width = '66%';
        if (n === 3) {
            bar.style.width = '100%';
            populateReview();
        }

        // Buttons
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        if (n === 1) {
            prevBtn.classList.add('hidden');
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        } else if (n === 2) {
            prevBtn.classList.remove('hidden');
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        } else if (n === 3) {
            prevBtn.classList.remove('hidden');
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        }
    }

    function validateStep(n) {
        if (n === 1) {
            const customer = document.getElementById('customerSelect').value;
            if (!customer) {
                Swal.fire({ icon: 'error', title: 'Oops...', text: 'Please select a customer first!', toast: true, position: 'top-end', timer: 3000, showConfirmButton: false });
                return false;
            }
        }
        if (n === 2) {
            // Check if at least one product is selected and valid
            let hasProduct = false;
            const rows = document.querySelectorAll('.product-row');
            rows.forEach(row => {
                if (row.querySelector('select').value) hasProduct = true;
            });
            
            if (!hasProduct) {
                Swal.fire({ icon: 'error', title: 'Empty Cart', text: 'Please add at least one product.', toast: true, position: 'top-end', timer: 3000, showConfirmButton: false });
                return false;
            }
        }
        return true;
    }

    function populateReview() {
        // Customer
        const customerSelect = document.getElementById('customerSelect');
        document.getElementById('reviewCustomer').textContent = customerSelect.options[customerSelect.selectedIndex].text;
        
        // Status
        const status = document.querySelector('input[name="status"]:checked').value;
        document.getElementById('reviewStatus').textContent = status.charAt(0).toUpperCase() + status.slice(1);
        
        // Items
        const itemsContainer = document.getElementById('reviewItems');
        itemsContainer.innerHTML = '';
        let grandTotal = 0;

        const rows = document.querySelectorAll('.product-row');
        rows.forEach(row => {
            const select = row.querySelector('select');
            const qty = row.querySelector('input').value;
            
            if (select.value) {
                const name = select.options[select.selectedIndex].dataset.name;
                const price = parseFloat(select.options[select.selectedIndex].dataset.price);
                const total = price * qty;
                grandTotal += total;

                const div = document.createElement('div');
                div.className = 'flex justify-between text-xs';
                div.innerHTML = `<span class="text-slate-500">${qty}x ${name}</span><span class="text-slate-800 font-mono">₱${total.toFixed(2)}</span>`;
                itemsContainer.appendChild(div);
            }
        });
        
        document.getElementById('reviewTotal').textContent = '₱' + grandTotal.toFixed(2);
    }

    // --- Product Rows Logic ---
    function addProductRow() {
        const container = document.getElementById('itemsContainer');
        const row = container.querySelector('.product-row').cloneNode(true);
        row.querySelector('select').value = "";
        row.querySelector('input').value = "1";
        row.querySelector('.line-total').textContent = "₱0.00";
        container.appendChild(row);
        // Scroll to bottom
        container.scrollTop = container.scrollHeight;
    }

    function removeRow(btn) {
        const container = document.getElementById('itemsContainer');
        if (container.children.length > 1) {
            btn.closest('.product-row').remove();
            updateTotal();
        }
    }

    function updatePrice(select) {
        updateTotal();
    }

    function updateTotal() {
        let grandTotal = 0;
        const rows = document.querySelectorAll('.product-row');
        rows.forEach(row => {
            const select = row.querySelector('select');
            const qtyInput = row.querySelector('input');
            const lineTotalEl = row.querySelector('.line-total');
            
            const price = parseFloat(select.options[select.selectedIndex].dataset.price || 0);
            const qty = parseInt(qtyInput.value || 0);
            const lineTotal = price * qty;
            
            lineTotalEl.textContent = '₱' + lineTotal.toFixed(2);
            grandTotal += lineTotal;
        });
        document.getElementById('runningTotal').textContent = '₱' + grandTotal.toFixed(2);
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Delete Order?',
            text: "This cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Delete',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-lg px-6 py-2.5 font-bold', cancelButton: 'rounded-lg px-6 py-2.5 font-bold' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteInputId').value = id;
                document.getElementById('deleteForm').submit();
            }
        });
    }
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
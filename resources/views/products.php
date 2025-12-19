<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 w-full font-inter">
    
    <!-- Top Header -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-8 sticky top-0 z-20 shadow-sm">
        <div class="flex items-center gap-4">
            <button id="sidebarToggle" class="md:hidden text-slate-500 hover:text-slate-700 focus:outline-none transition-transform active:scale-95">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">Product Inventory</h2>
                <p class="text-xs text-slate-500 font-medium">Manage catalog, pricing, and stock</p>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex items-center gap-3">
            <button onclick="openModal('add')" class="hidden sm:flex items-center gap-2 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-orange-500/20 transition-all transform hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Product
            </button>
            <!-- Mobile Add Button -->
            <button onclick="openModal('add')" class="sm:hidden flex items-center justify-center w-10 h-10 bg-orange-500 text-white rounded-full shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </button>
        </div>
    </header>

    <div class="container mx-auto px-6 py-8 max-w-7xl">
        
        <!-- Search & Filter Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
            <div class="relative w-full sm:w-96 group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400 group-focus-within:text-orange-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="searchInput" onkeyup="filterTable()" class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all shadow-sm" placeholder="Search products by name or SKU...">
            </div>
            
            <div class="text-sm text-slate-500 font-medium">
                Showing <span class="text-slate-900 font-bold"><?= count($products) ?></span> items
            </div>
        </div>

        <!-- Enhanced Table Card -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="productTable">
                    <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-4 w-24">Preview</th>
                            <th class="px-6 py-4">Product Details</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4 text-right">Price</th>
                            <th class="px-6 py-4 text-center">Stock Level</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <?php foreach ($products as $p): ?>
                        <?php 
                            // Image Logic
                            $imgSrc = '/storage/products/' . $p['image_url'];
                            if (filter_var($p['image_url'], FILTER_VALIDATE_URL)) {
                                $imgSrc = $p['image_url'];
                            }
                            if (empty($p['image_url'])) {
                                $imgSrc = 'https://ui-avatars.com/api/?name='.urlencode($p['name']).'&background=random&color=fff&size=150';
                            }
                        ?>
                        <tr class="group hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 align-middle">
                                <div class="relative h-14 w-14 rounded-xl border border-slate-100 p-1 bg-white shadow-sm overflow-hidden group-hover:scale-105 transition-transform duration-300">
                                    <img src="<?= htmlspecialchars($imgSrc) ?>" class="h-full w-full object-cover rounded-lg" alt="Product">
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-800 group-hover:text-orange-600 transition-colors"><?= htmlspecialchars($p['name']) ?></span>
                                    <span class="text-[11px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded w-fit mt-1"><?= htmlspecialchars($p['sku']) ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border <?= $p['category'] == 'snack' ? 'bg-amber-50 text-amber-700 border-amber-100' : 'bg-blue-50 text-blue-700 border-blue-100' ?>">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 <?= $p['category'] == 'snack' ? 'bg-amber-500' : 'bg-blue-500' ?>"></span>
                                    <?= ucfirst($p['category']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 align-middle text-right">
                                <span class="text-sm font-bold text-slate-700">₱<?= number_format($p['price'], 2) ?></span>
                            </td>
                            <td class="px-6 py-4 align-middle text-center">
                                <?php if($p['stock'] < 10): ?>
                                    <div class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-red-50 border border-red-100">
                                        <div class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></div>
                                        <span class="text-xs font-bold text-red-600"><?= $p['stock'] ?> Left</span>
                                    </div>
                                <?php else: ?>
                                    <div class="relative pt-1 w-24 mx-auto">
                                        <div class="overflow-hidden h-1.5 text-xs flex rounded bg-slate-100">
                                            <div style="width: <?= min(100, $p['stock']) ?>%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-emerald-500"></div>
                                        </div>
                                        <span class="text-xs font-medium text-slate-500 mt-1 block"><?= $p['stock'] ?> in stock</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 align-middle text-right">
                                <div class="flex items-center justify-end gap-2  group-hover:opacity-100 transition-opacity duration-200">
                                    <button onclick='openModal("edit", <?= json_encode($p) ?>)' class="p-2 text-slate-400 hover:text-orange-500 hover:bg-orange-50 rounded-lg transition-all" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button onclick="confirmDelete(<?= $p['id'] ?>)" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($products)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <h3 class="text-slate-900 font-bold text-lg">No products found</h3>
                                        <p class="text-slate-500 text-sm mt-1">Get started by adding your first product.</p>
                                        <button onclick="openModal('add')" class="mt-4 text-orange-600 font-bold text-sm hover:underline">Create Product</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Unified Product Modal (Add & Edit) -->
<div id="productModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <!-- Backdrop with blur -->
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity duration-300" onclick="closeModal()"></div>
    
    <!-- Modal Content -->
    <div class="relative bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden transform transition-all scale-100 flex flex-col max-h-[90vh]">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-100 bg-white flex justify-between items-center sticky top-0 z-10">
            <div>
                <h2 id="modalTitle" class="text-lg font-bold text-slate-800">New Product</h2>
                <p class="text-xs text-slate-500">Fill in the details below</p>
            </div>
            <button onclick="closeModal()" class="p-2 bg-slate-50 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="overflow-y-auto p-6">
            <form id="productForm" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="id" id="productId"> <!-- For Update -->
                
                <!-- Image Upload Section -->
                <div class="mb-6 flex flex-col items-center">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-3 w-full text-left">Product Image</label>
                    
                    <div class="relative w-40 h-40 group cursor-pointer">
                        <input type="file" name="image" class="hidden" id="fileInput" accept="image/*" onchange="previewImage(this)">
                        
                        <!-- Image Container -->
                        <div class="w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 overflow-hidden flex items-center justify-center group-hover:border-orange-400 transition-all" onclick="document.getElementById('fileInput').click()">
                            
                            <!-- Preview Image -->
                            <img id="imagePreview" src="" class="hidden w-full h-full object-cover">
                            
                            <!-- Placeholder Icon -->
                            <div id="uploadPlaceholder" class="flex flex-col items-center text-slate-400 group-hover:text-orange-500 transition-colors p-4 text-center">
                                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-xs font-bold">Upload Photo</span>
                            </div>

                            <!-- Hover Overlay for Edit -->
                            <div id="editOverlay" class="hidden absolute inset-0 bg-black/50 flex items-center justify-center text-white font-bold text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Change Image
                            </div>
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-2">Recommended: Square JPG/PNG, Max 5MB</p>
                </div>

                <!-- Form Fields -->
                <div class="grid grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">SKU Code</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">#</span>
                            <input type="text" name="sku" id="sku" class="w-full pl-7 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all font-mono" placeholder="SNK-001" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Category</label>
                        <select name="category" id="category" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all cursor-pointer">
                            <option value="snack">Snack</option>
                            <option value="drink">Drink</option>
                        </select>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Product Name</label>
                    <input type="text" name="name" id="name" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" placeholder="e.g. Spicy Cheese Chips" required>
                </div>

                <div class="grid grid-cols-2 gap-5 mb-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Price (₱)</label>
                        <input type="number" step="0.01" name="price" id="price" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" placeholder="0.00" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Stock Qty</label>
                        <input type="number" name="stock" id="stock" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" placeholder="0" required>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 sticky bottom-0">
            <button type="button" onclick="closeModal()" class="px-5 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 hover:bg-slate-200/50 rounded-xl transition-colors">Cancel</button>
            <button onclick="document.getElementById('productForm').submit()" class="px-6 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 rounded-xl shadow-lg shadow-orange-500/30 transition-all transform hover:-translate-y-0.5">Save Changes</button>
        </div>
    </div>
</div>

<!-- Hidden Delete Form for SweetAlert -->
<form id="deleteForm" method="POST" action="../../food-ordering-dashboard/public/products.php?action=delete">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input type="hidden" name="id" id="deleteInputId">
</form>


<script>
    // --- Delete Confirmation (SweetAlert2) ---
    function confirmDelete(id) {
        Swal.fire({
            title: 'Delete Product?',
            text: "This action cannot be undone. The product and its image will be removed.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', 
            cancelButtonColor: '#cbd5e1', 
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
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

    // --- Search Filter (JS) ---
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('productTable');
        const tr = table.getElementsByTagName('tr');

        for (let i = 1; i < tr.length; i++) {
            // Check Name (index 1) and SKU (inside index 1 span)
            const tdDetails = tr[i].getElementsByTagName('td')[1];
            if (tdDetails) {
                const txtValue = tdDetails.textContent || tdDetails.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }       
        }
    }

    // --- Modal Logic ---
    function openModal(mode, product = null) {
        const modal = document.getElementById('productModal');
        const form = document.getElementById('productForm');
        const title = document.getElementById('modalTitle');
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('uploadPlaceholder');
        const editOverlay = document.getElementById('editOverlay');
        
        modal.classList.remove('hidden');
        
        if (mode === 'edit' && product) {
            title.textContent = 'Edit Product';
            form.action = '../../food-ordering-dashboard/public/products.php?action=update';
            
            // Populate Fields
            document.getElementById('productId').value = product.id;
            document.getElementById('sku').value = product.sku;
            document.getElementById('name').value = product.name;
            document.getElementById('category').value = product.category;
            document.getElementById('price').value = product.price;
            document.getElementById('stock').value = product.stock;

            
            if (product.image_url) {
                let src = product.image_url.startsWith('http') ? product.image_url : 'storage/products/' + product.image_url;
                preview.src = src;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                editOverlay.classList.remove('hidden'); 
            } else {
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
                editOverlay.classList.add('hidden');
            }
        } else {
            title.textContent = 'Add New Product';
            form.action = '../../food-ordering-dashboard/public/products.php?action=store';
            form.reset();
            document.getElementById('productId').value = '';
            
            // Reset Preview
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            editOverlay.classList.add('hidden');
        }
    }

    function closeModal() {
        document.getElementById('productModal').classList.add('hidden');
    }

    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('uploadPlaceholder');
        const editOverlay = document.getElementById('editOverlay');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                editOverlay.classList.remove('hidden'); 
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
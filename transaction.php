<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Transaction</title>
    <link rel="stylesheet" href="styles.css">
    <style>
      /* Minimal inline styles to ensure modals show correctly in case CSS missing */
      .modal { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; }
      .modal-content { background:#fff; padding:16px; border-radius:8px; width:320px; }
    </style>
</head>
<body>
    <a href="choose.php" class="back-btn">Back</a>

    <div class="header">
        <div>Categories</div>
        <input type="text" class="search-bar" placeholder="Search..." id="searchBar">
    </div>

    <div class="categories" id="categories"></div>
    <div class="items-grid" id="itemsGrid"></div>

    <div class="bottom-actions">
        <button class="add-btn" onclick="showAddModal()">Add</button>
        <div class="cart-info" id="cartInfo">Cart: 0 items</div>
        <a href="checkout.php" class="transaction-btn">Transaction &gt;</a>
    </div>

    <!-- Add Item Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <h3>Add New Item</h3>
            <input type="text" class="modal-input" id="newItemName" placeholder="Item Name">
            <input type="number" class="modal-input" id="newItemPrice" placeholder="Price">
            <select class="modal-input" id="newItemCategory">
                <option value="">Select Category</option>
            </select>
            <input type="number" class="modal-input" id="newItemQuantity" placeholder="Quantity" value="10">
            <div style="margin-top:8px;">
                <label>Image (optional): <input type="file" id="newItemImage" accept="image/*"></label>
            </div>
            <div class="modal-buttons" style="margin-top:12px;">
                <button class="modal-btn secondary" onclick="hideAddModal()">Cancel</button>
                <button class="modal-btn primary" onclick="addNewItem()">Add Item</button>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal" id="categoryModal">
        <div class="modal-content">
            <h3>Add New Category</h3>
            <input type="text" class="modal-input" id="newCategoryName" placeholder="Category Name">
            <div class="modal-buttons" style="margin-top:12px;">
                <button class="modal-btn secondary" onclick="hideCategoryModal()">Cancel</button>
                <button class="modal-btn primary" onclick="addNewCategory()">Add Category</button>
            </div>
        </div>
    </div>

    <script>
        // --------------------------
        // State
        // --------------------------
        let inventory = [];
        let cart = [];
        let currentCategory = 'all';
        let categories = new Set();

        // localStorage keys
        const KEY_CART = 'pos_cart_v1';

        // --------------------------
        // Persistence helpers
        // --------------------------
        function saveCartToLocal() {
            try {
                localStorage.setItem(KEY_CART, JSON.stringify(cart));
            } catch (e) {
                console.error('Failed to save cart to localStorage', e);
            }
        }

        function loadCartFromLocal() {
            try {
                const cr = localStorage.getItem(KEY_CART);
                cart = cr ? JSON.parse(cr) : [];
            } catch (e) {
                console.error('Failed to load cart from localStorage', e);
                cart = [];
            }
        }

        // --------------------------
        // Load inventory from database
        // --------------------------
        async function loadInventoryFromDB() {
            try {
                const response = await fetch('products_crud.php?action=read');
                const data = await response.json();
                if (data.success) {
                    inventory = data.products;
                    inventory.forEach(p => p.originalQuantity = p.quantity); // Store original stock
                    categories = new Set(['all', ...inventory.map(i => i.category)]);
                    renderCategories();
                    renderItems();
                    updateCartInfo();
                } else {
                    console.error('Failed to load inventory from DB');
                }
            } catch (error) {
                console.error('Error loading inventory from DB:', error);
            }
        }

        // --------------------------
        // UI helpers
        // --------------------------
        function updateCartInfo() {
            const totalItems = cart.reduce((sum, c) => sum + c.quantity, 0);
            document.getElementById('cartInfo').textContent = `Cart: ${totalItems} item${totalItems !== 1 ? 's' : ''}`;
        }

        function renderCategories() {
            const categoriesContainer = document.getElementById('categories');
            categoriesContainer.innerHTML = '';

            // ensure 'all' appears first
            const ordered = ['all', ...[...categories].filter(c => c !== 'all')];

            ordered.forEach(category => {
                const categoryEl = document.createElement('div');
                categoryEl.className = `category ${category === currentCategory ? 'active' : ''}`;
                categoryEl.innerHTML = `
                    <span onclick="selectCategory('${category}')">${category.charAt(0).toUpperCase() + category.slice(1)}</span>
                    ${category !== 'all' ? `<button class="delete-btn" onclick="deleteCategory('${category}')">❌</button>` : ''}
                `;
                categoriesContainer.appendChild(categoryEl);
            });

            // add + Add button
            const addCategoryBtn = document.createElement('div');
            addCategoryBtn.className = 'category';
            addCategoryBtn.textContent = '+ Add';
            addCategoryBtn.onclick = showCategoryModal;
            categoriesContainer.appendChild(addCategoryBtn);
        }

        function selectCategory(category) {
            currentCategory = category;
            renderCategories();
            renderItems();
        }

        function renderItems() {
            const itemsGrid = document.getElementById('itemsGrid');
            const searchTerm = document.getElementById('searchBar').value.toLowerCase();

            let filteredItems = inventory.filter(item => {
                const matchesCategory = currentCategory === 'all' || item.category === currentCategory;
                const matchesSearch = item.name.toLowerCase().includes(searchTerm);
                return matchesCategory && matchesSearch;
            });

            itemsGrid.innerHTML = '';

            filteredItems.forEach(item => {
                const cartItem = cart.find(c => Number(c.id) === Number(item.id));
                const cartQuantity = cartItem ? cartItem.quantity : 0;

                const itemEl = document.createElement('div');
                itemEl.className = 'item-card';
                itemEl.innerHTML = `
                    <div class="item-image" onclick="changeImage(${item.id})">
                        ${item.image ? `<img src="${item.image}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">` : 'Add Image'}
                    </div>
                    <div class="item-name">${item.name}</div>
                    <div class="item-price">₱${Number(item.price).toFixed(2)}</div>
                    <div>Stock: ${item.quantity}</div>
                    <div class="quantity-controls">
                        <button class="qty-btn" onclick="updateCart(${item.id}, -1)" ${cartQuantity === 0 ? 'disabled' : ''}>-</button>
                        <span class="quantity">${cartQuantity}</span>
                        <button class="qty-btn" onclick="updateCart(${item.id}, 1)" ${cartQuantity >= item.originalQuantity ? 'disabled' : ''}>+</button>
                    </div>
                `;
                itemsGrid.appendChild(itemEl);
            });
        }

        // --------------------------
        // Cart & stock
        // --------------------------
        function updateCart(id, change) {
            const product = inventory.find(p => Number(p.id) === Number(id));
            if (!product) return;

            if (change > 0 && product.quantity <= 0) {
                alert('Out of stock!');
                return;
            }

            const existing = cart.find(c => Number(c.id) === Number(id));
            if (existing) {
                existing.quantity += change;
                if (existing.quantity <= 0) {
                    cart = cart.filter(c => Number(c.id) !== Number(id));
                }
            } else if (change > 0) {
                cart.push({ id: product.id, name: product.name, price: product.price, quantity: 1, image: product.image });
            }

            product.quantity -= change;
            if (product.quantity < 0) product.quantity = 0;

            saveCartToLocal();
            updateCartInfo();
            renderItems();
        }

        // --------------------------
        // Change image (client-only)
        // --------------------------
        function changeImage(itemId) {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = async e => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = ev => {
                        const item = inventory.find(i => Number(i.id) === Number(itemId));
                        if (item) {
                            item.image = ev.target.result; // data URL
                            // Note: Image changes are not saved to DB in this client-side only feature
                            renderItems();
                        }
                    };
                    reader.readAsDataURL(file);
                }
            };
            input.click();
        }

        // --------------------------
        // Add / Edit local items & categories (client-side)
        // --------------------------
        function showAddModal() {
            const categorySelect = document.getElementById('newItemCategory');
            categorySelect.innerHTML = '<option value="">Select Category</option>';
            [...categories].filter(c => c !== 'all').forEach(category => {
                const option = document.createElement('option');
                option.value = category;
                option.textContent = category.charAt(0).toUpperCase() + category.slice(1);
                categorySelect.appendChild(option);
            });
            document.getElementById('addModal').style.display = 'flex';
        }

        function hideAddModal() {
            document.getElementById('addModal').style.display = 'none';
            document.getElementById('newItemName').value = '';
            document.getElementById('newItemPrice').value = '';
            document.getElementById('newItemCategory').value = '';
            document.getElementById('newItemQuantity').value = '10';
            document.getElementById('newItemImage').value = '';
        }

        async function addNewItem() {
            const name = document.getElementById('newItemName').value.trim();
            const priceRaw = document.getElementById('newItemPrice').value;
            const price = priceRaw === '' ? 0 : Number(priceRaw);
            const category = document.getElementById('newItemCategory').value.trim();
            const quantityRaw = document.getElementById('newItemQuantity').value;
            const quantity = quantityRaw === '' ? 0 : parseInt(quantityRaw, 10);

            if (!name || !category || Number.isNaN(price) || Number.isNaN(quantity)) {
                alert('Please fill all required fields (name, price, category, quantity).');
                return;
            }

            // get image file (optional)
            const fileInput = document.getElementById('newItemImage');
            let imageData = '';
            if (fileInput && fileInput.files && fileInput.files[0]) {
                try {
                    imageData = await readFileAsDataURL(fileInput.files[0]);
                } catch (e) {
                    console.error('Failed to read image file', e);
                }
            }

            // create unique id (max id + 1)
            const maxId = inventory.reduce((m, it) => Math.max(m, Number(it.id)), 0);
            const newId = maxId + 1;

            const newItem = {
                id: newId,
                name,
                price,
                category,
                quantity,
                image: imageData || ''
            };

            // Note: New items are added client-side only and not saved to DB
            inventory.push(newItem);
            categories.add(category);
            hideAddModal();
            renderCategories();
            renderItems();
            updateCartInfo();
        }

        function readFileAsDataURL(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = e => resolve(e.target.result);
                reader.onerror = e => reject(e);
                reader.readAsDataURL(file);
            });
        }

        // Category modal
        function showCategoryModal() {
            document.getElementById('categoryModal').style.display = 'flex';
        }

        function hideCategoryModal() {
            document.getElementById('categoryModal').style.display = 'none';
            document.getElementById('newCategoryName').value = '';
        }

        function addNewCategory() {
            const nameRaw = document.getElementById('newCategoryName').value;
            const name = nameRaw.trim();
            if (!name) {
                alert('Please enter category name');
                return;
            }
            // Note: New categories are added client-side only and not saved to DB
            categories.add(name);
            hideCategoryModal();
            renderCategories();
        }

        function deleteCategory(category) {
            if (category === 'all') return;
            // prevent deleting category with items
            const itemsInCategory = inventory.filter(i => i.category === category);
            if (itemsInCategory.length > 0) {
                if (!confirm(`Category "${category}" contains ${itemsInCategory.length} item(s). Deleting it will NOT remove items but will set their category to 'Uncategorized'. Continue?`)) return;
                // set items to 'Uncategorized'
                itemsInCategory.forEach(it => it.category = 'Uncategorized');
                categories.add('Uncategorized');
            }
            categories.delete(category);
            if (currentCategory === category) currentCategory = 'all';
            // Note: Category deletions are client-side only and not saved to DB
            renderCategories();
            renderItems();
        }

        // --------------------------
        // Initialization
        // --------------------------
        document.getElementById('searchBar').addEventListener('input', renderItems);

        function init() {
            loadCartFromLocal();
            loadInventoryFromDB();
        }

        init();
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Inventory</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="inventory-body">
    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
    ?>
    <h1 class="welcome-message">
        <?php
        // Display the user's name if set, then unset it so it disappears on next page
        if (isset($_SESSION['fullName'])) {
            echo "Welcome, " . htmlspecialchars($_SESSION['fullName']) . " 🎉";
            unset($_SESSION['fullName']); // Remove it after displaying
        } else {
            echo "Welcome!";
        }
        ?>
    </h1>
    <div class="inventory-header-section">
        <div>
            <button class="btn btn-primary" onclick="updateInventory()">Update Inventory</button>
            <button class="btn btn-secondary" onclick="showAddProductModal()">Add Product</button>
            <input type="text" id="searchInput" placeholder="Search products..." class="search-bar">
            <select id="filterSelect" onchange="applyFilter()" class="filter-select">
                <option value="all">All Products</option>
                <option value="sold_last_7_days">Sold in Last 7 Days</option>
                <option value="sold_last_30_days">Sold in Last 30 Days</option>
                <option value="high_sales">High Sales (>5 in 30d)</option>
                <option value="low_stock_recent_sales">Low Stock & Recent Sales</option>
            </select>
        </div>
        <div class="pagination-controls">
            <select id="itemsPerPageSelect" onchange="changeItemsPerPage(this.value)">
                <option value="10" selected>10 per page</option>
                <option value="25">25 per page</option>
                <option value="50">50 per page</option>
            </select>
            <button id="prevPageBtn" onclick="prevPage()" class="btn">&lt; Prev</button>
            <span id="pageInfo"></span>
            <button id="nextPageBtn" onclick="nextPage()" class="btn">Next &gt;</button>
        </div>
        <a href="choose.php" class="btn btn-primary">Go back</a>
    </div>
    
    <div class="inventory-list">
        <div class="inventory-header">
            <div>Image</div>
            <div>Name</div>
            <div>Price</div>
            <div>Quantity</div>
            <div>Add Stock</div>
            <div>Action</div>
        </div>
        <div id="inventoryItems"></div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal" id="addProductModal">
        <div class="modal-content">
            <h3>Add New Product</h3>
            <input type="text" class="modal-input" id="productName" placeholder="Product Name">
            <input type="number" class="modal-input" id="productPrice" placeholder="Price" step="0.01">
            <input type="number" class="modal-input" id="productQuantity" placeholder="Initial Quantity" value="0">
            <select class="modal-input" id="productCategory">
                <option value="">Select Category</option>
                <option value="drinks">Drinks</option>
                <option value="snacks">Snacks</option>
                <option value="food">Food</option>
                <option value="other">Other</option>
            </select>
            <div class="modal-buttons">
                <button class="modal-btn secondary" onclick="hideAddProductModal()">Cancel</button>
                <button class="modal-btn primary" onclick="addProduct()">Add Product</button>
            </div>
        </div>
    </div>

    <script>
        let inventory = [];
        let filteredInventory = [];
        let editingNameId = null;
        let currentPage = 1;
        let itemsPerPage = 10;
        let currentFilter = 'all';

        async function loadInventory() {
            try {
                let min_sales = 0;
                if (currentFilter === 'high_sales') {
                    min_sales = 5;
                }
                const response = await fetch(`products_crud.php?action=read&filter=${currentFilter}&min_sales=${min_sales}`);
                const data = await response.json();
                if (data.success) {
                    inventory = data.products;
                    filteredInventory = [...inventory];
                    applySearch(); // Apply search after loading
                    renderInventory();
                } else {
                    console.error('Failed to load inventory');
                }
            } catch (error) {
                console.error('Error loading inventory:', error);
            }
        }

        function renderInventory() {
            const container = document.getElementById('inventoryItems');
            container.innerHTML = '';

            const totalPages = Math.ceil(filteredInventory.length / itemsPerPage);
            currentPage = Math.min(currentPage, totalPages) || 1;

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const pagedItems = filteredInventory.slice(startIndex, endIndex);

            if (inventory.length === 0) {
                container.innerHTML = '<div style="padding: 40px; text-align: center; color: #666;">No products in inventory</div>';
                document.getElementById('pageInfo').textContent = 'Page 0 of 0';
                return;
            }

            pagedItems.forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = `inventory-item ${item.quantity <= 5 ? (item.quantity === 0 ? 'out-of-stock' : 'low-stock') : ''}`;

                itemEl.innerHTML = `
                    <div class="item-image" onclick="changeImage(${item.id})">
                        ${item.image ? `<img src="${item.image}" style="width: 100%; height: 100%; object-fit: cover;">` : 'Add Image'}
                    </div>
                    <div class="item-name" onclick="editName(${item.id})" id="name-${item.id}">${item.name}</div>
                    <div class="price-display">₱${item.price}</div>
                    <div class="quantity-display">${item.quantity} ${item.quantity <= 5 ? (item.quantity === 0 ? '(Out of Stock)' : '(Low Stock)') : ''}</div>
                    <div class="quantity-controls">
                        <input type="number" class="qty-input" id="add-${item.id}" placeholder="0" min="0">
                        <button class="add-stock-btn" onclick="addStock(${item.id})">+</button>
                    </div>
                    <div>
                        <button class="btn btn-danger" onclick="removeProduct(${item.id})">Remove</button>
                    </div>
                `;
                container.appendChild(itemEl);
            });

            // Update pagination controls
            document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages}`;
            document.getElementById('prevPageBtn').disabled = currentPage === 1;
            document.getElementById('nextPageBtn').disabled = currentPage === totalPages;
        }

        function changeItemsPerPage(value) {
            itemsPerPage = parseInt(value, 10);
            currentPage = 1;
            renderInventory();
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                renderInventory();
            }
        }

        function editName(itemId) {
            if (editingNameId) return; // Prevent multiple edits

            editingNameId = itemId;
            const nameEl = document.getElementById(`name-${itemId}`);
            const currentName = nameEl.textContent;

            nameEl.innerHTML = `<input type="text" value="${currentName}" onblur="saveName(${itemId})" onkeypress="checkEnter(event, ${itemId})" autofocus>`;
        }

        function nextPage() {
            const totalPages = Math.ceil(inventory.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderInventory();
            }
        }

        async function saveName(itemId) {
            const input = document.querySelector(`#name-${itemId} input`);
            const newName = input.value.trim();

            if (newName) {
                const item = inventory.find(i => i.id === itemId);
                if (item) {
                    item.name = newName;
                    await updateProduct(item);
                }
            }

            editingNameId = null;
            renderInventory();
        }

        function checkEnter(event, itemId) {
            if (event.key === 'Enter') {
                saveName(itemId);
            }
        }

        async function addStock(itemId) {
            const input = document.getElementById(`add-${itemId}`);
            const addQuantity = parseInt(input.value) || 0;

            if (addQuantity <= 0) return;

            try {
                const formData = new FormData();
                formData.append('action', 'add_stock');
                formData.append('id', itemId);
                formData.append('addQuantity', addQuantity);

                const response = await fetch('products_crud.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    input.value = '';
                    await loadInventory();
                } else {
                    alert('Failed to add stock');
                }
            } catch (error) {
                console.error('Error adding stock:', error);
            }
        }

        async function removeProduct(itemId) {
            if (confirm('Are you sure you want to remove this product?')) {
                try {
                    const formData = new FormData();
                    formData.append('action', 'delete');
                    formData.append('id', itemId);

                    const response = await fetch('products_crud.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();
                    if (data.success) {
                        await loadInventory();
                    } else {
                        alert('Failed to remove product');
                    }
                } catch (error) {
                    console.error('Error removing product:', error);
                }
            }
        }

        async function changeImage(itemId) {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = async function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const item = inventory.find(i => i.id === itemId);
                        if (item) {
                            item.image = e.target.result;
                            updateProduct(item);
                        }
                    };
                    reader.readAsDataURL(file);
                }
            };
            input.click();
        }

        async function updateProduct(item) {
            try {
                const formData = new FormData();
                formData.append('action', 'update');
                formData.append('id', item.id);
                formData.append('name', item.name);
                formData.append('price', item.price);
                formData.append('category', item.category);
                formData.append('quantity', item.quantity);
                formData.append('image', item.image);

                const response = await fetch('products_crud.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (!data.success) {
                    alert('Failed to update product');
                }
            } catch (error) {
                console.error('Error updating product:', error);
            }
        }

        function updateInventory() {
            alert('Inventory is automatically updated!');
        }

        function showAddProductModal() {
            document.getElementById('addProductModal').style.display = 'block';
        }

        function hideAddProductModal() {
            document.getElementById('addProductModal').style.display = 'none';
            document.getElementById('productName').value = '';
            document.getElementById('productPrice').value = '';
            document.getElementById('productQuantity').value = '0';
            document.getElementById('productCategory').value = '';
        }

        async function addProduct() {
            const name = document.getElementById('productName').value.trim();
            const price = parseFloat(document.getElementById('productPrice').value);
            const quantity = parseInt(document.getElementById('productQuantity').value) || 0;
            const category = document.getElementById('productCategory').value;

            if (!name || !price || !category) {
                alert('Please fill in all required fields');
                return;
            }

            try {
                const formData = new FormData();
                formData.append('action', 'create');
                formData.append('name', name);
                formData.append('price', price);
                formData.append('category', category);
                formData.append('quantity', quantity);
                formData.append('image', '');

                const response = await fetch('products_crud.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    hideAddProductModal();
                    await loadInventory();
                } else {
                    alert('Failed to add product');
                }
            } catch (error) {
                console.error('Error adding product:', error);
            }
        }

        // Initialize
        loadInventory();

        function applyFilter() {
            currentFilter = document.getElementById('filterSelect').value;
            currentPage = 1;
            loadInventory();
        }

        function applySearch() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            filteredInventory = inventory.filter(item => item.name.toLowerCase().includes(searchTerm));
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            applySearch();
            currentPage = 1;
            renderInventory();
        });
    </script>
</body>
</html>
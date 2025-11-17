<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Sales Query Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="inventory-body">
    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
    include 'db_connect.php';
    ?>

    <div class="inventory-header-section">
        <h1>POS / Sales Query Dashboard</h1>
        <div>
            <a href="choose.php" class="btn btn-primary">Go Back</a>
        </div>
    </div>

    <div class="sales-controls">
        <div class="date-range">
            <label for="startDate">Start Date:</label>
            <input type="date" id="startDate" class="date-input">
            <label for="endDate">End Date:</label>
            <input type="date" id="endDate" class="date-input">
            <button class="btn btn-primary" onclick="loadSalesData()">Apply Filter</button>
        </div>
        <div class="actions">
            <button class="btn btn-secondary" onclick="refreshData()">Refresh Data</button>
            <button class="btn btn-secondary" onclick="exportPDF()">Download as PDF</button>
            <button class="btn btn-secondary" onclick="exportCSV()">Export CSV</button>
        </div>
        <input type="text" id="productSearch" placeholder="Search products..." class="search-bar">
    </div>

    <div class="kpi-section">
        <div class="kpi-card">
            <h3>Quantity Sold</h3>
            <p id="quantitySold">0</p>
        </div>
        <div class="kpi-card">
            <h3>Total Revenue</h3>
            <p id="totalRevenue">₱0.00</p>
        </div>
        <div class="kpi-card">
            <h3>Highest Product Sold</h3>
            <p id="highestProduct">-</p>
        </div>
        <div class="kpi-card">
            <h3>Average Order Value</h3>
            <p id="avgOrderValue">₱0.00</p>
        </div>
        <div class="kpi-card">
            <h3>Total Orders</h3>
            <p id="totalOrders">0</p>
        </div>
    </div>

    <div class="sales-details">
        <h2>Sales Details</h2>
        <div id="salesTable"></div>
    </div>

    <script>
        let salesData = [];

        function setDefaultDates() {
            const now = new Date();
            const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
            const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);

            document.getElementById('startDate').value = startOfMonth.toISOString().split('T')[0];
            document.getElementById('endDate').value = endOfMonth.toISOString().split('T')[0];
        }

        async function loadSalesData() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;

            try {
                const response = await fetch(`sales_crud.php?action=get_sales&start=${startDate}&end=${endDate}`);
                const data = await response.json();
                if (data.success) {
                    salesData = data.sales;
                    updateKPIs(data.kpis);
                    renderSalesTable();
                } else {
                    console.error('Failed to load sales data');
                }
            } catch (error) {
                console.error('Error loading sales data:', error);
            }
        }

        function updateKPIs(kpis) {
            document.getElementById('quantitySold').textContent = kpis.quantitySold;
            document.getElementById('totalRevenue').textContent = '₱' + kpis.totalRevenue;
            document.getElementById('highestProduct').textContent = kpis.highestProduct;
            document.getElementById('avgOrderValue').textContent = '₱' + kpis.avgOrderValue;
            document.getElementById('totalOrders').textContent = kpis.totalOrders;
        }

        function renderSalesTable() {
            const container = document.getElementById('salesTable');
            const searchTerm = document.getElementById('productSearch').value.toLowerCase();
            const filteredSales = salesData.filter(item => item.name.toLowerCase().includes(searchTerm));

            if (filteredSales.length === 0) {
                container.innerHTML = '<p>No sales data found for the selected period.</p>';
                return;
            }

            let html = `
                <table class="sales-table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            filteredSales.forEach(item => {
                html += `
                    <tr>
                        <td>${item.name}</td>
                        <td>₱${item.price}</td>
                        <td>${item.quantity_sold}</td>
                        <td>₱${item.revenue}</td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;

            container.innerHTML = html;
        }

        function refreshData() {
            loadSalesData();
        }

        function exportPDF() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            window.open(`generate_sales_pdf.php?start=${startDate}&end=${endDate}`, '_blank');
        }

        function exportCSV() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            window.open(`generate_sales_csv.php?start=${startDate}&end=${endDate}`, '_blank');
        }

        // Initialize
        setDefaultDates();
        loadSalesData();

        // Search functionality
        document.getElementById('productSearch').addEventListener('input', function() {
            renderSalesTable();
        });
    </script>
</body>
</html>
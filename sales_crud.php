<?php
include 'db_connect.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_sales':
        $start = $_GET['start'] ?? '';
        $end = $_GET['end'] ?? '';

        if (empty($start) || empty($end)) {
            echo json_encode(['success' => false, 'message' => 'Invalid date range']);
            exit;
        }

        // Ensure end date includes the full day
        $end .= ' 23:59:59';

        // Get KPIs
        $kpiQuery = "
            SELECT
                COALESCE(SUM(ti.quantity), 0) as quantity_sold,
                COALESCE(SUM(t.total), 0) as total_revenue,
                COUNT(DISTINCT t.id) as total_orders
            FROM transactions t
            LEFT JOIN transaction_items ti ON t.id = ti.transaction_id
            WHERE t.date BETWEEN ? AND ?
        ";

        $stmt = $conn->prepare($kpiQuery);
        $stmt->bind_param("ss", $start, $end);
        $stmt->execute();
        $kpiResult = $stmt->get_result();
        $kpiData = $kpiResult->fetch_assoc();
        $stmt->close();

        $quantitySold = $kpiData['quantity_sold'];
        $totalRevenue = number_format($kpiData['total_revenue'], 2);
        $totalOrders = $kpiData['total_orders'];
        $avgOrderValue = $totalOrders > 0 ? number_format($kpiData['total_revenue'] / $totalOrders, 2) : '0.00';

        // Get highest product sold
        $highestQuery = "
            SELECT p.name, SUM(ti.quantity) as qty
            FROM transaction_items ti
            JOIN transactions t ON ti.transaction_id = t.id
            JOIN products p ON ti.product_id = p.id
            WHERE t.date BETWEEN ? AND ?
            GROUP BY p.id
            ORDER BY qty DESC
            LIMIT 1
        ";

        $stmt = $conn->prepare($highestQuery);
        $stmt->bind_param("ss", $start, $end);
        $stmt->execute();
        $highestResult = $stmt->get_result();
        $highestProduct = $highestResult->fetch_assoc();
        $highestProductName = $highestProduct ? $highestProduct['name'] . ' (' . $highestProduct['qty'] . ')' : '-';
        $stmt->close();

        // Get sales details (products with sales)
        $salesQuery = "
            SELECT p.name, p.price, SUM(ti.quantity) as quantity_sold, SUM(ti.quantity * ti.price) as revenue
            FROM transaction_items ti
            JOIN transactions t ON ti.transaction_id = t.id
            JOIN products p ON ti.product_id = p.id
            WHERE t.date BETWEEN ? AND ?
            GROUP BY p.id
            ORDER BY quantity_sold DESC
        ";

        $stmt = $conn->prepare($salesQuery);
        $stmt->bind_param("ss", $start, $end);
        $stmt->execute();
        $salesResult = $stmt->get_result();
        $sales = [];
        while ($row = $salesResult->fetch_assoc()) {
            $sales[] = $row;
        }
        $stmt->close();

        echo json_encode([
            'success' => true,
            'kpis' => [
                'quantitySold' => $quantitySold,
                'totalRevenue' => $totalRevenue,
                'highestProduct' => $highestProductName,
                'avgOrderValue' => $avgOrderValue,
                'totalOrders' => $totalOrders
            ],
            'sales' => $sales
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

$conn->close();
?>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

include 'db_connect.php';

$start = $_GET['start'] ?? '';
$end = $_GET['end'] ?? '';

if (empty($start) || empty($end)) {
    die('Invalid date range');
}

$end .= ' 23:59:59';

// Fetch sales data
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

$conn->close();

// Generate CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="sales_report_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');

// Header
fputcsv($output, ['Product Name', 'Price', 'Quantity Sold', 'Revenue']);

// Data
foreach ($sales as $item) {
    fputcsv($output, [
        $item['name'],
        number_format($item['price'], 2),
        $item['quantity_sold'],
        number_format($item['revenue'], 2)
    ]);
}

fclose($output);
?>
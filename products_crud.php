<?php
include 'db_connect.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'create':
        $name = $_POST['name'] ?? '';
        $price = floatval($_POST['price'] ?? 0);
        $category = $_POST['category'] ?? '';
        $quantity = intval($_POST['quantity'] ?? 0);
        $image = $_POST['image'] ?? '';

        if (empty($name) || $price <= 0 || empty($category)) {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO products (name, price, category, quantity, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsis", $name, $price, $category, $quantity, $image);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create product']);
        }
        $stmt->close();
        break;

    case 'read':
        $filter = $_GET['filter'] ?? 'all';
        $days = intval($_GET['days'] ?? 7);
        $min_sales = intval($_GET['min_sales'] ?? 0);

        $interval = $days > 0 ? "AND t.date >= DATE_SUB(NOW(), INTERVAL {$days} DAY)" : "";

        $query = "
            SELECT p.*,
                   COALESCE(SUM(CASE WHEN t.date >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN ti.quantity ELSE 0 END), 0) as recent_sales_7d,
                   COALESCE(SUM(CASE WHEN t.date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN ti.quantity ELSE 0 END), 0) as recent_sales_30d,
                   COALESCE(SUM(ti.quantity), 0) as total_sales
            FROM products p
            LEFT JOIN transaction_items ti ON p.id = ti.product_id
            LEFT JOIN transactions t ON ti.transaction_id = t.id {$interval}
            GROUP BY p.id
        ";

        $having = "";
        switch ($filter) {
            case 'sold_last_7_days':
                $having = "HAVING recent_sales_7d > 0";
                break;
            case 'sold_last_30_days':
                $having = "HAVING recent_sales_30d > 0";
                break;
            case 'high_sales':
                $having = "HAVING recent_sales_30d > {$min_sales}";
                break;
            case 'low_stock_recent_sales':
                $having = "HAVING p.quantity <= 5 AND recent_sales_7d > 0";
                break;
            default:
                // all
                break;
        }

        $query .= " {$having} ORDER BY p.id";

        $result = $conn->query($query);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        echo json_encode(['success' => true, 'products' => $products]);
        break;

    case 'read_by_id':
        $id = intval($_GET['id'] ?? 0);
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        echo json_encode(['success' => true, 'product' => $product]);
        $stmt->close();
        break;

    case 'update':
        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $price = floatval($_POST['price'] ?? 0);
        $category = $_POST['category'] ?? '';
        $quantity = intval($_POST['quantity'] ?? 0);
        $image = $_POST['image'] ?? '';

        if ($id <= 0 || empty($name) || $price <= 0 || empty($category)) {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ?, quantity = ?, image = ? WHERE id = ?");
        $stmt->bind_param("sdissi", $name, $price, $category, $quantity, $image, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update product']);
        }
        $stmt->close();
        break;

    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete product']);
        }
        $stmt->close();
        break;

    case 'add_stock':
        $id = intval($_POST['id'] ?? 0);
        $addQuantity = intval($_POST['addQuantity'] ?? 0);
        if ($id <= 0 || $addQuantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?");
        $stmt->bind_param("ii", $addQuantity, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add stock']);
        }
        $stmt->close();
        break;

    case 'update_stock':
        $id = intval($_POST['id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? -1);

        if ($id <= 0 || $quantity < 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE products SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $quantity, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update stock']);
        }

    $stmt->close();
    break;


    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

$conn->close();
?>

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
        $result = $conn->query("SELECT * FROM products ORDER BY id");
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

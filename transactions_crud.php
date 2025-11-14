<?php
include 'db_connect.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'create':
        session_start();
        $userId = intval($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'message' => 'User not logged in']);
            exit;
        }

        $total = floatval($_POST['total'] ?? 0);
        $payment = floatval($_POST['payment'] ?? 0);
        $change = floatval($_POST['change'] ?? 0);
        $items = json_decode($_POST['items'] ?? '[]', true);

        if ($total <= 0 || $payment < $total || empty($items) || !is_array($items)) {
            echo json_encode(['success' => false, 'message' => 'Invalid transaction data']);
            exit;
        }

        // Start transaction
        $conn->begin_transaction();

        try {
            // First, for each item, verify available stock using SELECT ... FOR UPDATE
            foreach ($items as $it) {
                $productId = intval($it['id']);
                $quantityRequested = intval($it['quantity']);

                if ($productId <= 0 || $quantityRequested <= 0) {
                    throw new Exception("Invalid item data for product ID {$productId}");
                }

                // Lock the row to avoid race conditions
                $stmtCheck = $conn->prepare("SELECT quantity, name FROM products WHERE id = ? FOR UPDATE");
                $stmtCheck->bind_param("i", $productId);
                $stmtCheck->execute();
                $res = $stmtCheck->get_result();
                if ($res->num_rows === 0) {
                    $stmtCheck->close();
                    throw new Exception("Product ID {$productId} not found");
                }
                $row = $res->fetch_assoc();
                $available = intval($row['quantity']);
                $name = $row['name'];
                $stmtCheck->close();

                if ($available < $quantityRequested) {
                    // Not enough stock - rollback and return error
                    $conn->rollback();
                    echo json_encode(['success' => false, 'message' => "Insufficient stock for {$name}. Requested: {$quantityRequested}, Available: {$available}"]);
                    exit;
                }
            }

            // Insert into transactions
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, total, payment, change_amount) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iddd", $userId, $total, $payment, $change);
            if (!$stmt->execute()) {
                throw new Exception("Failed to insert transaction");
            }
            $transactionId = $stmt->insert_id;
            $stmt->close();

            // Insert transaction_items and decrement stock (we already locked rows above)
            $stmtItem = $conn->prepare("INSERT INTO transaction_items (transaction_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmtUpdate = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
            foreach ($items as $it) {
                $productId = intval($it['id']);
                $quantityRequested = intval($it['quantity']);
                $price = floatval($it['price']);

                $stmtItem->bind_param("iiid", $transactionId, $productId, $quantityRequested, $price);
                if (!$stmtItem->execute()) {
                    throw new Exception("Failed to insert transaction item for product {$productId}");
                }

                $stmtUpdate->bind_param("ii", $quantityRequested, $productId);
                if (!$stmtUpdate->execute()) {
                    throw new Exception("Failed to update product stock for product {$productId}");
                }
            }
            $stmtItem->close();
            $stmtUpdate->close();

            $conn->commit();
            echo json_encode(['success' => true, 'transaction_id' => $transactionId]);

        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => 'Transaction failed: ' . $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

$conn->close();
?>

<?php
require_once 'vendor/autoload.php'; // composer autoload (dompdf + phpmailer if installed)
include 'db_connect.php';

use Dompdf\Dompdf;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// validate transaction id
$transactionId = intval($_GET['transaction_id'] ?? 0);
if ($transactionId <= 0) {
    die('Invalid transaction ID');
}

// Fetch transaction
$stmt = $conn->prepare("SELECT t.*, u.email FROM transactions t LEFT JOIN users u ON u.id = t.user_id WHERE t.id = ?");
$stmt->bind_param("i", $transactionId);
$stmt->execute();
$transaction = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$transaction) {
    die('Transaction not found');
}

$userEmail = $transaction['email'] ?? null;

// Fetch items
$stmt = $conn->prepare("
    SELECT ti.*, p.name 
    FROM transaction_items ti
    LEFT JOIN products p ON p.id = ti.product_id
    WHERE ti.transaction_id = ?
");
$stmt->bind_param("i", $transactionId);
$stmt->execute();
$itemsRes = $stmt->get_result();
$items = [];
while ($row = $itemsRes->fetch_assoc()) {
    $items[] = $row;
}
$stmt->close();

// Build receipt HTML — styled for narrow receipt (approx 80mm)
$receiptDate = date("F j, Y, g:i a", strtotime($transaction['date'] ?? date('Y-m-d H:i:s')));
$html = '
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Receipt</title>
<style>
    body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 11px; margin: 0; padding: 8px; }
    .receipt { width: 220px; /* approx 80mm */ }
    .center { text-align: center; }
    h2 { margin: 8px 0; font-size: 14px; }
    .items { width: 100%; border-collapse: collapse; margin-top: 6px; }
    .items td { padding: 2px 0; vertical-align: top; }
    .items .name { padding-bottom: 4px; }
    .qty { width: 30px; text-align: left; }
    .price { text-align: right; width: 70px; }
    .total { font-weight: bold; border-top: 1px dashed #000; padding-top: 6px; margin-top: 6px; }
    .small { font-size: 10px; color: #555; }
</style>
</head>
<body>
<div class="receipt">
    <div class="center">
        <h2>Your Store Name</h2>
        <div class="small">Address line 1</div>
        <div class="small">Contact: 0921-xxx-xxxx</div>
    </div>

    <div style="margin-top:8px;">
        <div>Date: ' . htmlspecialchars($receiptDate) . '</div>
        <div>Transaction ID: ' . intval($transactionId) . '</div>
    </div>

    <table class="items">
';

foreach ($items as $it) {
    $name = htmlspecialchars($it['name'] ?? 'Item');
    $qty = intval($it['quantity']);
    $price = number_format(floatval($it['price']), 2);
    $lineTotal = number_format($qty * floatval($it['price']), 2);
    $html .= "
        <tr>
            <td class='name' colspan='2'>{$name}</td>
        </tr>
        <tr>
            <td class='qty'>{$qty} x ₱{$price}</td>
            <td class='price'>₱{$lineTotal}</td>
        </tr>
    ";
}

$html .= '
    </table>

    <table class="items total">
        <tr>
            <td>Subtotal:</td>
            <td class="price">₱' . number_format($transaction['total'], 2) . '</td>
        </tr>
        <tr>
            <td>Payment:</td>
            <td class="price">₱' . number_format($transaction['payment'], 2) . '</td>
        </tr>
        <tr>
            <td>Change:</td>
            <td class="price">₱' . number_format($transaction['change_amount'], 2) . '</td>
        </tr>
    </table>

    <p class="center small" style="margin-top:8px;">Thank you for your purchase!</p>
</div>
</body>
</html>
';

// Generate PDF with Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// Set custom narrow receipt paper: width ~226.8pt (80mm), height large enough (e.g., 800pt) to let DOMPDF size content
$receiptWidthPt = 80 / 25.4 * 72; // convert 80mm to points
$dompdf->setPaper(array(0, 0, $receiptWidthPt, 800));
$dompdf->render();

$pdfOutput = $dompdf->output();

// Stream to browser in a new tab (inline)
$filename = 'receipt_' . $transactionId . '.pdf';
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $filename . '"');
echo $pdfOutput;

// --- Now send copy via PHPMailer ---
try {
    // Ensure PHPMailer is available via composer; if not present, instruct user to composer require phpmailer/phpmailer
    $mail = new PHPMailer(true); // Passing `true` enables exceptions
    
    // Server settings for SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Example for Gmail. Use your SMTP provider.
    $mail->SMTPAuth = true;
    $mail->Username = 'mkradonis@tip.edu.ph'; // Your SMTP username
    $mail->Password = 'iyyc qnez xnqq tkex';   // Your SMTP password or App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('no-reply@kioskbuddy.com', 'Kiosk Stock Buddy');

    // Email to user if available
    if ($userEmail) {
        $mail->addAddress($userEmail, 'Customer');
    } else {
        // Fallback to manager if no user email
        $mail->addAddress('mkradonis@tip.edu.ph', 'Manager');
    }

    // Also send to manager
    $mail->addBCC('mkradonis@tip.edu.ph', 'Manager');

    $mail->Subject = 'Receipt for Transaction ID: ' . $transactionId;
    $mail->Body = 'Attached is the receipt for transaction ID: ' . $transactionId . "\n\nThank you.";

    // Attach the PDF string
    $mail->addStringAttachment($pdfOutput, $filename, 'base64', 'application/pdf');

    // send mail (this will use PHP mail() unless you configured SMTP above)
    if (!$mail->send()) {
        // Log or ignore; we already streamed the receipt to the browser
        error_log("PHPMailer failed to send receipt for transaction {$transactionId}. Error: " . $mail->ErrorInfo);
    }
} catch (Exception $e) {
    error_log("Error sending receipt email: " . $e->getMessage());
}

// End of file
exit;
?>

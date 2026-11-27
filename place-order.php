<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$name = trim($data['customer_name'] ?? '');
$phone = trim($data['phone'] ?? '');
$address = trim($data['address'] ?? '');
$city = trim($data['city'] ?? '');
$date = $data['delivery_date'] ?? '';
$items = $data['items'] ?? [];
if (!$name || !$phone || !$address || !$city || !$date || !is_array($items) || count($items) === 0) {
  http_response_code(422); echo json_encode(['error'=>'Please complete all required fields and add a cake to your basket.']); exit;
}
try {
  $pdo->beginTransaction();
  $total = 0; $verified = [];
  $stmt = $pdo->prepare('SELECT id,name,price FROM products WHERE id=? AND active=1');
  foreach ($items as $item) {
    $stmt->execute([(int)($item['id'] ?? 0)]); $product = $stmt->fetch();
    $qty = max(1, min(20, (int)($item['quantity'] ?? 1)));
    if (!$product) throw new Exception('One of the selected products is unavailable.');
    $line = (float)$product['price'] * $qty; $total += $line;
    $verified[] = [$product, $qty, $line];
  }
  $order = $pdo->prepare('INSERT INTO orders(customer_name,phone,email,address,city,delivery_date,payment_method,notes,total,status) VALUES(?,?,?,?,?,?,?,?,?,?)');
  $order->execute([$name,$phone,trim($data['email'] ?? ''),$address,$city,$date,$data['payment_method'] ?? 'Cash on Delivery',trim($data['notes'] ?? ''),$total,'Pending']);
  $orderId = (int)$pdo->lastInsertId();
  $lineStmt = $pdo->prepare('INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,line_total) VALUES(?,?,?,?,?,?)');
  foreach ($verified as [$p,$qty,$line]) $lineStmt->execute([$orderId,$p['id'],$p['name'],$qty,$p['price'],$line]);
  $pdo->commit();
  echo json_encode(['success'=>true,'order_id'=>$orderId,'total'=>$total]);
} catch (Throwable $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  http_response_code(400); echo json_encode(['error'=>$e->getMessage()]);
}

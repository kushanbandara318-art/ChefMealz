<?php
session_start();
include 'db/connection.php';

$user_id = $_SESSION['user_id'] ?? 0;
$orders = [];
$user = null;

if ($user_id) {
    $user_id = (int)$user_id;
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, full_name, email FROM users WHERE id=$user_id LIMIT 1"));

    $sql = "SELECT o.id, o.order_code, o.total, o.status, o.address, o.payment_method, o.discount, o.created_at,
                   GROUP_CONCAT(CONCAT(p.name, ' x', oi.qty) SEPARATOR ', ') AS items
            FROM orders o
            LEFT JOIN order_items oi ON oi.order_id = o.id
            LEFT JOIN products p ON p.id = oi.product_id
            WHERE o.user_id = $user_id
            GROUP BY o.id
            ORDER BY o.created_at DESC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
}

function statusLabel($status) {
    $labels = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'preparing' => 'Preparing',
        'on_the_way' => 'On The Way',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled'
    ];
    return $labels[$status] ?? ucfirst($status);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase History - ChefMealz</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .page-wrap{max-width:1100px;margin:40px auto;padding:0 20px;}
        .page-title{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px;}
        .page-title h1{font-size:32px;color:#111827;margin:0;}
        .page-title p{color:#6b7280;margin:6px 0 0;font-size:14px;}
        .history-card{background:#fff;border:1px solid #eee;border-radius:18px;box-shadow:0 8px 26px rgba(0,0,0,.06);overflow:hidden;}
        .history-table{width:100%;border-collapse:collapse;}
        .history-table th{background:#fff7ed;color:#9a3412;text-align:left;font-size:13px;padding:16px;border-bottom:1px solid #fed7aa;}
        .history-table td{padding:16px;border-bottom:1px solid #f3f4f6;font-size:14px;vertical-align:top;color:#374151;}
        .history-table tr:last-child td{border-bottom:none;}
        .order-code{font-weight:800;color:#111827;}
        .items{max-width:330px;line-height:1.5;}
        .badge{display:inline-block;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:800;}
        .s-pending{background:#fff3e0;color:#e65100;}.s-confirmed{background:#e3f2fd;color:#1565c0;}
        .s-preparing{background:#fffde7;color:#f57f17;}.s-on_the_way{background:#e8f5e9;color:#2e7d32;}
        .s-delivered{background:#dcfce7;color:#166534;}.s-cancelled{background:#fee2e2;color:#991b1b;}
        .action-btn{background:#FF5200;color:#fff;text-decoration:none;padding:9px 14px;border-radius:999px;font-weight:800;font-size:13px;display:inline-block;}
        .empty{padding:60px 20px;text-align:center;color:#6b7280;}
        .empty h2{color:#111827;margin-bottom:10px;}
        .login-btn{background:#FF5200;color:#fff;text-decoration:none;padding:12px 28px;border-radius:999px;font-weight:800;display:inline-block;margin-top:14px;}
        @media(max-width:800px){.history-card{overflow-x:auto}.history-table{min-width:760px}.page-title{display:block}}
    </style>
</head>
<body>
<header>
    <div class="navbar">
        <a href="Index.html" class="logo"><img src="logo.jpeg" alt="ChefMealz logo"><span>ChefMealz</span></a>
        <ul class="nav-links">
            <li><a href="Index.html">Home</a></li>
            <li><a href="Product.html">Menu</a></li>
            <li><a href="About.html">About</a></li>
            <li><a href="Contact.html">Contact</a></li>
        </ul>
        <div class="user-actions">
            <a href="Profile.html">Profile</a>
            <a href="Card.html" class="cart"><span>Cart</span><span class="cart-count">0</span></a>
        </div>
    </div>
</header>

<main class="page-wrap">
    <div class="page-title">
        <div>
            <h1>Purchase History</h1>
            <p>View all meals you have ordered from ChefMealz.</p>
        </div>
        <a class="action-btn" href="order-tracking.php">Track Orders</a>
    </div>

    <?php if (!$user_id): ?>
        <div class="history-card empty">
            <div style="font-size:56px;">🔒</div>
            <h2>Please Sign In</h2>
            <p>You need to login to view your purchase history.</p>
            <a class="login-btn" href="Registation.html">Sign In / Register</a>
        </div>
    <?php elseif (empty($orders)): ?>
        <div class="history-card empty">
            <div style="font-size:56px;">🛒</div>
            <h2>No Purchases Yet</h2>
            <p>Your completed and current orders will appear here.</p>
            <a class="login-btn" href="Product.html">Order Now</a>
        </div>
    <?php else: ?>
        <div class="history-card">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="order-code">#<?php echo htmlspecialchars($order['order_code']); ?></td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                            <td class="items"><?php echo htmlspecialchars($order['items'] ?: 'Order items'); ?></td>
                            <td><?php echo ucfirst(htmlspecialchars($order['payment_method'])); ?></td>
                            <td><span class="badge s-<?php echo htmlspecialchars($order['status']); ?>"><?php echo statusLabel($order['status']); ?></span></td>
                            <td><strong>LKR <?php echo number_format((float)$order['total'], 2); ?></strong></td>
                            <td><a class="action-btn" href="order-tracking.php?order=<?php echo urlencode($order['order_code']); ?>">Track</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<footer>
    <div class="footer-cotent">
        <div class="footer-section"><div class="footer-logo">ChefMealz</div><p>Delivering happiness to your doorstep.</p></div>
        <div class="footer-section"><h3>Quick Links</h3><ul><li><a href="Index.html">Home</a></li><li><a href="Product.html">Menu</a></li></ul></div>
        <div class="footer-section"><h3>Contact Us</h3><ul><li>📧 hello@chefmealz.lk</li></ul></div>
        <div class="footer-section"><h3>Legal</h3><ul><li><a href="terms.html">Terms</a></li><li><a href="Privacy.html">Privacy</a></li></ul></div>
    </div>
    <div class="copyright"><p>© 2026 ChefMealz. All rights reserved.</p><p>Made with ❤️ in Sri Lanka</p></div>
</footer>
<script src="cart.js"></script>
</body>
</html>

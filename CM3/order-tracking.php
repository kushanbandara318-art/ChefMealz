<?php
session_start();
include 'db/connection.php';

$user_id = $_SESSION['user_id'] ?? 0;
$order_code = trim($_GET['order'] ?? '');
$order = null;
$order_items = [];
$orders = [];

if ($user_id) {
    $user_id = (int)$user_id;

    if ($order_code !== '') {
        $safe_code = mysqli_real_escape_string($conn, $order_code);
        $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE order_code='$safe_code' AND user_id=$user_id LIMIT 1"));
        if ($order) {
            $order_id = (int)$order['id'];
            $items_result = mysqli_query($conn, "SELECT p.name, p.image, oi.qty, oi.price
                                                  FROM order_items oi
                                                  LEFT JOIN products p ON p.id = oi.product_id
                                                  WHERE oi.order_id = $order_id");
            while ($row = mysqli_fetch_assoc($items_result)) {
                $order_items[] = $row;
            }
        }
    }

    $result = mysqli_query($conn, "SELECT order_code, status, total, created_at FROM orders WHERE user_id=$user_id ORDER BY created_at DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }

    if (!$order && !empty($orders) && $order_code === '') {
        header('Location: order-tracking.php?order=' . urlencode($orders[0]['order_code']));
        exit;
    }
}

$steps = ['pending', 'confirmed', 'preparing', 'on_the_way', 'delivered'];
$step_names = [
    'pending' => 'Order Placed',
    'confirmed' => 'Confirmed',
    'preparing' => 'Preparing',
    'on_the_way' => 'On The Way',
    'delivered' => 'Delivered'
];
$current_index = $order ? array_search($order['status'], $steps) : -1;
if ($current_index === false) $current_index = -1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - ChefMealz</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .track-wrap{max-width:1100px;margin:40px auto;padding:0 20px;}
        .track-title{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px;}
        .track-title h1{font-size:32px;color:#111827;margin:0;}.track-title p{color:#6b7280;margin:6px 0 0;font-size:14px;}
        .btn-main{background:#FF5200;color:#fff;text-decoration:none;padding:11px 18px;border-radius:999px;font-weight:800;border:none;cursor:pointer;display:inline-block;}
        .grid{display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start;}
        .panel{background:#fff;border:1px solid #eee;border-radius:18px;box-shadow:0 8px 26px rgba(0,0,0,.06);padding:22px;}
        .order-link{display:block;text-decoration:none;color:#111827;padding:14px;border-radius:14px;border:1px solid #f3f4f6;margin-bottom:10px;transition:.2s;}
        .order-link:hover,.order-link.active{border-color:#FF5200;background:#fff7ed;}
        .order-link strong{display:block;margin-bottom:4px;}.order-link span{font-size:13px;color:#6b7280;}
        .summary{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:26px;}
        .summary div{background:#fff7ed;border-radius:14px;padding:16px;}.summary span{font-size:12px;color:#9a3412;font-weight:800;text-transform:uppercase;}.summary strong{display:block;margin-top:6px;color:#111827;}
        .timeline{position:relative;margin:30px 0;padding-left:10px;}
        .step{display:flex;align-items:center;margin-bottom:24px;position:relative;}
        .circle{width:42px;height:42px;border-radius:50%;background:#e5e7eb;color:#6b7280;display:flex;align-items:center;justify-content:center;font-weight:900;margin-right:15px;z-index:2;}
        .step.done .circle{background:#FF5200;color:#fff;}.step.cancelled .circle{background:#ef4444;color:#fff;}
        .step:after{content:'';position:absolute;left:20px;top:42px;width:3px;height:26px;background:#e5e7eb;}.step.done:after{background:#FF5200;}.step:last-child:after{display:none;}
        .step h3{margin:0;color:#111827;font-size:16px;}.step p{margin:3px 0 0;color:#6b7280;font-size:13px;}
        .item{display:flex;align-items:center;border-top:1px solid #f3f4f6;padding:14px 0;gap:12px;}.item img{width:54px;height:54px;border-radius:12px;object-fit:cover;}.item strong{display:block;color:#111827;}.item span{font-size:13px;color:#6b7280;}
        .empty{text-align:center;padding:60px 20px;color:#6b7280;}.empty h2{color:#111827;margin-bottom:10px;}
        .search-box{display:flex;gap:8px;margin-bottom:18px;}.search-box input{flex:1;padding:12px;border:1px solid #e5e7eb;border-radius:999px;outline:none;}
        @media(max-width:850px){.grid{grid-template-columns:1fr}.summary{grid-template-columns:1fr}.track-title{display:block}}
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
            <a href="purchase-history.php">History</a>
            <a href="Card.html" class="cart"><span>Cart</span><span class="cart-count">0</span></a>
        </div>
    </div>
</header>

<main class="track-wrap">
    <div class="track-title">
        <div>
            <h1>Order Tracking</h1>
            <p>Check your current delivery progress and previous order status.</p>
        </div>
        <a class="btn-main" href="purchase-history.php">Purchase History</a>
    </div>

    <?php if (!$user_id): ?>
        <div class="panel empty">
            <div style="font-size:56px;">🔒</div>
            <h2>Please Sign In</h2>
            <p>You need to login to track your orders.</p>
            <a class="btn-main" href="Registation.html">Sign In / Register</a>
        </div>
    <?php elseif (empty($orders)): ?>
        <div class="panel empty">
            <div style="font-size:56px;">📦</div>
            <h2>No Orders Found</h2>
            <p>After placing an order, you can track it here.</p>
            <a class="btn-main" href="Product.html">Order Now</a>
        </div>
    <?php else: ?>
        <div class="grid">
            <aside class="panel">
                <form class="search-box" method="get">
                    <input type="text" name="order" placeholder="Enter order code" value="<?php echo htmlspecialchars($order_code); ?>">
                    <button class="btn-main" type="submit">Find</button>
                </form>
                <h3 style="margin:0 0 14px;color:#111827;">My Orders</h3>
                <?php foreach ($orders as $o): ?>
                    <a class="order-link <?php echo ($order && $order['order_code'] === $o['order_code']) ? 'active' : ''; ?>" href="order-tracking.php?order=<?php echo urlencode($o['order_code']); ?>">
                        <strong>#<?php echo htmlspecialchars($o['order_code']); ?></strong>
                        <span><?php echo date('d M Y', strtotime($o['created_at'])); ?> · LKR <?php echo number_format((float)$o['total'], 2); ?></span>
                    </a>
                <?php endforeach; ?>
            </aside>

            <section class="panel">
                <?php if (!$order): ?>
                    <div class="empty">
                        <div style="font-size:50px;">🔎</div>
                        <h2>Order Not Found</h2>
                        <p>Please check the order code and try again.</p>
                    </div>
                <?php else: ?>
                    <div class="summary">
                        <div><span>Order Code</span><strong>#<?php echo htmlspecialchars($order['order_code']); ?></strong></div>
                        <div><span>Total</span><strong>LKR <?php echo number_format((float)$order['total'], 2); ?></strong></div>
                        <div><span>Payment</span><strong><?php echo ucfirst(htmlspecialchars($order['payment_method'])); ?></strong></div>
                    </div>

                    <h2 style="margin:0 0 10px;color:#111827;">Delivery Progress</h2>
                    <div class="timeline">
                        <?php if ($order['status'] === 'cancelled'): ?>
                            <div class="step cancelled"><div class="circle">✕</div><div><h3>Order Cancelled</h3><p>This order has been cancelled.</p></div></div>
                        <?php else: ?>
                            <?php foreach ($steps as $i => $step): ?>
                                <div class="step <?php echo ($i <= $current_index) ? 'done' : ''; ?>">
                                    <div class="circle"><?php echo ($i <= $current_index) ? '✓' : ($i + 1); ?></div>
                                    <div>
                                        <h3><?php echo $step_names[$step]; ?></h3>
                                        <p><?php echo ($i <= $current_index) ? 'Completed or currently active.' : 'Waiting for update.'; ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <h2 style="margin:24px 0 8px;color:#111827;">Order Items</h2>
                    <?php foreach ($order_items as $item): ?>
                        <div class="item">
                            <img src="<?php echo htmlspecialchars($item['image'] ?: 'img 01.png'); ?>" onerror="this.src='img 01.png'" alt="Food item">
                            <div style="flex:1;">
                                <strong><?php echo htmlspecialchars($item['name'] ?: 'Food Item'); ?></strong>
                                <span>Qty: <?php echo (int)$item['qty']; ?> · LKR <?php echo number_format((float)$item['price'], 2); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <p style="margin-top:18px;color:#6b7280;font-size:14px;"><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['address'] ?: 'Not provided'); ?></p>
                <?php endif; ?>
            </section>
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

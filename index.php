<?php
session_start();

// -------------------- قاعدة البيانات --------------------
$dbFile = __DIR__ . '/database.sqlite';
$pdo = null;

function getDB() {
    global $pdo, $dbFile;
    if ($pdo === null) {
        $isNew = !file_exists($dbFile);
        $pdo = new PDO("sqlite:" . $dbFile);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
        if ($isNew) {
            // إنشاء الجداول
            $pdo->exec("CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                category TEXT NOT NULL,
                price REAL NOT NULL,
                image TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )");
            
            $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                message TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )");
            
            $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL
            )");
            
            // إضافة منتجات افتراضية
            $stmt = $pdo->prepare("INSERT INTO products (name, category, price, image) VALUES (?, ?, ?, ?)");
            $womenProducts = [
                ['فستان كتان مصري', 'women', 1250, 'https://tse2.mm.bing.net/th/id/OIP.aCwQeUSdAHApJI6Md5Wv5QHaHa?pid=Api&h=220&P=0'],
                ['بلوزة حرير بأكمام واسعة', 'women', 890, 'https://tse4.mm.bing.net/th/id/OIP.YUq_tuTLeWm-D-PmBsEHCgHaHa?pid=Api&h=220&P=0'],
                ['جاكيت جينز عصري', 'women', 1600, 'https://tse1.mm.bing.net/th/id/OIP.21sLDXQwfzjUzz2K6OMbsAHaHa?pid=Api&h=220&P=0'],
                ['تنورة ميدي بليسه', 'women', 720, 'https://tse3.mm.bing.net/th/id/OIP.gzebbdkONgyyErAbVa0DpQHaKA?pid=Api&h=220&P=0'],
                ['كارديجان صوف ناعم', 'women', 1150, 'https://tse1.mm.bing.net/th/id/OIP.35oJXOGVel7t6nXly4k-owHaHa?pid=Api&h=220&P=0'],
                ['فساتين سهرة أنيقة', 'women', 2350, 'https://tse3.mm.bing.net/th/id/OIP.wp9sw4O4rhXSVYRWLeyUpgHaJ3?pid=Api&h=220&P=0'],
                ['طقم كاجوال كتان', 'women', 1850, 'https://tse3.mm.bing.net/th/id/OIP.jBtJ_hBW30wzgjZdSK41tQHaJ2?pid=Api&h=220&P=0'],
                ['عباية سوداء أنيقة', 'women', 2100, 'https://tse2.mm.bing.net/th/id/OIP.42xFSYQwf-bVcIOpVFdGegHaHa?pid=Api&h=220&P=0'],
                ['بنطلون واسع بقصة عصرية', 'women', 980, 'https://tse1.mm.bing.net/th/id/OIP.BBxoKcpnev8vfuykr_zh7QHaJ3?pid=Api&h=220&P=0']
            ];
            $menProducts = [
                ['قميص كلاسيكي قطني', 'men', 950, 'https://tse2.mm.bing.net/th/id/OIP.JTStnkz6iHGCHTvhDYJB_gHaIS?pid=Api&h=220&P=0'],
                ['بنطلون جينز رجالي', 'men', 1280, 'https://tse3.mm.bing.net/th/id/OIP.9Pm0j3UNa7xXhtL2LyglmwHaHa?pid=Api&h=220&P=0'],
                ['بلوفر صوف بزخارف', 'men', 1450, 'https://tse4.mm.bing.net/th/id/OIP.lLtH3gQx3eodKjk1g9hEHAHaHa?pid=Api&h=220&P=0'],
                ['جاكيت جلدي عصري', 'men', 2200, 'https://tse1.mm.bing.net/th/id/OIP.kOAAhMmDh4ZcXfPmcQ8S4wAAAA?pid=Api&h=220&P=0'],
                ['تي شيرت بألوان ترابية', 'men', 490, 'https://tse4.mm.bing.net/th/id/OIP.VT_uEhF3aTFBD36p2zYG9QHaLF?pid=Api&h=220&P=0'],
                ['بدلة رسمية عصرية', 'men', 3250, 'https://tse2.mm.bing.net/th/id/OIP.OXXi2idrBmrmMOe0708zRwHaII?pid=Api&h=220&P=0'],
                ['جزم رياضية فاخرة', 'men', 1650, 'https://tse1.mm.bing.net/th/id/OIP.mijjIxqRBRMyTEhNHbeFGAHaF9?pid=Api&h=220&P=0'],
                ['كاروهات شتوية مريحة', 'men', 1350, 'https://tse3.mm.bing.net/th/id/OIP.UI257hiXCeYxTcidS1_1pwHaLH?pid=Api&h=220&P=0'],
                ['تيشيرت بياقة عالية', 'men', 620, 'https://tse2.mm.bing.net/th/id/OIP.QDKPrCzbJzjKcHEBGnj0MwHaJ3?pid=Api&h=220&P=0']
            ];
            foreach ($womenProducts as $p) { $stmt->execute($p); }
            foreach ($menProducts as $p) { $stmt->execute($p); }
            
            // إضافة حساب أدمن افتراضي
            $hashed = password_hash('egyfashion2024', PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO admins (username, password) VALUES ('admin', ?)")->execute([$hashed]);
        }
    }
    return $pdo;
}

// -------------------- معالجة AJAX --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    header('Content-Type: application/json');
    $db = getDB();
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_product' && isset($_SESSION['admin_logged_in'])) {
        $stmt = $db->prepare("INSERT INTO products (name, category, price, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['category'], $_POST['price'], $_POST['image']]);
        echo json_encode(['success' => true, 'message' => 'تم إضافة المنتج']);
        exit;
    }
    
    if ($action === 'delete_product' && isset($_SESSION['admin_logged_in'])) {
        $db->prepare("DELETE FROM products WHERE id = ?")->execute([$_POST['id']]);
        echo json_encode(['success' => true]);
        exit;
    }
    
    if ($action === 'send_message') {
        $stmt = $db->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['email'], $_POST['message']]);
        echo json_encode(['success' => true, 'message' => 'تم إرسال رسالتك']);
        exit;
    }
    
    if ($action === 'get_products') {
        $stmt = $db->query("SELECT * FROM products ORDER BY id DESC");
        echo json_encode(['products' => $stmt->fetchAll()]);
        exit;
    }
    
    if ($action === 'get_messages' && isset($_SESSION['admin_logged_in'])) {
        $stmt = $db->query("SELECT * FROM messages ORDER BY id DESC");
        echo json_encode(['messages' => $stmt->fetchAll()]);
        exit;
    }
    
    echo json_encode(['success' => false]);
    exit;
}

// -------------------- معالجة لوحة التحكم --------------------
$isAdminRoute = isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/admin') !== false;
if ($isAdminRoute) {
    $db = getDB();
    
    if (isset($_POST['login'])) {
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$_POST['username']]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($_POST['password'], $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            header('Location: ?/admin');
            exit;
        }
        $error = "بيانات الدخول غير صحيحة";
    }
    
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: ?/admin');
        exit;
    }
    
    if (!isset($_SESSION['admin_logged_in'])) {
        // صفحة تسجيل الدخول
        echo '<!DOCTYPE html>
        <html dir="rtl">
        <head><meta charset="UTF-8"><title>دخول الأدمن</title><style>
            body { font-family: Arial; background: #fefaf5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .login-box { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; width: 350px; }
            input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #eedbcb; border-radius: 25px; font-family: inherit; }
            button { background: #c27e4a; color: white; border: none; padding: 12px; width: 100%; border-radius: 25px; font-weight: bold; cursor: pointer; }
            .error { color: red; margin-bottom: 15px; }
        </style></head>
        <body>
            <div class="login-box">
                <h2>🔐 لوحة تحكم Egy Fashion</h2>';
        if (isset($error)) echo '<div class="error">'.$error.'</div>';
        echo '<form method="POST">
                    <input type="text" name="username" placeholder="اسم المستخدم" required>
                    <input type="password" name="password" placeholder="كلمة المرور" required>
                    <button type="submit" name="login">دخول</button>
                </form>
            </div>
        </body>
        </html>';
        exit;
    }
    
    // لوحة التحكم
    $stmt = $db->query("SELECT COUNT(*) as count FROM products");
    $productsCount = $stmt->fetch()['count'];
    $stmt = $db->query("SELECT COUNT(*) as count FROM messages");
    $messagesCount = $stmt->fetch()['count'];
    
    echo '<!DOCTYPE html>
    <html dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>لوحة تحكم Egy Fashion</title>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: "Cairo", sans-serif; background: #fefaf5; direction: rtl; }
            .admin-container { max-width: 1300px; margin: 30px auto; padding: 20px; }
            .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
            .stats { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; }
            .stat-card { background: white; padding: 20px 30px; border-radius: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; flex: 1; min-width: 150px; }
            .stat-card i { font-size: 2rem; color: #c27e4a; margin-bottom: 10px; display: block; }
            .stat-card h3 { font-size: 1.8rem; color: #2c2a29; }
            .tabs { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; }
            .tab-btn { background: #f3ece4; border: none; padding: 12px 30px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: 0.2s; }
            .tab-btn.active { background: #c27e4a; color: white; }
            .tab-content { display: none; background: white; border-radius: 30px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
            .tab-content.active { display: block; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 12px; text-align: right; border-bottom: 1px solid #f0e2d4; }
            th { background: #fefaf5; color: #c27e4a; }
            .delete-btn { background: #e74c3c; color: white; border: none; padding: 5px 12px; border-radius: 20px; cursor: pointer; font-size: 0.8rem; }
            .add-form { margin-top: 30px; padding: 20px; background: #fefaf5; border-radius: 20px; }
            .add-form input, .add-form select { padding: 10px; border: 1px solid #eedbcb; border-radius: 25px; margin-left: 10px; margin-bottom: 10px; }
            .add-form button { background: #27ae60; color: white; border: none; padding: 10px 25px; border-radius: 25px; cursor: pointer; }
            .logout-btn { background: #e74c3c; color: white; padding: 10px 25px; border-radius: 30px; text-decoration: none; font-weight: 600; }
            .logo-admin { font-size: 1.5rem; font-weight: 800; color: #c27e4a; }
            @media (max-width: 768px) { th, td { font-size: 0.8rem; padding: 8px; } .add-form input { width: 100%; margin: 5px 0; } }
        </style>
    </head>
    <body>
        <div class="admin-container">
            <div class="admin-header">
                <div class="logo-admin">👑 Egy Fashion Admin</div>
                <a href="?/admin&logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
            </div>
            
            <div class="stats">
                <div class="stat-card"><i class="fas fa-tshirt"></i><h3>'.$productsCount.'</h3><p>منتج</p></div>
                <div class="stat-card"><i class="fas fa-envelope"></i><h3>'.$messagesCount.'</h3><p>رسالة</p></div>
            </div>
            
            <div class="tabs">
                <button class="tab-btn active" data-tab="products">📦 إدارة المنتجات</button>
                <button class="tab-btn" data-tab="messages">📩 رسائل الزوار</button>
            </div>
            
            <div id="productsTab" class="tab-content active">
                <div style="overflow-x: auto;">
                    <table id="productsTable">
                        <thead><tr><th>#</th><th>الصورة</th><th>الاسم</th><th>القسم</th><th>السعر</th><th>إجراء</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="add-form">
                    <h4>➕ إضافة منتج جديد</h4>
                    <input type="text" id="prodName" placeholder="اسم المنتج">
                    <select id="prodCat"><option value="women">حريمي</option><option value="men">رجالي</option></select>
                    <input type="number" id="prodPrice" placeholder="السعر">
                    <input type="text" id="prodImg" placeholder="رابط الصورة">
                    <button onclick="addProduct()">إضافة المنتج</button>
                </div>
            </div>
            
            <div id="messagesTab" class="tab-content">
                <div style="overflow-x: auto;">
                    <table width="100%">
                        <thead><tr><th>#</th><th>الاسم</th><th>البريد</th><th>الرسالة</th><th>التاريخ</th></tr></thead>
                        <tbody id="messagesList"></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <script>
            function loadProducts() {
                fetch(window.location.href, { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest", "Content-Type": "application/x-www-form-urlencoded" }, body: "action=get_products" })
                .then(r => r.json()).then(data => {
                    if (data.products) {
                        let html = "";
                        data.products.forEach(p => {
                            html += `<tr><td>${p.id}</td><td><img src="${p.image}" style="width:50px;height:50px;object-fit:cover;border-radius:10px;"></td><td>${p.name}</td><td>${p.category === "women" ? "حريمي" : "رجالي"}</td><td>${p.price} ج.م</td><td><button class="delete-btn" onclick="deleteProduct(${p.id})">حذف</button></td></tr>`;
                        });
                        document.querySelector("#productsTable tbody").innerHTML = html;
                    }
                });
            }
            
            function loadMessages() {
                fetch(window.location.href, { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest", "Content-Type": "application/x-www-form-urlencoded" }, body: "action=get_messages" })
                .then(r => r.json()).then(data => {
                    if (data.messages) {
                        let html = "";
                        data.messages.forEach(m => {
                            html += `<tr><td>${m.id}</td><td>${m.name}</td><td>${m.email}</td><td>${m.message.substring(0, 100)}</td><td>${m.created_at}</td></tr>`;
                        });
                        document.getElementById("messagesList").innerHTML = html;
                    }
                });
            }
            
            function addProduct() {
                const name = document.getElementById("prodName").value;
                const cat = document.getElementById("prodCat").value;
                const price = document.getElementById("prodPrice").value;
                const img = document.getElementById("prodImg").value;
                if (!name || !price) { alert("يرجى ملء البيانات"); return; }
                fetch(window.location.href, { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest", "Content-Type": "application/x-www-form-urlencoded" }, body: `action=add_product&name=${encodeURIComponent(name)}&category=${cat}&price=${price}&image=${encodeURIComponent(img)}` })
                .then(r => r.json()).then(data => { if (data.success) { alert(data.message); loadProducts(); document.getElementById("prodName").value = ""; document.getElementById("prodPrice").value = ""; document.getElementById("prodImg").value = ""; } });
            }
            
            function deleteProduct(id) {
                if (confirm("هل أنت متأكد من حذف هذا المنتج؟")) {
                    fetch(window.location.href, { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest", "Content-Type": "application/x-www-form-urlencoded" }, body: `action=delete_product&id=${id}` })
                    .then(r => r.json()).then(data => { if (data.success) { loadProducts(); } });
                }
            }
            
            document.querySelectorAll(".tab-btn").forEach(btn => {
                btn.addEventListener("click", () => {
                    document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
                    btn.classList.add("active");
                    document.querySelectorAll(".tab-content").forEach(t => t.classList.remove("active"));
                    document.getElementById(btn.dataset.tab + "Tab").classList.add("active");
                    if (btn.dataset.tab === "messages") loadMessages();
                });
            });
            
            loadProducts();
        </script>
    </body>
    </html>';
    exit;
}

// -------------------- الصفحة الرئيسية --------------------
$db = getDB();
$stmt = $db->query("SELECT * FROM products");
$products = $stmt->fetchAll();
$womenProducts = array_filter($products, fn($p) => $p['category'] === 'women');
$menProducts = array_filter($products, fn($p) => $p['category'] === 'men');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Egy Fashion | موضة مصرية أصيلة - خلفية مصرية رائعة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Cairo', sans-serif; background-color: #fefaf5; color: #2c2a29; scroll-behavior: smooth; line-height: 1.5; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1e6dc; }
        ::-webkit-scrollbar-thumb { background: #b87c4f; border-radius: 10px; }
        .container { max-width: 1300px; margin: 0 auto; padding: 0 24px; }
        
        /* Header */
        header { background: #fffaf5; box-shadow: 0 4px 20px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #f0e2d4; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; flex-wrap: wrap; gap: 20px; }
        .logo h1 { font-size: 1.9rem; font-weight: 800; background: linear-gradient(135deg, #c27e4a, #9b5e2e); background-clip: text; -webkit-background-clip: text; color: transparent; }
        .logo span { font-size: 0.85rem; display: block; color: #b87c4f; font-weight: 500; }
        .nav-links { display: flex; gap: 32px; list-style: none; }
        .nav-links a { text-decoration: none; font-weight: 600; color: #4a3b2f; transition: 0.3s; font-size: 1.05rem; padding: 8px 0; border-bottom: 2px solid transparent; cursor: pointer; }
        .nav-links a:hover, .nav-links a.active { color: #c27e4a; border-bottom-color: #c27e4a; }
        .icons-header { display: flex; gap: 20px; font-size: 1.3rem; color: #6b4c34; align-items: center; }
        .icons-header i { cursor: pointer; transition: 0.2s; }
        .icons-header i:hover { color: #c27e4a; transform: scale(1.05); }
        .cart-icon-wrapper { position: relative; display: inline-block; }
        .cart-count { position: absolute; top: -10px; right: -12px; background: #c27e4a; color: white; font-size: 0.7rem; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        
        /* Hero - خلفية مصرية */
        .hero { background: linear-gradient(135deg, rgba(0,0,0,0.45), rgba(0,0,0,0.3)), url('https://tse4.mm.bing.net/th/id/OIP.ODrpREJ22U6oJI8Opbw8qgHaEJ?pid=Api&h=220&P=0'); background-size: cover; background-position: center 25%; background-attachment: fixed; border-radius: 0 0 50px 50px; padding: 130px 0 140px; margin-bottom: 30px; position: relative; box-shadow: 0 25px 40px rgba(0,0,0,0.25); border-bottom: 3px solid #d4af37; }
        .hero::before { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at 20% 40%, rgba(212, 175, 55, 0.2) 0%, rgba(0,0,0,0.2) 90%); border-radius: 0 0 50px 50px; pointer-events: none; }
        .hero::after { content: "𓋴𓃀𓂧𓃀 𓋴𓂧𓐍𓂋 𓎛𓂋𓏏𓇌 𓋴𓈖𓃀"; font-size: 95px; position: absolute; bottom: 15px; left: 20px; opacity: 0.2; font-family: monospace; pointer-events: none; color: #ffd966; letter-spacing: 6px; text-shadow: 2px 2px 0 rgba(0,0,0,0.3); }
        .hero-content { text-align: center; position: relative; z-index: 3; }
        .hero-text h2 { font-size: 3.8rem; font-weight: 800; background: linear-gradient(135deg, #FFF6E5, #FFE2B5); background-clip: text; -webkit-background-clip: text; color: transparent; text-shadow: 0 2px 15px rgba(0,0,0,0.3); letter-spacing: -0.5px; }
        .hero-text p { font-size: 1.5rem; margin: 25px auto 35px; color: #ffffff; max-width: 700px; font-weight: 700; background: rgba(0,0,0,0.45); backdrop-filter: blur(8px); padding: 14px 32px; border-radius: 80px; display: inline-block; border: 1px solid rgba(255,215,120,0.6); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .btn-shop { background: #d98f4a; border: none; padding: 16px 52px; border-radius: 50px; color: white; font-weight: 800; font-size: 1.25rem; cursor: pointer; transition: 0.3s; box-shadow: 0 10px 25px rgba(0,0,0,0.35); letter-spacing: 0.5px; }
        .btn-shop:hover { background: #b45f2b; transform: translateY(-5px); box-shadow: 0 18px 35px rgba(0,0,0,0.45); }
        
        .section-title { text-align: center; font-size: 2.3rem; font-weight: 800; margin: 50px 0 20px; }
        .section-title span { background: linear-gradient(120deg, #e7cdb5, #f5e4d4); padding: 0 25px; border-radius: 60px; }
        .section-sub { text-align: center; color: #b1815b; margin-bottom: 40px; font-size: 1.1rem; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 35px; margin: 40px 0 60px; }
        .product-card { background: white; border-radius: 28px; overflow: hidden; transition: 0.3s; box-shadow: 0 8px 18px rgba(0,0,0,0.05); text-align: center; padding-bottom: 20px; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 30px rgba(0,0,0,0.12); }
        .product-img { width: 100%; height: 300px; object-fit: cover; }
        .product-card h3 { margin-top: 16px; font-size: 1.25rem; font-weight: 700; color: #3e2a21; }
        .price { font-weight: 800; color: #c27e4a; font-size: 1.2rem; margin: 8px 0; }
        .add-to-cart { background: #f5ebe2; border: none; padding: 8px 20px; border-radius: 40px; font-weight: 600; font-family: 'Cairo', sans-serif; color: #a56437; margin-top: 8px; cursor: pointer; transition: 0.2s; }
        .add-to-cart:hover { background: #c27e4a; color: white; }
        
        .tabs-container { display: flex; justify-content: center; gap: 20px; margin: 20px 0 30px; }
        .tab-btn { background: #f3ece4; border: none; padding: 12px 38px; font-size: 1.2rem; font-weight: 700; border-radius: 60px; cursor: pointer; transition: 0.3s; color: #6a4e38; }
        .tab-btn.active-tab { background: #c27e4a; color: white; box-shadow: 0 5px 12px rgba(194,126,74,0.3); }
        .category-section { display: none; animation: fade 0.4s ease; }
        .category-section.active-cat { display: block; }
        @keyframes fade { from { opacity: 0; transform: translateY(10px);} to { opacity: 1; transform: translateY(0);} }
        
        .contact-section { background: #fffbf7; border-radius: 48px; padding: 50px 30px; margin: 60px 0; box-shadow: 0 12px 28px rgba(0,0,0,0.05); }
        .contact-container { display: flex; flex-wrap: wrap; gap: 40px; justify-content: space-between; }
        .contact-info { flex: 1; min-width: 250px; }
        .contact-info h3 { font-size: 1.8rem; color: #3e2a21; margin-bottom: 20px; }
        .contact-detail { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; font-size: 1.1rem; }
        .contact-detail i { width: 40px; height: 40px; background: #f3e4d8; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #c27e4a; font-size: 1.2rem; }
        .contact-form { flex: 1; background: white; padding: 30px; border-radius: 32px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .contact-form input, .contact-form textarea { width: 100%; padding: 14px 18px; margin-bottom: 18px; border: 1px solid #eedbcb; border-radius: 28px; font-family: 'Cairo', sans-serif; background: #fefaf7; }
        .contact-form button { background: #c27e4a; color: white; border: none; padding: 12px 28px; border-radius: 40px; font-weight: bold; cursor: pointer; width: 100%; font-size: 1rem; }
        .map-placeholder { margin-top: 30px; background: #e7dbcf; height: 180px; border-radius: 28px; display: flex; align-items: center; justify-content: center; color: #6a4e38; font-weight: 500; }
        
        .cart-sidebar { position: fixed; top: 0; left: -450px; width: 420px; height: 100vh; background: #fffef9; box-shadow: -5px 0 25px rgba(0,0,0,0.15); z-index: 2000; transition: left 0.3s ease; display: flex; flex-direction: column; font-family: 'Cairo', sans-serif; border-right: 1px solid #eedbcb; }
        .cart-sidebar.open { left: 0; }
        .cart-header { padding: 25px; border-bottom: 1px solid #f0e2d4; display: flex; justify-content: space-between; align-items: center; background: #fffaf5; }
        .cart-items { flex: 1; overflow-y: auto; padding: 20px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1e1d4; }
        .cart-item-info h4 { font-size: 1rem; margin-bottom: 4px; }
        .cart-item-price { color: #c27e4a; font-weight: bold; }
        .remove-item { background: none; border: none; color: #bc6f42; cursor: pointer; font-size: 0.85rem; transition: 0.2s; }
        .cart-total { padding: 20px; border-top: 1px solid #f0e2d4; font-weight: 800; font-size: 1.2rem; background: white; }
        .checkout-btn { background: #c27e4a; color: white; border: none; width: calc(100% - 40px); margin: 15px 20px 25px; padding: 14px; border-radius: 40px; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.2s; }
        .checkout-btn:hover { background: #9b5e2e; transform: scale(0.98); }
        .close-cart { background: none; border: none; font-size: 1.8rem; cursor: pointer; color: #7c5f48; }
        .toast-msg { position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); background: #2c2a29; color: #f7ede3; padding: 12px 28px; border-radius: 60px; z-index: 2100; opacity: 0; transition: 0.2s; pointer-events: none; font-weight: 500; }
        footer { background: #2a241f; color: #e9dbcf; padding: 40px 0 20px; border-radius: 30px 30px 0 0; margin-top: 40px; }
        .footer-content { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px; }
        .footer-col h4 { font-size: 1.2rem; margin-bottom: 15px; color: #e7bf9b; }
        .footer-col a { color: #cfbba9; text-decoration: none; cursor: pointer; }
        .social i { font-size: 1.5rem; margin-left: 15px; cursor: pointer; }
        .copyright { text-align: center; padding-top: 30px; font-size: 0.8rem; border-top: 1px solid #41342b; margin-top: 30px; }
        @media (max-width: 768px) { .navbar { flex-direction: column; } .hero-text h2 { font-size: 2.2rem; } .cart-sidebar { width: 100%; left: -100%; } .hero { background-attachment: scroll; padding: 80px 0; } }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="navbar">
            <div class="logo">
                <h1>Egy Fashion</h1>
                <span>🇪🇬 Egyptian Authentic Style</span>
            </div>
            <ul class="nav-links">
                <li><a id="nav-home">الرئيسية</a></li>
                <li><a id="nav-women">الحريمي</a></li>
                <li><a id="nav-men">الرجالي</a></li>
                <li><a id="nav-contact">اتصل بنا</a></li>
            </ul>
            <div class="icons-header">
                <i class="fas fa-search"></i>
                <i class="fas fa-heart"></i>
                <div class="cart-icon-wrapper">
                    <i class="fas fa-shopping-bag" id="cartIcon"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <section class="hero" id="homeSection">
        <div class="container hero-content">
            <div class="hero-text">
                <h2>موضة مصر الخالدة<br>بإطلالة عصرية</h2>
                <p>اكتشف تشكيلات مستوحاة من حضارة عريقة وأناقة لا تضاهى</p>
                <button class="btn-shop" id="heroShopBtn">تسوق التشكيلات الآن</button>
            </div>
        </div>
    </section>

    <div class="container" id="shopContainer">
        <div class="tabs-container">
            <button class="tab-btn active-tab" data-cat="women">👗 قسم الحريمي</button>
            <button class="tab-btn" data-cat="men">👔 قسم الرجالي</button>
        </div>

        <div id="womenSection" class="category-section active-cat">
            <div class="section-title"><span>تشكيلة الحريمي</span></div>
            <div class="section-sub">إطلالات أنيقة تناسب المرأة العصرية</div>
            <div class="products-grid" id="womenGrid"></div>
        </div>

        <div id="menSection" class="category-section">
            <div class="section-title"><span>تشكيلة الرجالي</span></div>
            <div class="section-sub">كلاسيكية عصرية و جودة فاخرة</div>
            <div class="products-grid" id="menGrid"></div>
        </div>
    </div>

    <div class="container" id="contactSection" style="display: none;">
        <div class="contact-section">
            <div class="section-title"><span>تواصل مع فريق Egy Fashion</span></div>
            <div class="contact-container">
                <div class="contact-info">
                    <h3>📞 نرحب باستفساراتكم</h3>
                    <div class="contact-detail"><i class="fas fa-map-marker-alt"></i> <span>مصر - القاهرة، مدينة مصر الجديدة</span></div>
                    <div class="contact-detail"><i class="fas fa-phone-alt"></i> <span>+20 102 345 6789</span></div>
                    <div class="contact-detail"><i class="fas fa-envelope"></i> <span>support@egyfashion.com</span></div>
                    <div class="contact-detail"><i class="fas fa-clock"></i> <span>السبت - الخميس: 10ص - 10م</span></div>
                    <div class="map-placeholder"><i class="fas fa-map-marked-alt"></i> &nbsp; موقعنا: القاهرة - مول مصر</div>
                </div>
                <div class="contact-form">
                    <h3>أرسل لنا رسالة</h3>
                    <input type="text" id="contactName" placeholder="الاسم الكامل">
                    <input type="email" id="contactEmail" placeholder="البريد الإلكتروني">
                    <textarea rows="4" id="contactMsg" placeholder="نص الرسالة..."></textarea>
                    <button id="sendContactBtn">إرسال الرسالة</button>
                </div>
            </div>
        </div>
    </div>
</main>

<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-col"><h4>Egy Fashion</h4><p>موضة مصرية أصيلة تجمع بين الأصالة والحداثة.</p></div>
            <div class="footer-col"><h4>روابط سريعة</h4><p><a id="footerHome">الرئيسية</a></p><p><a id="footerContact">اتصل بنا</a></p><p><a>سياسة الإرجاع</a></p></div>
            <div class="footer-col"><h4>تواصل معنا</h4><p>info@egyfashion.com</p><div class="social"><i class="fab fa-instagram"></i><i class="fab fa-facebook"></i><i class="fab fa-tiktok"></i></div></div>
        </div>
        <div class="copyright">© 2025 Egy Fashion – مستوحى من جمال مصر الخالد – خلفية تعكس عراقة الحضارة المصرية</div>
    </div>
</footer>

<div id="toastMsg" class="toast-msg">✨ تم التحديث</div>

<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header"><h3>🛍️ سلة التسوق</h3><button class="close-cart" id="closeCartBtn">&times;</button></div>
    <div class="cart-items" id="cartItemsList"><p style="text-align:center; color:#b87c4f;">السلة فارغة</p></div>
    <div class="cart-total" id="cartTotal">الإجمالي: 0 ج.م</div>
    <button class="checkout-btn" id="checkoutBtn">💳 إتمام الطلب</button>
</div>

<script>
    // منتجات من قاعدة البيانات (تم تمريرها من PHP)
    const womenProducts = <?php echo json_encode(array_values($womenProducts)); ?>;
    const menProducts = <?php echo json_encode(array_values($menProducts)); ?>;
    let cart = [];

    function updateCartUI() {
        const cartItemsDiv = document.getElementById('cartItemsList');
        const cartTotalSpan = document.getElementById('cartTotal');
        const cartCountSpan = document.getElementById('cartCount');
        if (!cartItemsDiv) return;
        if (cart.length === 0) {
            cartItemsDiv.innerHTML = '<p style="text-align:center; color:#b87c4f;">السلة فارغة</p>';
            cartTotalSpan.innerText = `الإجمالي: 0 ج.م`;
            cartCountSpan.innerText = '0';
            return;
        }
        let html = '';
        let total = 0;
        cart.forEach((item, idx) => {
            total += item.price;
            html += `<div class="cart-item"><div class="cart-item-info"><h4>${item.name}</h4><div class="cart-item-price">${item.price} ج.م</div></div><button class="remove-item" data-idx="${idx}">🗑️ إزالة</button></div>`;
        });
        cartItemsDiv.innerHTML = html;
        cartTotalSpan.innerText = `الإجمالي: ${total.toLocaleString()} ج.م`;
        cartCountSpan.innerText = cart.length;
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const idx = parseInt(btn.getAttribute('data-idx'));
                if (!isNaN(idx)) { cart.splice(idx, 1); updateCartUI(); showToast("🗑️ تم إزالة المنتج"); }
            });
        });
    }

    function addToCart(product) {
        if (cart.find(item => item.id === product.id)) {
            showToast(`⚠️ ${product.name} موجود بالفعل`);
            return;
        }
        cart.push({ id: product.id, name: product.name, price: product.price });
        updateCartUI();
        showToast(`✅ تم إضافة ${product.name} إلى السلة`);
    }

    function showToast(msg) {
        const toast = document.getElementById('toastMsg');
        toast.style.opacity = '1';
        toast.innerText = msg;
        setTimeout(() => { toast.style.opacity = '0'; }, 1800);
    }

    function renderProducts() {
        const womenGrid = document.getElementById('womenGrid');
        const menGrid = document.getElementById('menGrid');
        womenGrid.innerHTML = ''; menGrid.innerHTML = '';
        womenProducts.forEach(p => { womenGrid.appendChild(createCard(p)); });
        menProducts.forEach(p => { menGrid.appendChild(createCard(p)); });
    }
    
    function createCard(product) {
        const div = document.createElement('div'); div.className = 'product-card';
        div.innerHTML = `<img class="product-img" src="${product.image}" alt="${product.name}" loading="lazy"><h3>${product.name}</h3><div class="price">${product.price} ج.م</div><button class="add-to-cart">أضف إلى السلة 🛒</button>`;
        div.querySelector('.add-to-cart').addEventListener('click', () => addToCart(product));
        return div;
    }

    function completeOrder() {
        if (cart.length === 0) { showToast("🛒 السلة فارغة، أضف منتجات أولاً"); return; }
        const total = cart.reduce((sum, i) => sum + i.price, 0);
        showToast(`🎉 تم إتمام الطلب بنجاح! القيمة الإجمالية ${total.toLocaleString()} ج.م. شكراً لتسوقك مع Egy Fashion ✨`);
        cart = [];
        updateCartUI();
        document.getElementById('cartSidebar').classList.remove('open');
    }

    // Navigation
    const homeSection = document.getElementById('homeSection');
    const shopContainer = document.getElementById('shopContainer');
    const contactPage = document.getElementById('contactSection');
    const womenSectionDiv = document.getElementById('womenSection');
    const menSectionDiv = document.getElementById('menSection');
    
    function showHome() { homeSection.style.display = 'block'; shopContainer.style.display = 'block'; contactPage.style.display = 'none'; }
    function showContact() { homeSection.style.display = 'none'; shopContainer.style.display = 'none'; contactPage.style.display = 'block'; }
    
    document.getElementById('nav-home')?.addEventListener('click', () => { showHome(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
    document.getElementById('nav-contact')?.addEventListener('click', () => { showContact(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
    document.getElementById('footerHome')?.addEventListener('click', () => { showHome(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
    document.getElementById('footerContact')?.addEventListener('click', () => { showContact(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
    document.getElementById('nav-women')?.addEventListener('click', (e) => { e.preventDefault(); showHome(); switchCategory('women'); document.getElementById('womenSection').scrollIntoView({ behavior: 'smooth' }); });
    document.getElementById('nav-men')?.addEventListener('click', (e) => { e.preventDefault(); showHome(); switchCategory('men'); document.getElementById('menSection').scrollIntoView({ behavior: 'smooth' }); });
    document.getElementById('heroShopBtn')?.addEventListener('click', () => { showHome(); switchCategory('women'); document.getElementById('womenSection').scrollIntoView({ behavior: 'smooth' }); });
    
    const tabBtns = document.querySelectorAll('.tab-btn');
    function switchCategory(category) {
        if (category === 'women') { womenSectionDiv.classList.add('active-cat'); menSectionDiv.classList.remove('active-cat'); tabBtns.forEach(btn => { if(btn.getAttribute('data-cat') === 'women') btn.classList.add('active-tab'); else btn.classList.remove('active-tab'); }); }
        else { womenSectionDiv.classList.remove('active-cat'); menSectionDiv.classList.add('active-cat'); tabBtns.forEach(btn => { if(btn.getAttribute('data-cat') === 'men') btn.classList.add('active-tab'); else btn.classList.remove('active-tab'); }); }
    }
    tabBtns.forEach(btn => { btn.addEventListener('click', () => { showHome(); switchCategory(btn.getAttribute('data-cat')); }); });
    
    const cartSidebar = document.getElementById('cartSidebar');
    document.getElementById('cartIcon')?.addEventListener('click', () => cartSidebar.classList.add('open'));
    document.getElementById('closeCartBtn')?.addEventListener('click', () => cartSidebar.classList.remove('open'));
    document.getElementById('checkoutBtn')?.addEventListener('click', completeOrder);
    document.addEventListener('click', (e) => { if (!cartSidebar.contains(e.target) && e.target.id !== 'cartIcon' && !e.target.closest('.cart-icon-wrapper')) cartSidebar.classList.remove('open'); });
    
    document.getElementById('sendContactBtn')?.addEventListener('click', () => {
        const name = document.getElementById('contactName')?.value.trim();
        const email = document.getElementById('contactEmail')?.value.trim();
        const message = document.getElementById('contactMsg')?.value.trim();
        if (!name || !email || !message) { showToast("❌ الرجاء ملء جميع الحقول"); return; }
        if (!email.includes('@')) { showToast("📧 بريد إلكتروني غير صحيح"); return; }
        fetch(window.location.href, { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest", "Content-Type": "application/x-www-form-urlencoded" }, body: `action=send_message&name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&message=${encodeURIComponent(message)}` })
        .then(r => r.json()).then(data => { if (data.success) { showToast(data.message); document.getElementById('contactName').value = ''; document.getElementById('contactEmail').value = ''; document.getElementById('contactMsg').value = ''; } });
    });
    
    renderProducts();
    updateCartUI();
    showHome();
    switchCategory('women');
</script>
</body>
</html>
-- =====================================================
-- قاعدة بيانات متجر Egy Fashion
-- =====================================================

-- 1. جدول المنتجات
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` enum('women','men') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. جدول رسائل الاتصال
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. جدول الأدمن
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- إدخال البيانات (منتجات + أدمن)
-- =====================================================

-- 4. إضافة حساب أدمن (username: admin | password: egyfashion2024)
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- 5. إضافة منتجات الحريمي (women)
INSERT INTO `products` (`name`, `category`, `price`, `image`) VALUES
('فستان كتان مصري', 'women', 1250, 'https://tse2.mm.bing.net/th/id/OIP.aCwQeUSdAHApJI6Md5Wv5QHaHa?pid=Api&h=220&P=0'),
('بلوزة حرير بأكمام واسعة', 'women', 890, 'https://tse4.mm.bing.net/th/id/OIP.YUq_tuTLeWm-D-PmBsEHCgHaHa?pid=Api&h=220&P=0'),
('جاكيت جينز عصري', 'women', 1600, 'https://tse1.mm.bing.net/th/id/OIP.21sLDXQwfzjUzz2K6OMbsAHaHa?pid=Api&h=220&P=0'),
('تنورة ميدي بليسه', 'women', 720, 'https://tse3.mm.bing.net/th/id/OIP.gzebbdkONgyyErAbVa0DpQHaKA?pid=Api&h=220&P=0'),
('كارديجان صوف ناعم', 'women', 1150, 'https://tse1.mm.bing.net/th/id/OIP.35oJXOGVel7t6nXly4k-owHaHa?pid=Api&h=220&P=0'),
('فساتين سهرة أنيقة', 'women', 2350, 'https://tse3.mm.bing.net/th/id/OIP.wp9sw4O4rhXSVYRWLeyUpgHaJ3?pid=Api&h=220&P=0'),
('طقم كاجوال كتان', 'women', 1850, 'https://tse3.mm.bing.net/th/id/OIP.jBtJ_hBW30wzgjZdSK41tQHaJ2?pid=Api&h=220&P=0'),
('عباية سوداء أنيقة', 'women', 2100, 'https://tse2.mm.bing.net/th/id/OIP.42xFSYQwf-bVcIOpVFdGegHaHa?pid=Api&h=220&P=0'),
('بنطلون واسع بقصة عصرية', 'women', 980, 'https://tse1.mm.bing.net/th/id/OIP.BBxoKcpnev8vfuykr_zh7QHaJ3?pid=Api&h=220&P=0');

-- 6. إضافة منتجات الرجالي (men)
INSERT INTO `products` (`name`, `category`, `price`, `image`) VALUES
('قميص كلاسيكي قطني', 'men', 950, 'https://tse2.mm.bing.net/th/id/OIP.JTStnkz6iHGCHTvhDYJB_gHaIS?pid=Api&h=220&P=0'),
('بنطلون جينز رجالي', 'men', 1280, 'https://tse3.mm.bing.net/th/id/OIP.9Pm0j3UNa7xXhtL2LyglmwHaHa?pid=Api&h=220&P=0'),
('بلوفر صوف بزخارف', 'men', 1450, 'https://tse4.mm.bing.net/th/id/OIP.lLtH3gQx3eodKjk1g9hEHAHaHa?pid=Api&h=220&P=0'),
('جاكيت جلدي عصري', 'men', 2200, 'https://tse1.mm.bing.net/th/id/OIP.kOAAhMmDh4ZcXfPmcQ8S4wAAAA?pid=Api&h=220&P=0'),
('تي شيرت بألوان ترابية', 'men', 490, 'https://tse4.mm.bing.net/th/id/OIP.VT_uEhF3aTFBD36p2zYG9QHaLF?pid=Api&h=220&P=0'),
('بدلة رسمية عصرية', 'men', 3250, 'https://tse2.mm.bing.net/th/id/OIP.OXXi2idrBmrmMOe0708zRwHaII?pid=Api&h=220&P=0'),
('جزم رياضية فاخرة', 'men', 1650, 'https://tse1.mm.bing.net/th/id/OIP.mijjIxqRBRMyTEhNHbeFGAHaF9?pid=Api&h=220&P=0'),
('كاروهات شتوية مريحة', 'men', 1350, 'https://tse3.mm.bing.net/th/id/OIP.UI257hiXCeYxTcidS1_1pwHaLH?pid=Api&h=220&P=0'),
('تيشيرت بياقة عالية', 'men', 620, 'https://tse2.mm.bing.net/th/id/OIP.QDKPrCzbJzjKcHEBGnj0MwHaJ3?pid=Api&h=220&P=0');
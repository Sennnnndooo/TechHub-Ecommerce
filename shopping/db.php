<?php
$host = "localhost"; $user = "root"; $pass = "root"; $db = "ecommerce_db";
$conn = mysqli_connect($host, $user, $pass);
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$db`");
mysqli_select_db($conn, $db);

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  description VARCHAR(255) DEFAULT ''
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(150) DEFAULT '',
  description TEXT,
  specs TEXT,
  price DECIMAL(10,2) NOT NULL,
  old_price DECIMAL(10,2) DEFAULT NULL,
  stock INT NOT NULL DEFAULT 0,
  category_id INT NOT NULL,
  image VARCHAR(255) DEFAULT '',
  visible TINYINT(1) DEFAULT 1,
  is_featured TINYINT(1) DEFAULT 0,
  is_best_seller TINYINT(1) DEFAULT 0,
  is_new_arrival TINYINT(1) DEFAULT 0,
  sold INT DEFAULT 0,
  FOREIGN KEY (category_id) REFERENCES categories(id)
)");


$hasCartToken = false;
$cols = @mysqli_query($conn, "SHOW COLUMNS FROM cart_items");
if ($cols) {
    while ($c = mysqli_fetch_assoc($cols)) {
        if ($c["Field"] === "cart_token") { $hasCartToken = true; break; }
    }
}

if (!$hasCartToken) {
    mysqli_query($conn, "DROP TABLE IF EXISTS cart_items");
    mysqli_query($conn, "CREATE TABLE cart_items (
      id INT AUTO_INCREMENT PRIMARY KEY,
      cart_token VARCHAR(64) NOT NULL,
      product_id INT NOT NULL,
      quantity INT NOT NULL DEFAULT 1,
      UNIQUE KEY uq_cart (cart_token, product_id),
      FOREIGN KEY (product_id) REFERENCES products(id)
    )");
}


if ((int)mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM categories"))[0] === 0) {

    $cats = [
      ['Keyboards','Mechanical, wireless and low-profile keyboards.'],
      ['Mice','Ultralight, wireless and ergonomic gaming mice.'],
      ['Headsets','Wired and wireless headsets with clear mics.'],
      ['Monitors','High refresh rate and ultrawide displays.'],
      ['PC Cases','Mid-tower, compact and full-tower cases.'],
      ['Cooling','AIO liquid coolers, air coolers and fans.'],
      ['Memory','DDR4 and DDR5 desktop memory kits.'],
      ['Streaming','Microphones and gear for creators.'],
    ];
    $cs = $conn->prepare("INSERT INTO categories (name, description) VALUES (?,?)");
    foreach ($cats as $c) { $cs->bind_param("ss", $c[0], $c[1]); $cs->execute(); }

    $prods = [
      ['VX-K75 Pro Mechanical Keyboard', 6499, 7499, 42, 1,
        'Full-size mechanical keyboard with hot-swappable linear switches.',
        'Layout: Full-size (104) | Switches: Linear hot-swap | Backlight: Per-key RGB',
        1,1,0, 312],
      ['VX-K60 Compact TKL Keyboard', 3999, null, 4, 1,
        'Tenkeyless compact mechanical keyboard.', 'Layout: TKL (87)',
        0,0,1, 64],
      ['VX-K90 Wireless Low-Profile Keyboard', 8299, null, 0, 1,
        'Low-profile wireless mechanical keyboard.', 'Connectivity: 2.4G + BT',
        0,0,0, 41],
      ['Glide M3 Ultralight Mouse', 2999, null, 65, 2,
        'Ultralight 58g gaming mouse.', 'Weight: 58g | Sensor: 26K DPI',
        1,1,0, 203],
      ['Glide M9 Wireless Pro Mouse', 5499, 5999, 18, 2,
        'Wireless pro-grade gaming mouse.', 'Weight: 62g | Wireless: 2.4G',
        0,0,1, 88],
      ['Glide M1 Ergonomic Mouse', 1499, null, 3, 2,
        'Ergonomic office and gaming mouse.', 'Sensor: 16K DPI',
        0,0,0, 97],
      ['Echo H7 Wireless Headset', 7999, 8999, 25, 3,
        'Wireless gaming headset with detachable mic.', 'Battery: 30h | Driver: 50mm',
        1,1,0, 142],
      ['Echo H3 Stereo Headset', 2499, null, 40, 3,
        'Wired stereo headset with clear mic.', 'Connection: 3.5mm',
        0,1,0, 176],
      ['Echo H9 Studio Headset', 11999, null, 0, 3,
        'Studio-grade monitoring headset.', 'Driver: 45mm | Impedance: 32Ω',
        0,0,0, 19],
      ['Vista 27" QHD 170Hz Monitor', 18999, 21999, 12, 4,
        'QHD 170Hz IPS gaming monitor.', 'Resolution: 2560×1440 | Refresh: 170Hz',
        1,1,1, 76],
      ['Vista 34" Ultrawide Curved Monitor', 32999, null, 2, 4,
        'UWQHD 165Hz ultrawide curved.', 'Resolution: 3440×1440 | Curvature: 1500R',
        0,0,1, 19],
      ['Forge 4000X Mid-Tower Case', 5999, null, 15, 5,
        'Mid-tower ATX case with tempered glass.', 'Form factor: ATX | Fans: 3×120mm',
        0,0,0, 88],
      ['Cyclone 120 RGB Fan (3-Pack)', 2299, null, 30, 6,
        'Three 120mm RGB case fans with hub.', 'Speed: 1800 RPM | RGB: Addressable',
        0,1,0, 120],
      ['Pulse DDR5 32GB 6000MHz', 7299, null, 20, 7,
        'DDR5 32GB (2×16GB) 6000MHz CL30.', 'Speed: 6000MHz | Latency: CL30',
        1,1,0, 109],
      ['Wave USB Streaming Microphone', 4999, null, 22, 8,
        'USB condenser microphone for streaming.', 'Pattern: Cardioid | Sample: 24-bit',
        0,0,1, 81],
      ['Wave Boom Arm + Shock Mount', 2999, null, 18, 8,
        'Adjustable boom arm bundle.', 'Reach: 32"',
        0,0,0, 44],
    ];
    $ps = $conn->prepare(
      "INSERT INTO products
        (name, price, old_price, stock, category_id, description, specs,
         is_featured, is_best_seller, is_new_arrival, sold)
       VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($prods as $p) {
        $ps->bind_param("sdiisssiiii",
            $p[0],$p[1],$p[2],$p[3],$p[4],$p[5],$p[6],
            $p[7],$p[8],$p[9],$p[10]);
        $ps->execute();
    }

}
$imgCount    = (int)mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM products WHERE image IS NOT NULL AND image != ''")
)[0];
$prodCount   = (int)mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM products")
)[0];

if ($imgCount === 0 && $prodCount > 0) {
    $imageMap = [
        1  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K75+Pro',
        2  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K60+TKL',
        3  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K90+Wireless',
        4  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M3',
        5  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M9+Pro',
        6  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M1',
        7  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H7',
        8  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H3',
        9  => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H9',
        10 => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Vista+27',
        11 => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Vista+34',
        12 => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Forge+4000X',
        13 => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Cyclone+120',
        14 => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Pulse+DDR5',
        15 => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Wave+USB',
        16 => 'https://placehold.co/600x450/0A192F/4DA3FF?text=Wave+Boom',
    ];
    $imgStmt = $conn->prepare("UPDATE products SET image=? WHERE id=?");
    foreach ($imageMap as $pid => $imgUrl) {
        $imgStmt->bind_param("si", $imgUrl, $pid);
        $imgStmt->execute();
    }
    $imgStmt->close();
}
?>
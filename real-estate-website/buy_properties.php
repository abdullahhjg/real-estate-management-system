<?php
include "db.php";

$type = 'buy';
$city = $_GET['city'] ?? '';

// Filter by city only - no keyword search
$sql = "SELECT * FROM properties 
        WHERE property_type = 'buy'";

if (!empty($city)) {
    $sql .= " AND location = '" . mysqli_real_escape_string($conn, $city) . "'";
}

$result = mysqli_query($conn, $sql);
$totalProperties = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buy Properties</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(10,15,25,0.95), rgba(10,15,25,0.95)), url('images/properties-bg.JPG');
            background-size: cover;
            background-position: center;
            color: white;
            min-height: 100vh;
        }

        .header-section {
            padding: 60px 20px 40px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.1);
        }

        .header-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .header-section p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .property-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 30px;
            margin: 50px 0;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .property-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.15);
            overflow: hidden;
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.45);
            border-color: rgba(255,255,255,0.25);
        }

        .property-image {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
        }

        .property-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .property-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #16a34a;
            color: white;
            padding: 6px 14px;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 20px;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .property-content {
            padding: 22px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .property-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #fff;
        }

        .property-location {
            opacity: 0.85;
            font-size: 0.95rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .property-price {
            font-weight: 700;
            font-size: 1.4rem;
            color: #ff9f43;
            margin-bottom: 12px;
        }

        .property-description {
            font-size: 0.9rem;
            opacity: 0.85;
            margin-bottom: 15px;
            flex-grow: 1;
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
        }

        .no-results h3 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #ff6b6b;
        }

        .no-results p {
            font-size: 1.1rem;
            opacity: 0.8;
        }

        .nav-bar {
            background: linear-gradient(90deg, #0b1220, #16212b);
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            box-shadow: 0 6px 20px rgba(3,7,18,0.5);
        }

        .nav-bar-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #ffffff;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: #dbe6ef;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .btn-custom {
            background: linear-gradient(135deg, #ff9f43, #ff7a18);
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255,159,67,0.3);
            color: white;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="nav-bar">
    <div class="nav-bar-content">
        <div class="logo">🏠 RealEstate</div>
        <div class="nav-links">
            <a href="index.php">← Back to Home</a>
        </div>
    </div>
</nav>

<!-- HEADER -->
<div class="header-section">
    <h1>🏡 Buy Properties</h1>
    <p>
        <?php 
        if (!empty($city)) {
            echo 'Showing <strong>' . htmlspecialchars($city) . '</strong>';
        } else {
            echo 'All Buy Properties';
        }
        ?> — <span style="color:#ff9f43;"><?= $totalProperties ?> Available</span>
    </p>
</div>

<!-- PROPERTIES GRID -->
<div style="padding: 0 20px;">
    <?php if ($totalProperties > 0) { ?>
        <div class="property-grid">
            <?php while ($row = mysqli_fetch_assoc($result)) { 
                // Gather images
                $imgs = [];
                if (!empty($row['image'])) $imgs[] = $row['image'];
                $gq = mysqli_query($conn, "SELECT filename FROM property_images WHERE property_id=" . (int)$row['property_id'] . " ORDER BY created_at ASC");
                while ($gr = mysqli_fetch_assoc($gq)) $imgs[] = $gr['filename'];
            ?>
                <div class="property-card">
                    <div class="property-image">
                        <?php if (count($imgs) > 0) { ?>
                            <img src="images/<?= htmlspecialchars($imgs[0]) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                        <?php } else { ?>
                            <div style="width:100%; height:100%; background:#333; display:flex; align-items:center; justify-content:center;">
                                <span style="opacity:0.5;">No Image</span>
                            </div>
                        <?php } ?>
                        <span class="property-badge">FOR SALE</span>
                    </div>

                    <div class="property-content">
                        <h3 class="property-title"><?= htmlspecialchars($row['title']) ?></h3>
                        <p class="property-location">📍 <?= htmlspecialchars($row['location']) ?></p>
                        <p class="property-price">$<?= number_format($row['price']) ?></p>
                        <p class="property-description"><?= htmlspecialchars(substr($row['description'], 0, 100)) . (strlen($row['description']) > 100 ? '...' : '') ?></p>
                        
                        <button style="
                            width: 100%;
                            padding: 12px;
                            background: linear-gradient(135deg,#ff9f43,#ff7a18);
                            color: white;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.transform='scale(1.03)'; this.style.boxShadow='0 10px 25px rgba(255,159,67,0.45)'"
                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                        >
                            View Details
                        </button>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="no-results">
            <h3>❌ No Properties Found</h3>
            <p>No buy properties available in <?= htmlspecialchars($city) ?>.</p>
            <a href="index.php" class="btn-custom" style="display: inline-block; margin-top: 20px;">← Back to Home</a>
        </div>
    <?php } ?>
</div>

<!-- FOOTER -->
<footer style="margin-top: 60px; padding: 30px 20px; text-align: center; border-top: 1px solid rgba(255,255,255,0.1); opacity: 0.7;">
    <p>© 2026 RealEstate | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

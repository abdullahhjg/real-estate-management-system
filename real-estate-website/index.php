<?php
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    <title>Real Estate</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<header
    style="
        position: sticky;
        top: 0;
        z-index: 1000;
        background: linear-gradient(90deg,#0b1220,#16212b);
        padding: 12px 36px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 6px 20px rgba(3,7,18,0.5);
        font-family: 'Segoe UI', system-ui, sans-serif;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    "
>
    <!-- LOGO -->
    <div
        class="logo"
        style="
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #ffffff;
        "
    >
        🏠 Real Estate
    </div>

    <!-- NAV LINKS -->
     <nav style="display:flex; align-items:center; gap:26px;">

          <a href="#" 
              style="color:#dbe6ef; text-decoration:none; font-weight:600; padding:8px 10px; border-radius:6px; transition:all 140ms ease;"
              onmouseover="this.style.background='rgba(255,255,255,0.03)'; this.style.color='#fff'"
              onmouseout="this.style.background='transparent'; this.style.color='#dbe6ef'"
          >Home</a>

          <a href="#properties"
              style="color:#dbe6ef; text-decoration:none; font-weight:600; padding:8px 10px; border-radius:6px; transition:all 140ms ease;"
              onmouseover="this.style.background='rgba(255,255,255,0.03)'; this.style.color='#fff'"
              onmouseout="this.style.background='transparent'; this.style.color='#dbe6ef'"
          >Properties</a>

          <a href="#"
              style="color:#dbe6ef; text-decoration:none; font-weight:600; padding:8px 10px; border-radius:6px; transition:all 140ms ease;"
              onmouseover="this.style.background='rgba(255,255,255,0.03)'; this.style.color='#fff'"
              onmouseout="this.style.background='transparent'; this.style.color='#dbe6ef'"
          >About</a>

         <a href="#contact"
              style="color:#dbe6ef; text-decoration:none; font-weight:600; padding:8px 10px; border-radius:6px; transition:all 140ms ease;"
              onmouseover="this.style.background='rgba(255,255,255,0.03)'; this.style.color='#fff'"
              onmouseout="this.style.background='transparent'; this.style.color='#dbe6ef'"
         >Contact</a>

          <!-- ADMIN BUTTON -->
          <a href="admin/login.php"
              style="
                     background-color:#ff9f43;
                     color:white;
                     padding:8px 18px;
                     border-radius:999px;
                     text-decoration:none;
                     font-weight:700;
                     box-shadow: 0 6px 18px rgba(255,159,67,0.18);
                     transition:transform 160ms ease, background 160ms ease;
              "
              onmouseover="this.style.backgroundColor='#ff8c1a'; this.style.transform='translateY(-3px)'"
              onmouseout="this.style.backgroundColor='#ff9f43'; this.style.transform='translateY(0)'"
          >
                Admin Login
          </a>

     </nav>
</header>

<!-- HERO SECTION -->
 <section class="hero"
    style="
        position: relative;
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
        padding: 0 20px;
    "
>

    <!-- Background Image Slider -->
<img id="heroBg" src="images/hero1.jpg"
    alt="Hero Image"
    style="
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        object-fit:cover;
        z-index:-2;
        opacity:1;
        transition:opacity 1.2s ease-in-out;
        transform: scale(1);
    "
>



    <!-- Dark Overlay -->
    <div
        style="
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(137, 118, 118, 0);
            z-index: -1;
        "
    ></div>



    <!-- Slider Controls -->
<button id="prevHero"
    style="
        position:absolute;
        top:50%;
        left:25px;
        transform:translateY(-50%);
        width:48px;
        height:48px;
        border:none;
        border-radius:50%;
        background:rgba(0,0,0,0.45);
        color:white;
        font-size:22px;
        cursor:pointer;
        z-index:10;
        display:flex;
        align-items:center;
        justify-content:center;
        transition:0.3s;
    "
    onmouseover="this.style.background='rgba(0,0,0,0.7)'"
    onmouseout="this.style.background='rgba(0,0,0,0.45)'"
>
    ‹
</button>

<button id="nextHero"
    style="
        position:absolute;
        top:50%;
        right:25px;
        transform:translateY(-50%);
        width:48px;
        height:48px;
        border:none;
        border-radius:50%;
        background:rgba(0,0,0,0.45);
        color:white;
        font-size:22px;
        cursor:pointer;
        z-index:10;
        display:flex;
        align-items:center;
        justify-content:center;
        transition:0.3s;
    "
    onmouseover="this.style.background='rgba(0,0,0,0.7)'"
    onmouseout="this.style.background='rgba(0,0,0,0.45)'"
>
    ›
</button>

<!-- Dots -->
<div id="heroDots"
    style="
        position:absolute;
        bottom:28px;
        left:50%;
        transform:translateX(-50%);
        display:flex;
        gap:10px;
        z-index:10;
    "
></div>


    <!-- Content -->
    <div
        style="
            max-width: 900px;
            color: white;

            opacity: 0;
            transform: translateY(30px);
            animation: heroFadeIn 1.2s ease-out forwards;
        "
    >
<h1
            style="
                font-size: 3.8rem;
                font-weight: 700;
                letter-spacing: 1px;
                margin-bottom: 15px;
                font-family: 'Segoe UI', system-ui, sans-serif;
            "
        >
            Find Your Dream Home
        </h1>

        <p
            style="
                font-size: 1.2rem;
                opacity: 0.9;
                margin-bottom: 35px;
                font-family: 'Segoe UI', system-ui, sans-serif;
            "
        >
            Buy, Rent, or Sell properties easily
        </p>



<form id="propertySearchForm" method="GET">

    <!-- HIDDEN PROPERTY TYPE -->
    <input type="hidden" name="type" id="propertyType" value="buy">

    <!-- SEARCH BOX -->
    <div style="
        margin-top:45px;
        background:rgba(0,0,0,0.65);
        padding:26px;
        border-radius:16px;
        box-shadow:0 20px 40px rgba(0,0,0,0.4);
    ">

        <!-- TABS -->
        <div style="display:flex; gap:12px; margin-bottom:18px; justify-content:center;">

            <button type="button" class="tab-btn active"
                onclick="setType('buy')">BUY</button>

            <button type="button" class="tab-btn"
                onclick="setType('rent')">RENT</button>

            <button type="button" class="tab-btn"
                onclick="setType('project')">PROJECTS</button>

        </div>

        <!-- INPUT ROW -->
        <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">

            <!-- LOCATION DROPDOWN -->
            <select name="city" required
                style="padding:14px;border-radius:8px;border:none;min-width:180px;">
                <option value="">Select Location</option>

                <?php
                $cities = mysqli_query($conn, "SELECT DISTINCT location FROM properties");
                while ($c = mysqli_fetch_assoc($cities)) {
                ?>
                    <option value="<?= htmlspecialchars($c['location']) ?>">
                        <?= htmlspecialchars($c['location']) ?>
                    </option>
                <?php } ?>
            </select>

            <!-- SEARCH INPUT -->
            <input type="text" name="search"
                placeholder="Search location"
                style="flex:1;min-width:220px;padding:14px;border-radius:8px;border:none;outline:none;">

            <!-- FIND -->
            <button type="submit"
                style="background:#2f8f2f;color:white;padding:14px 34px;border-radius:8px;border:none;font-weight:700;">
                FIND
            </button>

        </div>
    </div>

</form>

<style>
.tab-btn {
    padding:10px 28px;
    border-radius:8px;
    border:1px solid white;
    background:transparent;
    color:white;
    font-weight:600;
    cursor:pointer;
}
.tab-btn.active {
    background:white;
    color:#111;
    font-weight:700;
}
</style>



<!-- </div>

        

        <button id="viewPropertiesBtn"
            style="
                background-color: #ff9f43;
                color: white;
                border: none;
                padding: 14px 38px;
                font-size: 1rem;
                font-weight: 600;
                border-radius: 30px;
                cursor: pointer;
                transition: all 0.3s ease;
            "
            onmouseover="this.style.backgroundColor='#ff8c1a'; this.style.transform='translateY(-2px)'"
            onmouseout="this.style.backgroundColor='#ff9f43'; this.style.transform='translateY(0)'"
            onclick="document.getElementById('properties').scrollIntoView({ behavior: 'smooth' })"
        >
            View Properties
        </button>
    </div> -->

    <!-- INLINE KEYFRAMES -->
   <style>
    @keyframes heroFadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Cinematic zoom animation */
    @keyframes cinematicZoom {
        from { transform: scale(1); }
        to   { transform: scale(1.08); }
    }
</style>


</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-------------------------------------------------------- PROPERTY SECTION -------------------------------------------------------->
<section id="properties"
    style="
        padding:80px 60px;
        background:
            linear-gradient(rgba(10,15,25,0.92), rgba(10,15,25,0.92)),
            url('images/properties-bg.JPG') ;
        background-size:cover;
        background-position:center;
        color:white;
    "
>

    <h2 style="
        text-align:center;
        font-size:2.6rem;
        font-weight:600;
        margin-bottom:25px;
        letter-spacing:1px;
    ">
        Featured Properties
    </h2>

    <!-- SEARCH BAR -->
    <input type="text" id="searchInput"
        placeholder="Search by location or name..."
        style="
            display:block;
            margin:0 auto 15px auto;
            padding:12px 18px;
            width:320px;
            border-radius:30px;
            border:1px solid rgba(255,255,255,0.35);
            background:rgba(255,255,255,0.15);
            color:white;
            outline:none;
        "
    >

    <p id="noResult"
       style="display:none; color:#ff6b6b; margin-top:15px; text-align:center;">
        No properties found
    </p>

    <div class="property-container"
        style="
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:30px;
            margin-top:50px;
            justify-items:center;
            max-width:1200px;
            margin-left:auto;
            margin-right:auto;
        "
    >

        <?php
        $type     = $_GET['type'] ?? '';
        $city     = $_GET['city'] ?? '';
        $location = $_GET['location'] ?? '';

        $sql = "SELECT * FROM properties WHERE 1=1";

        if (!empty($type)) {
            $sql .= " AND property_type = '" . mysqli_real_escape_string($conn, $type) . "'";
        }

        if (!empty($city)) {
            $sql .= " AND location LIKE '%" . mysqli_real_escape_string($conn, $city) . "%'";
        }

        if (!empty($location)) {
            $sql .= " AND title LIKE '%" . mysqli_real_escape_string($conn, $location) . "%'";
        }

        $result = mysqli_query($conn, $sql);

        // Show first 6 properties, hide the rest with a class
        if (mysqli_num_rows($result) > 0) {
            $count = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $count++;
                $extraClass = ($count > 6) ? ' extra-property' : '';
        ?>
            <div class="property-card<?php echo $extraClass; ?>"
                data-name="<?php echo strtolower($row['title']); ?>"
                data-location="<?php echo strtolower($row['location']); ?>"
                style="
                    background:rgba(255,255,255,0.08);
                    backdrop-filter:blur(12px);
                    border-radius:14px;
                    padding:22px;
                    width:100%;
                    max-width:360px;
                    box-sizing:border-box;
                    border:1px solid rgba(255,255,255,0.15);
                    transition:all 0.4s ease;
                "
                onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px rgba(0,0,0,0.45)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'"
            >

                        <?php
// Gather images: main image + gallery
$imgs = [];
if (!empty($row['image'])) $imgs[] = $row['image'];
$gq = mysqli_query($conn, "SELECT filename FROM property_images WHERE property_id=" . (int)$row['property_id'] . " ORDER BY created_at ASC");
while ($gr = mysqli_fetch_assoc($gq)) $imgs[] = $gr['filename'];
if (count($imgs) > 0) {
?>
    <div style="position:relative;">

        <div id="carousel-<?= $row['property_id'] ?>" class="carousel slide mb-3" data-bs-ride="carousel">
            <div class="carousel-inner" style="border-radius:10px; overflow:hidden;">
                <?php foreach ($imgs as $i => $img) { ?>
                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                        <img src="images/<?= htmlspecialchars($img) ?>" class="d-block w-100" style="height:180px; object-fit:cover;">
                    </div>
                <?php } ?>
            </div>
            <?php if (count($imgs) > 1) { ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#carousel-<?= $row['property_id'] ?>" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel-<?= $row['property_id'] ?>" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            <?php } ?>
        </div>

        <?php
            if ($row['property_type'] == 'buy') {
                $label = 'FOR SALE';
                $color = '#16a34a';
            } elseif ($row['property_type'] == 'rent') {
                $label = 'FOR RENT';
                $color = '#2563eb';
            } else {
                $label = 'PROJECT';
                $color = '#7c3aed';
            }
        ?>

        <span style="
            position:absolute;
            top:12px;
            left:12px;
            background:<?= $color ?>;
            color:white;
            padding:6px 14px;
            font-size:0.75rem;
            font-weight:700;
            border-radius:20px;
            letter-spacing:1px;
            box-shadow:0 4px 10px rgba(0,0,0,0.3);
        ">
            <?= $label ?>
        </span>

    </div>
<?php } ?>

                <h3 style="
                    font-size:1.25rem;
                    font-weight:600;
                    margin-bottom:6px;
                ">
                    <?php echo $row['title']; ?>
                </h3>

                <p style="opacity:0.85; font-size:0.95rem;">
                    📍 <?php echo $row['location']; ?>
                </p>

                <p style="
                    font-weight:600;
                    margin:8px 0;
                    color:#ff9f43;
                ">
                    $<?php echo number_format($row['price']); ?>
                </p>

                <p style="font-size:0.9rem; opacity:0.9;">
                    <?php echo $row['description']; ?>
                </p>

                <button
    type="button"
    data-bs-toggle="modal"
    data-bs-target="#propertyModal"
    data-id="<?= $row['property_id'] ?>"
    data-title="<?= htmlspecialchars($row['title'], ENT_QUOTES) ?>"
    data-location="<?= htmlspecialchars($row['location'], ENT_QUOTES) ?>"
    data-price="<?= number_format($row['price']) ?>"
    data-description="<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>"
    data-type="<?= $row['property_type'] ?>"
    data-image="<?= !empty($imgs[0]) ? htmlspecialchars($imgs[0], ENT_QUOTES) : '' ?>"
    style="
        margin-top:15px;
        width:100%;
        padding:12px;
        border-radius:30px;
        border:none;
        background:linear-gradient(135deg,#ff9f43,#ff7a18);
        color:white;
        font-weight:600;
        cursor:pointer;
        transition:all 0.3s ease;
    "
    onmouseover="this.style.transform='scale(1.03)'; this.style.boxShadow='0 10px 25px rgba(255,159,67,0.45)'"
    onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
>
    View Details
</button>

            </div>
        <?php
            }
        } else {
            echo "<p style='text-align:center;'>No properties available</p>";
        }
        ?>

    </div>

    <!-- Show More / Show Less button -->
    <?php if (isset($count) && $count > 6) { ?>
        <div style="text-align:center; margin-top:18px;">
            <button id="toggleMoreBtn" style="padding:10px 22px; border-radius:8px; border:none; background:#2f8f2f; color:white; font-weight:700; cursor:pointer;">Show More</button>
        </div>
    <?php } ?>

    <style>
        /* hide extra items initially */
        .extra-property { display: none; }

        /* Responsive adjustments for the featured grid */
        @media (max-width: 900px) {
            .property-container { grid-template-columns: repeat(2,1fr) !important; }
        }

        @media (max-width: 600px) {
            .property-container { grid-template-columns: 1fr !important; }
        }
    </style>

</section>

<!-- PROPERTY DETAILS MODAL -->
<div class="modal fade" id="propertyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content" style="
        border-radius:18px;
        overflow:hidden;
        background: linear-gradient(180deg,#0b1220,#111827);
        color:white;
        border:1px solid rgba(255,255,255,0.12);
    ">

      <!-- Header -->
      <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.12);">
        <h5 class="modal-title" id="modalTitle" style="font-weight:700; letter-spacing:0.6px;">
          Property Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body p-0">
        <div style="display:grid; grid-template-columns: 1.2fr 1fr; gap:0;">

          <!-- Left: Image -->
          <div style="position:relative; min-height:420px; background:#000;">
            <img id="modalImage" src=""
                 style="width:100%; height:100%; object-fit:cover; display:block; opacity:0.92;">

            <!-- Badge -->
            <div id="modalBadge" style="
                position:absolute;
                top:18px;
                left:18px;
                background:#16a34a;
                color:white;
                padding:7px 16px;
                font-size:0.8rem;
                font-weight:800;
                border-radius:999px;
                letter-spacing:1px;
                box-shadow:0 10px 25px rgba(0,0,0,0.5);
            ">
              FOR SALE
            </div>
          </div>

          <!-- Right: Content -->
          <div style="padding:28px;">

            <div style="opacity:0.85; font-size:0.95rem; margin-bottom:8px;">
              <span style="opacity:0.75;">Property ID:</span>
              <span id="modalId" style="font-weight:700;"></span>
            </div>

            <h2 id="modalPropTitle" style="font-size:1.8rem; font-weight:800; margin-bottom:10px;"></h2>

            <p style="opacity:0.85; font-size:1rem; margin-bottom:14px;">
              📍 <span id="modalLocation"></span>
            </p>

            <div style="
                font-size:1.7rem;
                font-weight:900;
                color:#ff9f43;
                margin-bottom:18px;
            ">
              $<span id="modalPrice"></span>
            </div>

            <div style="
                background:rgba(255,255,255,0.06);
                border:1px solid rgba(255,255,255,0.10);
                border-radius:14px;
                padding:16px;
                margin-bottom:18px;
            ">
              <h6 style="font-weight:800; letter-spacing:0.6px; margin-bottom:10px;">Description</h6>
              <p id="modalDescription" style="opacity:0.9; margin:0; line-height:1.6;"></p>
            </div>

            <!-- Quick Details -->
            <div style="
                display:grid;
                grid-template-columns:1fr 1fr;
                gap:12px;
                margin-bottom:18px;
            ">
              <div style="background:rgba(255,255,255,0.06); border-radius:12px; padding:12px; border:1px solid rgba(255,255,255,0.10);">
                <div style="opacity:0.7; font-size:0.85rem;">Category</div>
                <div id="modalCategory" style="font-weight:800;"></div>
              </div>

              <div style="background:rgba(255,255,255,0.06); border-radius:12px; padding:12px; border:1px solid rgba(255,255,255,0.10);">
                <div style="opacity:0.7; font-size:0.85rem;">Availability</div>
                <div style="font-weight:800;">Available</div>
              </div>
            </div>

            <!-- Actions -->
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
              <button type="button"
        id="contactAgentBtn"
        class="btn btn-warning"
        style="font-weight:800; border-radius:12px; padding:12px 18px;">
    📞 Contact Agent
</button>


              <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal"
                      style="border-radius:12px; padding:12px 18px; font-weight:800;">
                Close
              </button>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>





<!---------------------------------------------------- CONSTRUCTION SHOWCASE VIDEO SECTION ------------------------------------------------------>
<section style="padding:80px 20px; background: linear-gradient(rgba(10,15,25,0.85), rgba(10,15,25,0.85)), url('images/properties-bg.JPG'); background-size:cover; background-position:center; color: white;">
    <div style="max-width:1200px; margin:auto; text-align:center;">

        <h2 style="
            font-size:2.4rem;
            font-weight:700;
            margin-bottom:15px;
        ">
            Building Excellence, Every Day
        </h2>

        <p style="
            max-width:750px;
            margin:0 auto 40px;
            color:#555;
            font-size:1rem;
        ">
            Experience the craftsmanship, dedication, and quality that go into
            creating homes built to last.
        </p>

        <!-- VIDEO -->
        <div style="
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 30px 60px rgba(0,0,0,0.25);
        ">
            <video
                src="videos/construction.mp4"
                autoplay
                muted
                loop
                playsinline
                controls
                style="
                    width:100%;
                    height:480px;
                    object-fit:cover;
                    display:block;
                "
            ></video>
        </div>

    </div>
</section>











<!---------------------------------- MAP + CONTACT SECTION --------------------------------------->
<section id="contact" style="padding: 70px 20px; background: linear-gradient(rgba(10,15,25,0.9), rgba(10,15,25,0.9)), url('images/properties-bg.JPG'); background-size:cover; background-position:center; color: white;">

    <h2
        style="
            text-align: center;
            font-size: 2.3rem;
            font-weight: 700;
            margin-bottom: 40px;
            font-family: 'Segoe UI', system-ui, sans-serif;
        "
    >
        Get in Touch
    </h2>

    <div
        style="
            max-width: 1200px;
            margin: auto;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        "
    >

        <!-- MAP -->
        <div
            style="
                flex: 1;
                min-width: 300px;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            "
        >
            <iframe
                src="https://www.google.com/maps?q=Islamabad,Pakistan&output=embed"
                width="100%"
                height="420"
                style="border:0;"
                loading="lazy"
            ></iframe>
        </div>

        <?php if (isset($_GET['success'])) { ?>
    <div style="
        max-width: 600px;
        margin: 20px auto;
        background: #e6fffa;
        color: #065f46;
        padding: 15px 20px;
        border-radius: 10px;
        text-align: center;
        font-weight: 600;
    ">
        ✅ Thank you! Your message has been sent successfully.  
        Our team will contact you shortly.
    </div>
<?php } ?>

<?php if (isset($_GET['error'])) { ?>
    <div style="
        max-width: 600px;
        margin: 20px auto;
        background: #fee2e2;
        color: #991b1b;
        padding: 15px 20px;
        border-radius: 10px;
        text-align: center;
        font-weight: 600;
    ">
        ❌ Something went wrong. Please try again later.
    </div>
<?php } ?>


        <!-- CONTACT FORM -->
        <div
            style="
                flex: 1;
                min-width: 300px;
                background: rgba(255,255,255,0.92);
                backdrop-filter: blur(6px);
                padding: 32px;
                border-radius: 14px;
                box-shadow: 0 20px 40px rgba(2,6,23,0.18);
                border: 1px solid rgba(0,0,0,0.05);
            "
        >
            <h3
                style="
                    font-size: 1.6rem;
                    margin-bottom: 10px;
                    font-weight: 700;
                "
            >
                Contact Us
            </h3>

            <p
                style="
                    font-size: 0.95rem;
                    color: #555;
                    margin-bottom: 25px;
                "
            >
                Interested in a property? Send us a message.
            </p>

            <form method="POST" action="contact_process.php">


                <input
                    type="text"
                    name="name"
                    placeholder="Your Name"
                    required
                    style="
                        width: 100%;
                        padding: 12px 14px;
                        margin-bottom: 15px;
                        border-radius: 8px;
                        border: 1px solid #ccc;
                        font-size: 0.95rem;
                    "
                >

                <input
                    type="email"
                    name="email"
                    placeholder="Your Email"
                    required
                    style="
                        width: 100%;
                        padding: 12px 14px;
                        margin-bottom: 15px;
                        border-radius: 8px;
                        border: 1px solid #ccc;
                        font-size: 0.95rem;
                    "
                >

                <textarea
                    name="message"
                    placeholder="Your Message"
                    required
                    rows="4"
                    style="
                        width: 100%;
                        padding: 12px 14px;
                        margin-bottom: 20px;
                        border-radius: 8px;
                        border: 1px solid #ccc;
                        font-size: 0.95rem;
                        resize: none;
                    "
                ></textarea>

                <button
                    type="submit"
                    style="
                        width: 100%;
                        padding: 14px;
                        background: linear-gradient(135deg, #ff9f43, #ff7a18);
                        color: white;
                        border: none;
                        border-radius: 30px;
                        font-size: 1rem;
                        font-weight: 600;
                        cursor: pointer;
                        transition: all 0.3s ease;
                    "
                    onmouseover="this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.transform='translateY(0)'"
                >
                    Send Message
                </button>

            </form>
        </div>

    </div>
</section>





<!-- FOOTER -->
<footer>
    <p>© 2026 Real Estate Website | All Rights Reserved</p>
</footer>

<!-- JS -->
<script src="script.js"></script>

<script>
function setType(type, btn) {
    // if user clicked Projects, navigate to projects page
    if (type === 'project') {
        window.location.href = 'projects.php';
        return;
    }

    // store selected type
    document.getElementById('propertyType').value = type;

    // update form action to separate pages if present
    const form = document.getElementById('searchForm');
    if (form) {
        if (type === 'buy') form.action = 'buy.php';
        else if (type === 'rent') form.action = 'rent.php';
        else form.action = 'properties.php';
    }

    // reset all tab buttons
    const tabs = document.querySelectorAll('#buyBtn, #rentBtn, #projectBtn');
    tabs.forEach(b => {
        b.style.background = 'transparent';
        b.style.color = 'white';
        b.style.border = '1px solid white';
    });

    // highlight active (buy/rent)
    btn.style.background = 'white';
    btn.style.color = '#111';
    btn.style.border = 'none';
}

function applySearch() {
    const type = document.getElementById('propertyType').value;
    const city = document.getElementById('city').value;
    const location = document.getElementById('location').value;

    const params = new URLSearchParams({
        type: type,
        city: city,
        location: location
    });

    // If user selected projects, go to projects page
    if (type === 'project') {
        window.location.href = 'projects.php';
        return;
    }

    // Redirect to properties listing page with query params
    window.location.href = 'properties.php?' + params.toString();
}

// initialize active tab based on hidden input
document.addEventListener('DOMContentLoaded', function () {
    const current = document.getElementById('propertyType').value;
    const btn = document.getElementById(current + 'Btn');
    if (btn) setType(current, btn);
});

// Toggle show more/less for featured properties
function toggleShowMore() {
    const extras = document.querySelectorAll('.extra-property');
    const btn = document.getElementById('toggleMoreBtn');
    if (!btn) return;

    const isHidden = extras.length > 0 && getComputedStyle(extras[0]).display === 'none';
    extras.forEach(e => e.style.display = isHidden ? 'block' : 'none');
    btn.textContent = isHidden ? 'Show Less' : 'Show More';
}

// Attach handler
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('toggleMoreBtn');
    if (btn) btn.addEventListener('click', toggleShowMore);
});
</script>

<script>
function setType(type) {
    document.getElementById('propertyType').value = type;

    // update active tab UI
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');

    // change form action based on type
    const form = document.getElementById('propertySearchForm');
    if (type === 'buy') {
        form.action = 'buy_properties.php';
    } else if (type === 'rent') {
        form.action = 'rent_properties.php';
    } else {
        form.action = 'project_properties.php';
    }
}
</script>


<script>
    const heroImages = [
        "images/hero1.jpg",
        "images/hero2.jpg",
        "images/hero3.jpg",
        "images/hero4.jpg"
    ];

    let currentIndex = 0;
    const heroBg = document.getElementById("heroBg");
    const heroSection = document.querySelector(".hero");
    const dotsContainer = document.getElementById("heroDots");

    // ✅ delay between images (6 seconds)
    const intervalTime = 6000;

    // ---------- Create dots ----------
    heroImages.forEach((_, i) => {
        const dot = document.createElement("span");
        dot.style.width = "10px";
        dot.style.height = "10px";
        dot.style.borderRadius = "50%";
        dot.style.background = (i === 0) ? "#ff9f43" : "rgba(255,255,255,0.5)";
        dot.style.cursor = "pointer";
        dot.style.transition = "0.3s";
        dot.onclick = () => goToSlide(i);
        dotsContainer.appendChild(dot);
    });

    function updateDots() {
        [...dotsContainer.children].forEach((dot, i) => {
            dot.style.background = (i === currentIndex)
                ? "#ff9f43"
                : "rgba(255,255,255,0.5)";
            dot.style.transform = (i === currentIndex) ? "scale(1.2)" : "scale(1)";
        });
    }

    function showSlide(index) {
        heroBg.style.opacity = "0";

        setTimeout(() => {
            heroBg.src = heroImages[index];

            // restart cinematic zoom
            heroBg.style.animation = "none";
            void heroBg.offsetWidth;
            heroBg.style.animation = "cinematicZoom 6s ease-in-out forwards";

            heroBg.style.opacity = "1";
            updateDots();
        }, 900);
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % heroImages.length;
        showSlide(currentIndex);
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + heroImages.length) % heroImages.length;
        showSlide(currentIndex);
    }

    function goToSlide(i) {
        currentIndex = i;
        showSlide(currentIndex);
    }

    // ---------- Auto slider ----------
    let sliderInterval = setInterval(nextSlide, intervalTime);

    // Pause on hover
    heroSection.addEventListener("mouseenter", () => clearInterval(sliderInterval));
    heroSection.addEventListener("mouseleave", () => {
        sliderInterval = setInterval(nextSlide, intervalTime);
    });

    // Arrow buttons
    document.getElementById("nextHero").addEventListener("click", nextSlide);
    document.getElementById("prevHero").addEventListener("click", prevSlide);

    // Start zoom on first load
    heroBg.style.animation = "cinematicZoom 6s ease-in-out forwards";
</script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("propertyModal");

    modal.addEventListener("show.bs.modal", function (event) {
        const btn = event.relatedTarget;

        const id = btn.getAttribute("data-id");
        const title = btn.getAttribute("data-title");
        const location = btn.getAttribute("data-location");
        const price = btn.getAttribute("data-price");
        const description = btn.getAttribute("data-description");
        const type = btn.getAttribute("data-type");
        const image = btn.getAttribute("data-image");

        // fill modal
        document.getElementById("modalId").innerText = id;
        document.getElementById("modalPropTitle").innerText = title;
        document.getElementById("modalLocation").innerText = location;
        document.getElementById("modalPrice").innerText = price;
        document.getElementById("modalDescription").innerText = description;

        // image fallback
        document.getElementById("modalImage").src = image ? ("images/" + image) : "images/no-image.png";

        // badge + category
        let badgeText = "FOR SALE";
        let badgeColor = "#16a34a";
        let category = "Buy";

        if (type === "rent") {
            badgeText = "FOR RENT";
            badgeColor = "#2563eb";
            category = "Rent";
        } else if (type === "project") {
            badgeText = "PROJECT";
            badgeColor = "#7c3aed";
            category = "Project";
        }

        const badge = document.getElementById("modalBadge");
        badge.innerText = badgeText;
        badge.style.background = badgeColor;

        document.getElementById("modalCategory").innerText = category;
        
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const contactBtn = document.getElementById("contactAgentBtn");
    const modalEl = document.getElementById("propertyModal");

    contactBtn.addEventListener("click", function () {

        // bootstrap modal instance
        const modalInstance = bootstrap.Modal.getInstance(modalEl);

        // close modal
        modalInstance.hide();

        // after modal closes, scroll to contact
        modalEl.addEventListener("hidden.bs.modal", function handler() {

            // scroll
            const contactSection = document.getElementById("contact");
            if (contactSection) {
                contactSection.scrollIntoView({ behavior: "smooth" });
            }

            // remove listener so it doesn't trigger multiple times
            modalEl.removeEventListener("hidden.bs.modal", handler);

        });

    });

});
</script>




</body>
</html>

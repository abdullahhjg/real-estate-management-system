<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>


<?php
include "../db.php";

if (!isset($_GET['id'])) {
    die("Property ID not provided");
}

$id = $_GET['id'];

// Fetch existing property
$result = mysqli_query($conn, "SELECT * FROM properties WHERE property_id = $id");
$property = mysqli_fetch_assoc($result);

if (!$property) {
    die("Property not found");
}

// Update property
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $location = $_POST['location'];
    $price = (int)$_POST['price'];
    $description = $_POST['description'];
    $property_type = $_POST['property_type'];

    // Handle image update
if (!empty($_FILES['image']['name'])) {

    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp_name, "../images/" . $image_name);

    $sql = "UPDATE properties SET
            title='$title',
            location='$location',
            price=$price,
            description='$description',
            property_type='$property_type',
            image='$image_name'
            WHERE property_id=$id";

} else {

    // No new image uploaded, keep old image
    $sql = "UPDATE properties SET
            title='$title',
            location='$location',
            price=$price,
            description='$description',
            property_type='$property_type'
            WHERE property_id=$id";
}

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating property";
    }
}
?>

<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Property</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex" style="min-height:100vh;">

    <!-- SIDEBAR -->
    <div style="
        width:240px;
        background:#111827;
        color:white;
        padding:20px;
    ">
        <h4 class="mb-4">Admin Panel</h4>

        <a href="dashboard.php" class="d-block text-white mb-3">🏠 Dashboard</a>
        <a href="../buy_listings.php" class="d-block text-white mb-3">🟢 Buy Listings</a>
        <a href="../rent_listings.php" class="d-block text-white mb-3">🔵 Rent Listings</a>
        <a href="../project_listings.php" class="d-block text-white mb-3">🟣 Projects</a>
        <a href="messages.php" class="d-block text-white mb-3">📩 Messages</a>

        <hr style="border-color:#374151; margin:30px 0;">

        <div style="padding-top: 20px;">
            <a href="logout.php" class="btn btn-outline-danger w-100" style="border-width:2px; font-weight:600; padding:10px; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#dc3545';">🚪 Logout</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-grow-1 p-4">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            Edit Property
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
    <label class="form-label">Current Image</label><br>

    <?php if (!empty($property['image'])) { ?>
        <img src="../images/<?php echo $property['image']; ?>" 
             style="width:150px; height:100px; object-fit:cover; border-radius:8px;">
    <?php } else { ?>
        <p>No image uploaded</p>
    <?php } ?>
</div>

<div class="mb-3">
    <label class="form-label">Change Image (optional)</label>
    <input type="file" name="image" class="form-control">
</div>


                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="<?= $property['title'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="<?= $property['location'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" value="<?= $property['price'] ?>" required>
                </div>

                <!-- PROPERTY TYPE -->
                <div class="mb-3">
                    <label class="form-label">Property Type</label>
                    <select name="property_type" class="form-select" required>
                        <option value="buy" <?= $property['property_type'] == 'buy' ? 'selected' : '' ?>>Buy</option>
                        <option value="rent" <?= $property['property_type'] == 'rent' ? 'selected' : '' ?>>Rent</option>
                        <option value="project" <?= $property['property_type'] == 'project' ? 'selected' : '' ?>>Project</option>
                    </select>
                </div>
                <!-- PROPERTY TYPE -->

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" required><?= $property['description'] ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-warning">Update</button>
                <a href="dashboard.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
    </div>
</div>

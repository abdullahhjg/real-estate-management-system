<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>



<?php
include "../db.php";

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $location = $_POST['location'];
    $price = (int)$_POST['price'];   // important
    $description = $_POST['description'];
    $property_type = $_POST['property_type']; // 🔥 STEP 4.3 CORE LINE

    // Image handling
    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    $image_path = "../images/" . $image_name;
    move_uploaded_file($tmp_name, $image_path);

    $sql = "INSERT INTO properties (title, location, price, description, property_type, image)
            VALUES ('$title', '$location', $price, '$description', '$property_type', '$image_name')";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
    <title>Add Property</title>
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
        <div class="card-header bg-success text-white">
            Add New Property
        </div>
        <div class="card-body">
           <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                      <label class="form-label">Property Image</label>
                      <input type="file" name="image" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Property Type</label>
                    <select name="property_type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="buy">Buy</option>
                        <option value="rent">Rent</option>
                        <option value="project">Project</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>

                <button type="submit" name="submit" class="btn btn-success">Add Property</button>
                <a href="dashboard.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
    </div>
</div>


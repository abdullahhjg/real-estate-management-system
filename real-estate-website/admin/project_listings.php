<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$active = "project";
include "../db.php";

$result = mysqli_query($conn, "SELECT * FROM properties WHERE property_type='project'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Project Listings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div style="display:flex; min-height:100vh;">

    <!-- Sidebar -->
    <?php include "sidebar.php"; ?>

    <!-- Content -->
    <div class="flex-grow-1 p-4">

        <h3 class="mb-4">🟣 Project Listings</h3>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Location</th>
                <th>Price</th>
            </tr>
            </thead>

            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['property_id'] ?></td>

                    <td>
                        <?php if (!empty($row['image'])) { ?>
                            <img src="../images/<?= $row['image'] ?>"
                                 style="width:60px; height:60px; object-fit:cover; border-radius:6px;">
                        <?php } else { ?>
                            No Image
                        <?php } ?>
                    </td>

                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td>$<?= number_format($row['price']) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>

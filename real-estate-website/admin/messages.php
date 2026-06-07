<?php
include "../db.php";
session_start();
$active = 'messages';

/* OPTIONAL: protect page later with admin login */
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div style="display:flex;">
    <?php include "sidebar.php"; ?>

    <div style="flex:1; padding:30px;">

<div class="container">

    <!-- HEADER + BACK BUTTON -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📩 Contact Messages</h2>

        <a href="dashboard.php" class="btn btn-outline-dark">
            ← Back to Dashboard
        </a>
    </div>

    <!-- MESSAGES TABLE -->
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
<?php
$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");

while ($row = mysqli_fetch_assoc($result)) {
    $rowClass = ($row['status'] == 'unread') ? 'table-warning' : '';
?>
<tr class="<?= $rowClass ?>">
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['message']) ?></td>
    <td><?= $row['created_at'] ?></td>

    <td>
        <!-- REPLY -->
        <a href="mailto:<?= $row['email'] ?>" 
           class="btn btn-sm btn-primary">
           Reply
        </a>

        <!-- MARK AS READ -->
        <?php if ($row['status'] == 'unread') { ?>
            <a href="mark_read.php?id=<?= $row['id'] ?>" 
               class="btn btn-sm btn-success">
               Mark Read
            </a>
        <?php } ?>

        <!-- DELETE -->
        <a href="delete_message.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Delete this message?')"
           class="btn btn-sm btn-danger">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</tbody>

    </table>

    </div>
</div>
</body>
</html>
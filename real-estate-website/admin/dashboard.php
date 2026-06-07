<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$active = 'dashboard';
?>

<?php
include "../db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        .kpi-card {border-radius:10px}
        .chart-card {min-height:260px}
        .chart-card canvas {height:240px !important; max-height:320px; width:100% !important;}
        .property-img {width:60px; height:60px; object-fit:cover; border-radius:6px}
    </style>
</head>
<body class="bg-light">

<div style="display:flex;">
    <?php include "sidebar.php"; ?>

    <div style="flex:1; padding:30px;">

<div class="container-fluid">

    <?php
    /* ===== UNREAD MESSAGE COUNT (ADDED) ===== */
    $msgCount = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM contact_messages WHERE status='unread'")
    );
    ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Dashboard</h3>
        <div>
            <a href="add_property.php" class="btn btn-success me-2">+ Add Property</a>
            <a href="messages.php" class="btn btn-dark">
                📩 Messages
                <?php if ($msgCount['total'] > 0) { ?>
                    <span class="badge bg-danger"><?= $msgCount['total'] ?></span>
                <?php } ?>
            </a>
        </div>
    </div>

    <!-- KPI CARDS -->
    <?php
    $totalProperties = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM properties"));
    $totalMessages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM contact_messages"));
    $unreadMessages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM contact_messages WHERE status='unread'"));
    ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-3 bg-white kpi-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Total Properties</div>
                        <div class="h4 mb-0"><?= number_format($totalProperties['total']) ?></div>
                    </div>
                    <div class="fs-2 text-success">🏠</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="p-3 bg-white kpi-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Total Messages</div>
                        <div class="h4 mb-0"><?= number_format($totalMessages['total']) ?></div>
                    </div>
                    <div class="fs-2 text-primary">✉️</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="p-3 bg-white kpi-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Unread Messages</div>
                        <div class="h4 mb-0 text-danger"><?= number_format($unreadMessages['total']) ?></div>
                    </div>
                    <div class="fs-2 text-warning">🔔</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="p-3 bg-white kpi-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Recent Properties</div>
                        <div class="h4 mb-0"><?= number_format( min(10, $totalProperties['total']) ) ?></div>
                    </div>
                    <div class="fs-2 text-info">🗂️</div>
                </div>
            </div>
        </div>
    </div>

    <!-- CHARTS ROW -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="p-3 bg-white chart-card shadow-sm">
                <h5>Properties by Location</h5>
                <canvas id="locationChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-3 bg-white chart-card shadow-sm">
                <h5>Messages (last 6 months)</h5>
                <canvas id="messagesChart"></canvas>
            </div>
        </div>
    </div>

    <?php
    // Data for Properties by Location
    $locRes = mysqli_query($conn, "SELECT location, COUNT(*) AS cnt FROM properties GROUP BY location ORDER BY cnt DESC LIMIT 10");
    $locations = [];
    $locCounts = [];
    while ($r = mysqli_fetch_assoc($locRes)) {
        $locations[] = $r['location'];
        $locCounts[] = (int)$r['cnt'];
    }

    // Data for messages last 6 months
    $msgRes = mysqli_query($conn, "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, COUNT(*) AS cnt FROM contact_messages WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY ym ORDER BY ym ASC");
    $msgLabels = [];
    $msgCounts = [];
    while ($r = mysqli_fetch_assoc($msgRes)) {
        $msgLabels[] = $r['ym'];
        $msgCounts[] = (int)$r['cnt'];
    }
    ?>

    <script>
        const locLabels = <?= json_encode($locations) ?>;
        const locData = <?= json_encode($locCounts) ?>;

        const msgLabels = <?= json_encode($msgLabels) ?>;
        const msgData = <?= json_encode($msgCounts) ?>;

        document.addEventListener('DOMContentLoaded', function(){
            const ctx1 = document.getElementById('locationChart').getContext('2d');
            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: locLabels,
                    datasets: [{
                        label: 'Properties',
                        data: locData,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)'
                    }]
                },
                options: {responsive:true, maintainAspectRatio:true}
            });

            const ctx2 = document.getElementById('messagesChart').getContext('2d');
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: msgLabels,
                    datasets: [{
                        label: 'Messages',
                        data: msgData,
                        borderColor: 'rgba(255,99,132,0.8)',
                        backgroundColor: 'rgba(255,99,132,0.2)',
                        fill: true,
                    }]
                },
                options: {responsive:true, maintainAspectRatio:true}
            });
        }); 
    </script>

    <!-- Search / Filter for properties -->
    <div class="mb-3">
        <div class="input-group">
            <span class="input-group-text">🔎</span>
            <input id="propertySearch" type="search" class="form-control" placeholder="Search properties by ID, title, location or price">
            <button id="clearSearch" class="btn btn-outline-secondary" type="button">Clear</button>
        </div>
    </div>

    <table class="table table-bordered table-striped" id="propertiesTable">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Location</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM properties");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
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

                <td><?= $row['title'] ?></td>
                <td><?= $row['location'] ?></td>
                <td>$<?= number_format($row['price']) ?></td>
                <td>
                    <a href="edit_property.php?id=<?= $row['property_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                          <a href="delete_property.php?id=<?= $row['property_id'] ?>" 
                              class="btn btn-danger btn-sm"
                              data-confirm="Delete this property?">
                              Delete
                          </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="text-center">
        <button id="toggleMoreBtn" class="btn btn-outline-primary mt-2" type="button" style="display:none">Read more</button>
    </div>

    <script>
        (function(){
            const input = document.getElementById('propertySearch');
            const clearBtn = document.getElementById('clearSearch');
            const table = document.getElementById('propertiesTable');
            const tbody = table.querySelector('tbody');
            const toggleBtn = document.getElementById('toggleMoreBtn');
            const limit = 7;
            let showAll = false;

            function normalize(s){ return (s||'').toString().toLowerCase(); }

            function applyLimitView(){
                const rows = Array.from(tbody.rows);
                if(showAll){
                    rows.forEach(r=> r.style.display='');
                    toggleBtn.textContent = 'Show less';
                } else {
                    rows.forEach((r, i)=> r.style.display = (i < limit) ? '' : 'none');
                    toggleBtn.textContent = 'Read more';
                }
                toggleBtn.style.display = (tbody.rows.length > limit) ? '' : 'none';
            }

            function filterRows(){
                const q = normalize(input.value.trim());
                const rows = Array.from(tbody.rows);
                if(!q){
                    applyLimitView();
                    return;
                }

                rows.forEach(row=>{
                    const cells = Array.from(row.cells).map(c=> normalize(c.innerText));
                    const match = cells.some(text => text.indexOf(q) !== -1);
                    row.style.display = match ? '' : 'none';
                });
                toggleBtn.style.display = (tbody.rows.length > limit) ? '' : 'none';
            }

            input.addEventListener('input', filterRows);
            clearBtn.addEventListener('click', ()=>{ input.value=''; filterRows(); input.focus(); });

            toggleBtn.addEventListener('click', ()=>{
                showAll = !showAll;
                if(input.value.trim() !== ''){ input.value=''; }
                applyLimitView();
            });

            applyLimitView();
        })();
    </script>

    <script>
        // Central confirmation handler for elements with `data-confirm`
        (function(){
            document.addEventListener('click', function(e){
                const el = e.target.closest && e.target.closest('[data-confirm]');
                if(!el) return;
                e.preventDefault();
                const message = el.getAttribute('data-confirm') || 'Are you sure?';
                if(!confirm(message)) return;

                // proceed according to element type
                if(el.tagName.toLowerCase() === 'a'){
                    const href = el.getAttribute('href');
                    if(href) window.location.href = href;
                } else if(el.tagName.toLowerCase() === 'button'){
                    // if button is inside a form, submit it
                    const form = el.closest('form');
                    if(form) form.submit();
                }
            });
        })();
    </script>

    </div>
</div>

</body>
</html>

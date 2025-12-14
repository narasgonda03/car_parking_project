<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include 'db.php';

$results = [];
$limit = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$from = $to = '';
$total_pages = $total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['from_date'])) {
    $from = $_POST['from_date'] ?? $_GET['from_date'];
    $to = $_POST['to_date'] ?? $_GET['to_date'];

    if (!strtotime($from) || !strtotime($to)) {
        echo "<p style='text-align:center;color:red;'>Invalid date format.</p>";
        exit();
    }

    // Total records
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM out_parked_cars WHERE DATE(exit_time) BETWEEN ? AND ?");
    $stmt->bind_param("ss", $from, $to);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    $total_pages = ceil($total / $limit);

    // Records
    $stmt = $conn->prepare("SELECT * FROM out_parked_cars 
                            WHERE DATE(exit_time) BETWEEN ? AND ? 
                            ORDER BY exit_time DESC 
                            LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $from, $to, $limit, $offset);
    $stmt->execute();
    $query = $stmt->get_result();
    while ($row = $query->fetch_assoc()) {
        $results[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Parking Report</title>
    <link rel="stylesheet" href="css/report_view.css">
</head>

<body>

    <h2 style="text-align:center;">Parking Reports</h2>

    <form method="post">
        <label>From:</label>
        <input type="date" name="from_date" value="<?= htmlspecialchars($from) ?>" required>
        <label>To:</label>
        <input type="date" name="to_date" value="<?= htmlspecialchars($to) ?>" required><br><br>
        <input type="submit" value="Generate Report">
    </form>

    <?php if (!empty($results)) { ?>
        <h3 style="text-align:center;">Generated Reports</h3>
        <p style="text-align:center;">Total Records: <?= $total ?></p>
        <input type="text" id="searchInput" placeholder="Search...">

        <table id="reportTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Car Reg No</th>
                    <th>Company</th>
                    <th>Parked At</th>
                    <th>Owner</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']); ?></td>
                        <td><?= htmlspecialchars($row['registration_number']); ?></td>
                        <td><?= htmlspecialchars($row['company']); ?></td>
                        <td><?= htmlspecialchars($row['exit_time']); ?></td>
                        <td><?= htmlspecialchars($row['owner_name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&from_date=<?= htmlspecialchars($from) ?>&to_date=<?= htmlspecialchars($to) ?>">Prev</a>
            <?php else: ?>
                <a class="disabled">Prev</a>
            <?php endif; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page + 1 ?>&from_date=<?= htmlspecialchars($from) ?>&to_date=<?= htmlspecialchars($to) ?>">Next</a>
            <?php else: ?>
                <a class="disabled">Next</a>
            <?php endif; ?>
        </div>
    <?php } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') { ?>
        <p style="text-align:center;">No records found for selected dates.</p>
    <?php } ?>

    <script>
        // Client-side Search Filter
        document.getElementById('searchInput')?.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#reportTable tbody tr');
            rows.forEach(row => {
                const show = Array.from(row.cells).some(cell =>
                    cell.textContent.toLowerCase().includes(filter)
                );
                row.style.display = show ? '' : 'none';
            });
        });
    </script>

</body>

</html>
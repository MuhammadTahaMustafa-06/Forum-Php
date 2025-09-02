<?php

// Connect to the database
$mysqli = new mysqli("localhost", "root", "", "forum_db");

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Get filter status
$status_filter = isset($_GET['status']) && $_GET['status'] !== 'All' ? $_GET['status'] : null;

// Build the SQL query based on filter
$query = "SELECT r.report_id, r.topic_id, r.user_id, r.report_reason, r.report_date, r.status, u.username 
          FROM reports r 
          JOIN users u ON r.user_id = u.id";

if ($status_filter) {
    $query .= " WHERE r.status = ?";
}

$query .= " ORDER BY r.report_date ASC";

$stmt = $mysqli->prepare($query);
if ($status_filter) {
    $stmt->bind_param("s", $status_filter);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Reports</title>
    <!-- Add Bootstrap CSS for Modern UI -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-container {
            margin-top: 40px;
        }
        .modal-header {
            font-weight: bold;
        }
        .modal-footer {
            justify-content: space-between;
        }
        .btn-primary {
            background-color: #0d6efd;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-danger {
            background-color: #dc3545;
        }
    </style>
    <script>
        // Reload page after form submission
        document.querySelector('form').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission behavior

            const formData = new FormData(this);

            // Send the form data using Fetch API
            fetch('', {
                method: 'POST',
                body: formData,
            })
            .then(response => response.text())
            .then(data => {
                console.log(data); // Optionally log server response
                window.location.reload(); // Reload the page
            })
            .catch(error => console.error('Error:', error));
        });

        // Filter reports by status
        document.getElementById('filterStatus').addEventListener('change', function() {
            const status = this.value;

            // Redirect with a query parameter for filtering
            const url = new URL(window.location.href);
            if (status === 'All') {
                url.searchParams.delete('status');
            } else {
                url.searchParams.set('status', status);
            }
            window.location.href = url.toString();
        });

        function openModal(reportId, topicId, username, reason, status) {
            document.getElementById('reportId').value = reportId;
            document.getElementById('topicId').textContent = topicId;
            document.getElementById('reportedBy').textContent = username;
            document.getElementById('reason').textContent = reason;
            document.getElementById('status').value = status;
            const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
            modal.show();
        }
    </script>
</head>
<body>
    <div class="container">
        <h1 class="mt-4">Review Reports</h1>

        <!-- Filter dropdown -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-inline">
                <label for="filterStatus" class="form-label me-2">Filter by Status:</label>
                <select id="filterStatus" class="form-select form-select-sm" style="width: 200px;">
                    <option value="All" <?= $status_filter === null ? 'selected' : '' ?>>All</option>
                    <option value="Pending" <?= $status_filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Reviewed" <?= $status_filter === 'Reviewed' ? 'selected' : '' ?>>Reviewed</option>
                    <option value="Resolved" <?= $status_filter === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                </select>
            </div>
        </div>

        <!-- Table to display reports -->
        <div class="table-container">
            <table class="table table-striped table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Report ID</th>
                        <th>Topic ID</th>
                        <th>Reported By</th>
                        <th>Reason</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['report_id'] ?></td>
                            <td><?= $row['topic_id'] ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['report_reason'] ?></td>
                            <td><?= $row['report_date'] ?></td>
                            <td>
                                <span class="badge bg-<?= $row['status'] === 'Pending' ? 'warning' : ($row['status'] === 'Reviewed' ? 'info' : 'success') ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick="openModal(
                                    <?= $row['report_id'] ?>, 
                                    <?= $row['topic_id'] ?>, 
                                    '<?= $row['username'] ?>', 
                                    '<?= $row['report_reason'] ?>', 
                                    '<?= $row['status'] ?>'
                                )">Review</button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Review Modal -->
        <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="reviewModalLabel">Review Report</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="reportId" name="reportId">
                            <p><strong>Topic ID:</strong> <span id="topicId"></span></p>
                            <p><strong>Reported By:</strong> <span id="reportedBy"></span></p>
                            <p><strong>Reason:</strong> <span id="reason"></span></p>

                            <div class="mb-3">
                                <label for="action" class="form-label">Action:</label>
                                <input type="text" id="action" name="action" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="comments" class="form-label">Comments:</label>
                                <textarea id="comments" name="comments" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Change Status:</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="Pending">Pending</option>
                                    <option value="Reviewed">Reviewed</option>
                                    <option value="Resolved">Resolved</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Submit</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    // Handle the form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $report_id = $_POST['reportId'];
        $action = $_POST['action'];
        $comments = $_POST['comments'];
        $status = $_POST['status'];
        $admin_id = $_SESSION['login_id'];

        // Update the report status
        $update_query = "UPDATE reports SET status = ?, action_taken = ?, review_date = NOW() WHERE report_id = ?";
        $stmt = $mysqli->prepare($update_query);
        $stmt->bind_param("ssi", $status, $action, $report_id);
        $stmt->execute();

        // Log the admin action
        $log_query = "INSERT INTO admin_actions (report_id, admin_user_id, action, comments) VALUES (?, ?, ?, ?)";
        $stmt = $mysqli->prepare($log_query);
        $stmt->bind_param("iiss", $report_id, $admin_id, $action, $comments);
        $stmt->execute();

        echo "<p>Action successfully logged and status updated!</p>";
    }

    $mysqli->close();
    ?>
    
    <!-- Add Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

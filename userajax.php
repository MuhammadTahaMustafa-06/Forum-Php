<?php
include 'db_connect.php';

// Define the log file path (ensure the file is writable by the server)
$logFile = 'report_log.txt';

// Function to log messages to the text file
function logToFile($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s'); // Add a timestamp for each log entry
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND); // Append to the log file
}

// Log the incoming request data
logToFile("Received AJAX request: " . json_encode($_POST)); // Log the entire POST data

if (isset($_POST['action']) && $_POST['action'] == 'report_topic') {
    // Log the start of the report topic action
    logToFile("Processing 'report_topic' action");

    // Sanitize and validate incoming data
    $topic_id = isset($_POST['topic_id']) ? (int)$_POST['topic_id'] : 0;
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $report_reason = isset($_POST['report_reason']) ? trim($_POST['report_reason']) : '';
    $other_reason = isset($_POST['other_reason']) ? trim($_POST['other_reason']) : '';

    // Log the received data for debugging
    logToFile("Received data - topic_id: $topic_id, user_id: $user_id, report_reason: $report_reason, other_reason: $other_reason");

    // Validate the required fields
    if ($topic_id <= 0 || $user_id <= 0 || empty($report_reason)) {
        logToFile("Validation failed: Invalid data provided.");
        echo json_encode(['status' => 0, 'message' => 'Invalid data provided. Please ensure all fields are filled.']);
        exit;
    }

    // If 'Other' reason is selected, use the custom reason
    if ($report_reason == 'Other' && empty($other_reason)) {
        logToFile("Validation failed: Missing custom reason for 'Other'.");
        echo json_encode(['status' => 0, 'message' => 'Please provide a custom reason for "Other".']);
        exit;
    }

    // Check if the topic exists in the database (optional step, but a good practice)
    $topic_check = $conn->prepare("SELECT id FROM topics WHERE id = ?");
    $topic_check->bind_param("i", $topic_id);
    $topic_check->execute();
    $topic_check_result = $topic_check->get_result();

    if ($topic_check_result->num_rows == 0) {
        logToFile("Topic check failed: Topic with ID $topic_id does not exist.");
        echo json_encode(['status' => 0, 'message' => 'The topic you are trying to report does not exist.']);
        exit;
    }

    // Log successful topic check
    logToFile("Topic check passed: Topic with ID $topic_id exists.");

    // Check if the user exists in the database (optional)
    $user_check = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $user_check->bind_param("i", $user_id);
    $user_check->execute();
    $user_check_result = $user_check->get_result();

    if ($user_check_result->num_rows == 0) {
        logToFile("User check failed: User with ID $user_id does not exist.");
        echo json_encode(['status' => 0, 'message' => 'The user submitting the report does not exist.']);
        exit;
    }

    // Log successful user check
    logToFile("User check passed: User with ID $user_id exists.");

    // Check if the user has already reported the topic
    $check_report = $conn->prepare("SELECT * FROM reports WHERE topic_id = ? AND user_id = ?");
    $check_report->bind_param("ii", $topic_id, $user_id);
    $check_report->execute();
    $check_report_result = $check_report->get_result();

    if ($check_report_result->num_rows > 0) {
        logToFile("Report check failed: User with ID $user_id has already reported topic with ID $topic_id.");
        echo json_encode(['status' => 2, 'message' => 'You have already reported this topic.']);
        exit;
    }

    // Log successful report check
    logToFile("Report check passed: User with ID $user_id has not reported topic with ID $topic_id.");

    // Use the "Other" reason if selected, otherwise use the predefined reason
    if ($report_reason == 'Other') {
        $report_reason = $other_reason;
    }

    // Prepare to insert the report into the database
    $stmt = $conn->prepare("INSERT INTO reports (topic_id, user_id, report_reason, report_date, status) VALUES (?, ?, ?, NOW(), 'Pending')");
    $stmt->bind_param("iis", $topic_id, $user_id, $report_reason);

    if ($stmt->execute()) {
        logToFile("Report successfully submitted: User $user_id reported topic $topic_id with reason $report_reason.");
        echo json_encode(['status' => 1, 'message' => 'Your report has been successfully submitted.']);
    } else {
        logToFile("Failed to execute statement: " . $stmt->error);
        echo json_encode(['status' => 0, 'message' => 'An error occurred while submitting your report. Please try again later.']);
    }
}
?>

<?php
// Database connection details
$servername = "localhost";
$username = "u689595735_root";
$password = "Meeting321";
$dbname = "u689595735_metting";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showPopup = false;
$message = "";

// Debug helper function
function debug_and_die($msg) {
    echo "<pre>DEBUG: $msg</pre>";
    die();
}

// Get form values safely
$name = $_POST['name'] ?? '';
$address = $_POST['address'] ?? '';
$mobile = $_POST['mobile'] ?? '';
$purpose = $_POST['purpose'] ?? '';
$type = $_POST['type_detail'] ?? '';
$refId = $_POST['reference_id'] ?? '';
$feedback = $_POST['feedback'] ?? '';
$rating = $_POST['rating'] ?? '';
$videoUrl = ''; // will store relative path for DB

// Upload directory - directly inside uploads folder
$uploadDir = __DIR__ . '/uploads/';

// Create uploads directory if it doesn't exist
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        debug_and_die("Failed to create upload directory: $uploadDir");
    }
}

// Check if upload directory is writable
if (!is_writable($uploadDir)) {
    debug_and_die("Upload directory is not writable: $uploadDir");
}

// Handle video upload if file is sent
if (isset($_FILES['video_url']) && $_FILES['video_url']['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploadError = $_FILES['video_url']['error'];

    if ($uploadError === UPLOAD_ERR_OK) {
        $videoTmpPath = $_FILES['video_url']['tmp_name'];
        // Sanitize filename & prepend timestamp
        $videoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['video_url']['name']));
        $videoPath = $uploadDir . $videoName;

        // Validate MIME type
        $allowedTypes = ['video/mp4', 'video/webm', 'video/ogg'];
        $mimeType = mime_content_type($videoTmpPath);
        if (!in_array($mimeType, $allowedTypes)) {
            debug_and_die("Invalid video file type: $mimeType");
        }

        // Move uploaded file to uploads folder
        if (move_uploaded_file($videoTmpPath, $videoPath)) {
            // Set relative path for database (relative to your project root or public_html)
            $videoUrl = 'uploads/' . $videoName;
        } else {
            debug_and_die("Failed to move uploaded video file to: $videoPath");
        }
    } else {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE   => "File exceeds upload_max_filesize.",
            UPLOAD_ERR_FORM_SIZE  => "File exceeds MAX_FILE_SIZE.",
            UPLOAD_ERR_PARTIAL    => "File only partially uploaded.",
            UPLOAD_ERR_NO_FILE    => "No file was uploaded.",
            UPLOAD_ERR_NO_TMP_DIR => "Missing a temporary folder.",
            UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk.",
            UPLOAD_ERR_EXTENSION  => "File upload stopped by extension.",
        ];
        $msg = $errorMessages[$uploadError] ?? "Unknown upload error code: $uploadError";
        debug_and_die("Video upload error: $msg");
    }
} else {
    // No video uploaded
    $videoUrl = '';
}

// Prepare SQL insert statement
$sql = "INSERT INTO feedback (name, address, mobile, purpose, type_detail, reference_id, feedback_text, rating, video_url)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    debug_and_die("SQL Prepare error: " . $conn->error);
}

// Bind parameters
$stmt->bind_param("sssssssis", $name, $address, $mobile, $purpose, $type, $refId, $feedback, $rating, $videoUrl);

// Execute
if ($stmt->execute()) {
    echo "<script>
        alert('✅ Feedback submitted successfully!');
        window.location.href = 'https://cbcmeet.com/feedback/';
    </script>";
} else {
    $errorMessage = htmlspecialchars($stmt->error);
    echo "<script>
        alert('❌ Error submitting feedback: $errorMessage');
        window.location.href = 'https://cbcmeet.com/feedback/';
    </script>";
}

$stmt->close();
$conn->close();
?>

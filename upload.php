<?php
include 'includes/header.php';

// Custom function
function uploadPortfolioFile($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload error.");
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Invalid file type. Only PDF, JPG, PNG allowed.");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File too large. Maximum size is 2MB.");
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $ext;
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $destination = $uploadDir . $newName;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Failed to move uploaded file.");
    }

    return $destination;
}

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!isset($_FILES['portfolio'])) {
            throw new Exception("No file uploaded.");
        }
        $filePath = uploadPortfolioFile($_FILES['portfolio']);
        $success = "File uploaded successfully: $filePath";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h2>Upload Portfolio File</h2>
<?php if ($error) echo "<p class='error'>$error</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<form method="post" action="" enctype="multipart/form-data">
    <label>Select file (PDF, JPG, PNG, max 2MB): 
        <input type="file" name="portfolio" required>
    </label><br><br>
    <input type="submit" value="Upload File">
</form>

<?php include 'includes/footer.php'; ?>

<?php
include 'includes/header.php';

// Custom functions
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    $skills = array_map('trim', $skills);
    return array_filter($skills); // remove empty elements
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . "|" . $email . "|" . implode(',', $skillsArray) . PHP_EOL;
    file_put_contents('students.txt', $line, FILE_APPEND);
}

// Form handling
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name'] ?? '');
        $email = $_POST['email'] ?? '';
        $skills = $_POST['skills'] ?? '';

        if (empty($name) || empty($email) || empty($skills)) {
            throw new Exception("All fields are required.");
        }
        if (!validateEmail($email)) {
            throw new Exception("Invalid email address.");
        }

        $skillsArray = cleanSkills($skills);
        if (empty($skillsArray)) {
            throw new Exception("Please enter at least one skill.");
        }

        saveStudent($name, $email, $skillsArray);
        $success = "Student info saved successfully!";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h2>Add Student Info</h2>
<?php if ($error) echo "<p class='error'>$error</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<form method="post" action="">
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Skills (comma-separated): <input type="text" name="skills" required></label><br><br>
    <input type="submit" value="Save Student">
</form>

<?php include 'includes/footer.php'; ?>

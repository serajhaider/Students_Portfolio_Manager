<?php
include 'includes/header.php';

function formatSkills($skillsString) {
    $skills = explode(',', $skillsString);
    return array_map('trim', $skills);
}

$students = [];
if (file_exists('students.txt')) {
    $lines = file('students.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($name, $email, $skillsString) = explode('|', $line);
        $students[] = [
            'name' => $name,
            'email' => $email,
            'skills' => formatSkills($skillsString)
        ];
    }
}
?>

<h2>All Students</h2>
<?php if (empty($students)) { ?>
    <p>No students added yet.</p>
<?php } else { ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Skills</th>
        </tr>
        <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo htmlspecialchars($student['email']); ?></td>
            <td><?php echo htmlspecialchars(implode(', ', $student['skills'])); ?></td>
        </tr>
        <?php } ?>
    </table>
<?php } ?>

<?php include 'includes/footer.php'; ?>

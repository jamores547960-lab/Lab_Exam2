<?php
require_once("functions.php");
require_once("db.php");
require_login();

$error = '';
$success = '';
$student_id = '';
$fullname = '';
$email = '';
$course = '';
$course_description = '';
$custom_course = '';

$courses = [];
$courseResult = mysqli_query($conn, "SELECT id, course, course_description FROM courses ORDER BY course");
while ($courseRow = mysqli_fetch_assoc($courseResult)) {
    $courses[] = $courseRow;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $student_id = trim($_POST['student_id'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $course_description = trim($_POST['course_description'] ?? '');
    $custom_course = trim($_POST['custom_course'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!validate_csrf_token($csrf_token)) {
        $error = 'Invalid form submission.';
    } elseif ($student_id === '' || $fullname === '' || $email === '' || $course === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($course === 'new' && $custom_course === '') {
        $error = 'Please enter a new course name.';
    } elseif ($course === 'new' && $course_description === '') {
        $error = 'Please enter a course description.';
    } else {
        if ($course === 'new') {
            $course = $custom_course;
        }

        $stmt = mysqli_prepare($conn, "SELECT id FROM courses WHERE course = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $course);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $course_id);

        if (!mysqli_stmt_fetch($stmt)) {
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($conn, "INSERT INTO courses (course, course_description) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $course, $course_description);
            mysqli_stmt_execute($stmt);
            $course_id = mysqli_insert_id($conn);
        }

        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($conn, "INSERT INTO students (student_id, fullname, email, course_id) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $student_id, $fullname, $email, $course_id);

        if (mysqli_stmt_execute($stmt)) {
            $success = 'Student added successfully.';
            $student_id = '';
            $fullname = '';
            $email = '';
            $course = '';
            $course_description = '';
        } else {
            if (mysqli_errno($conn) === 1062) {
                $error = 'Student ID or email already exists.';
            } else {
                $error = 'Unable to add student. Please try again.';
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">
        <h1>Add Student</h1>
        <p>Fill in the details below to add a new student record.</p>

        <?php if ($error !== ''): ?>
            <div class="error"><?php echo h($error); ?></div>
        <?php elseif ($success !== ''): ?>
            <div class="status"><?php echo h($success); ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?php echo h(generate_csrf_token()); ?>">

            <div class="form-group">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" value="<?php echo h($student_id); ?>" placeholder="Enter student ID">
            </div>

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo h($fullname); ?>" placeholder="Enter full name">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo h($email); ?>" placeholder="Enter email address">
            </div>

            <div class="form-group">
                <label for="course-select">Course</label>
                <select id="course-select" name="course">
                    <option value="">Select a course</option>
                    <?php foreach ($courses as $courseOption): ?>
                        <option value="<?php echo h($courseOption['course']); ?>" <?php echo $course === $courseOption['course'] ? 'selected' : ''; ?>><?php echo h($courseOption['course']); ?></option>
                    <?php endforeach; ?>
                    <option value="new" <?php echo $course === 'new' ? 'selected' : ''; ?>>New Course</option>
                </select>
            </div>

            <div id="custom-course-fields" style="display: <?php echo $course === 'new' ? 'block' : 'none'; ?>;">
                <div class="form-group">
                    <label for="custom_course">Course Name</label>
                    <input type="text" id="custom_course" name="custom_course" value="<?php echo h($custom_course); ?>" placeholder="Enter course name">
                </div>
                <div class="form-group">
                    <label for="course_description">Course Description</label>
                    <input type="text" id="course_description" name="course_description" value="<?php echo h($course_description); ?>" placeholder="Enter course description">
                </div>
            </div>

            <div class="form-actions">
                <button class="button-primary" name="add">Add Student</button>
                <a class="button button-secondary" href="dashboard.php">Back to Dashboard</a>
            </div>
        </form>

        <script>
            const select = document.getElementById('course-select');
            const customFields = document.getElementById('custom-course-fields');
            select.addEventListener('change', function () {
                customFields.style.display = select.value === 'new' ? 'block' : 'none';
            });
        </script>
    </div>
</div>

</body>
</html>
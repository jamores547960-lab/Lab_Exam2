<?php
require_once("functions.php");
require_once("db.php");
require_login();

$csrfToken = generate_csrf_token();
$result = mysqli_query($conn, "SELECT students.id, students.student_id, students.fullname, students.email, courses.course, courses.course_description FROM students JOIN courses ON students.course_id = courses.id ORDER BY students.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-wrapper dashboard-page">
    <header class="page-header">
        <div>
            <h1>Welcome, <?php echo h($_SESSION['user']); ?></h1>
            <p>Manage student records in a secure environment.</p>
        </div>
        <div class="page-actions">
            <a class="button button-secondary" href="add_student.php">Add Student</a>
            <a class="button button-secondary" href="logout.php">Logout</a>
        </div>
    </header>

    <div class="card table-card">
        <h2 class="title-sm">Student List</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Course Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo h($row['id']); ?></td>
                    <td><?php echo h($row['student_id']); ?></td>
                    <td><?php echo h($row['fullname']); ?></td>
                    <td><?php echo h($row['email']); ?></td>
                    <td><?php echo h($row['course']); ?></td>
                    <td><?php echo h($row['course_description']); ?></td>
                    <td>
                        <form method="POST" action="delete_student.php" onsubmit="return confirm('Delete this student?');">
                            <input type="hidden" name="id" value="<?php echo h($row['id']); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
<?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
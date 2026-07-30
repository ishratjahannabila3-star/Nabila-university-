<?php
session_start();
include "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role = $_POST["role"];
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Role-specific fields
    $class_grade = $role === "student" ? trim($_POST["class_grade"]) : null;
    $roll_number = $role === "student" ? trim($_POST["roll_number"]) : null;
    $subject = $role === "teacher" ? trim($_POST["subject"]) : null;
    $department = $role === "teacher" ? trim($_POST["department"]) : null;

    if ($full_name === "" || $email === "" || $password === "") {
        $error = "Please fill in all required fields.";
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO users (role, full_name, email, password, class_grade, roll_number, subject, department)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssssssss",
                $role, $full_name, $email, $hashed_password,
                $class_grade, $roll_number, $subject, $department
            );

            if ($stmt->execute()) {
                $success = "Signup successful! You can now log in.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up - Student / Teacher</title>
<style>
    body { font-family: Arial, sans-serif; background: #f4f6f8; display: flex; justify-content: center; padding: 40px; }
    .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 380px; }
    h2 { text-align: center; margin-top: 0; }
    label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
    input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
    button { width: 100%; margin-top: 20px; padding: 10px; background: #2563eb; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; }
    button:hover { background: #1e4fd1; }
    .msg-error { color: #b91c1c; margin-top: 10px; }
    .msg-success { color: #15803d; margin-top: 10px; }
    .role-fields { display: none; }
    .role-fields.active { display: block; }
    .footer-link { text-align: center; margin-top: 15px; font-size: 14px; }
</style>
</head>
<body>
<div class="card">
    <h2>Create an Account</h2>

    <?php if ($error): ?><div class="msg-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="msg-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST" action="signup.php" id="signupForm">
        <label>I am a</label>
        <select name="role" id="role" required>
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
        </select>

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="role-fields" id="studentFields">
            <label>Class / Grade</label>
            <input type="text" name="class_grade">
            <label>Roll Number</label>
            <input type="text" name="roll_number">
        </div>

        <div class="role-fields" id="teacherFields">
            <label>Subject</label>
            <input type="text" name="subject">
            <label>Department</label>
            <input type="text" name="department">
        </div>

        <button type="submit">Sign Up</button>
    </form>

    <div class="footer-link">Already have an account? <a href="login.php">Log in</a></div>
</div>

<script>
    const roleSelect = document.getElementById("role");
    const studentFields = document.getElementById("studentFields");
    const teacherFields = document.getElementById("teacherFields");

    function toggleFields() {
        if (roleSelect.value === "student") {
            studentFields.classList.add("active");
            teacherFields.classList.remove("active");
        } else {
            teacherFields.classList.add("active");
            studentFields.classList.remove("active");
        }
    }
    roleSelect.addEventListener("change", toggleFields);
    toggleFields();
</script>
</body>
</html>

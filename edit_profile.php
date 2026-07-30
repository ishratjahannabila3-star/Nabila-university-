<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$error = "";
$success = "";

// Fetch current user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $role = $user["role"]; // role itself is not editable here

    $class_grade = $role === "student" ? trim($_POST["class_grade"]) : null;
    $roll_number = $role === "student" ? trim($_POST["roll_number"]) : null;
    $subject = $role === "teacher" ? trim($_POST["subject"]) : null;
    $department = $role === "teacher" ? trim($_POST["department"]) : null;

    if ($full_name === "" || $email === "") {
        $error = "Name and email cannot be empty.";
    } else {
        $update = $conn->prepare(
            "UPDATE users SET full_name = ?, email = ?, class_grade = ?, roll_number = ?, subject = ?, department = ? WHERE id = ?"
        );
        $update->bind_param(
            "ssssssi",
            $full_name, $email, $class_grade, $roll_number, $subject, $department, $user_id
        );

        if ($update->execute()) {
            $success = "Profile updated successfully.";
            $_SESSION["full_name"] = $full_name;
            // Refresh local data
            $user["full_name"] = $full_name;
            $user["email"] = $email;
            $user["class_grade"] = $class_grade;
            $user["roll_number"] = $roll_number;
            $user["subject"] = $subject;
            $user["department"] = $department;
        } else {
            $error = "Update failed. Try again.";
        }
        $update->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>
<style>
    body { font-family: Arial, sans-serif; background: #f4f6f8; display: flex; justify-content: center; padding: 40px; }
    .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; }
    h2 { text-align: center; margin-top: 0; }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #fff; margin-bottom: 15px; }
    .badge.student { background: #2563eb; }
    .badge.teacher { background: #059669; }
    label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
    input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
    button { width: 100%; margin-top: 20px; padding: 10px; background: #2563eb; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; }
    button:hover { background: #1e4fd1; }
    .msg-error { color: #b91c1c; margin-top: 10px; }
    .msg-success { color: #15803d; margin-top: 10px; }
    .logout { display: block; text-align: center; margin-top: 15px; font-size: 14px; }
</style>
</head>
<body>
<div class="card">
    <div style="text-align:center;">
        <span class="badge <?= $user["role"] ?>"><?= ucfirst($user["role"]) ?></span>
    </div>
    <h2>Edit Profile</h2>

    <?php if ($error): ?><div class="msg-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="msg-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST" action="edit_profile.php">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user["full_name"]) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>" required>

        <?php if ($user["role"] === "student"): ?>
            <label>Class / Grade</label>
            <input type="text" name="class_grade" value="<?= htmlspecialchars($user["class_grade"] ?? "") ?>">

            <label>Roll Number</label>
            <input type="text" name="roll_number" value="<?= htmlspecialchars($user["roll_number"] ?? "") ?>">
        <?php else: ?>
            <label>Subject</label>
            <input type="text" name="subject" value="<?= htmlspecialchars($user["subject"] ?? "") ?>">

            <label>Department</label>
            <input type="text" name="department" value="<?= htmlspecialchars($user["department"] ?? "") ?>">
        <?php endif; ?>

        <button type="submit">Save Changes</button>
    </form>

    <a class="logout" href="logout.php">Log out</a>
</div>
</body>
</html>

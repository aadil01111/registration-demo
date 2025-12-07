<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$errors = [];
$success = "";

$file = 'user.json';

// Ensure the file exists
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

// Read JSON data safely
$current_data = @file_get_contents($file);
$array_data = [];
if ($current_data !== false) {
    $decoded = json_decode($current_data, true);
    if (is_array($decoded)) {
        $array_data = $decoded;
    }
}

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($name)) $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters long.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    // Only save if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $new_user = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed_password
        ];

        $array_data[] = $new_user;

        if (file_put_contents($file, json_encode($array_data, JSON_PRETTY_PRINT)) === false) {
            $errors[] = "Error writing to $file!";
        } else {
            $success = "Registration successful!";
        }
    }
}
?>





<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>User Registration Form</h2>

<?php
if (!empty($errors)) {
    echo "<div style='color:red;'><ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul></div>";
}

if (!empty($success)) {
    echo "<div style='color:green;'>$success</div>";
}
?>


<form method="POST" action="">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit" name="submit">Register</button>
</form>

</body>
</html>


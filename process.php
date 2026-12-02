
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ""));
    $dob = htmlspecialchars($_POST["dob"] ?? "");
    $gender = htmlspecialchars($_POST["gender"] ?? "");
    $course = htmlspecialchars($_POST["course"] ?? "");
    $address = htmlspecialchars(trim($_POST["address"] ?? ""));

    if (
        $name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        $dob == "" || $gender == "" || $course == "" || $address == ""
    ) {
        die("Invalid form details. Please go back and try again.");
    }
} else {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Registration Successful!</h1>
    <p class="subtitle">Your details have been submitted successfully.</p>

    <h3>Student Details</h3>
    <br>

    <p><strong>Full Name:</strong> <?= $name ?></p><br>
    <p><strong>Email:</strong> <?= $email ?></p><br>
    <p><strong>Phone:</strong> <?= $phone ?></p><br>
    <p><strong>Date of Birth:</strong> <?= $dob ?></p><br>
    <p><strong>Gender:</strong> <?= $gender ?></p><br>
    <p><strong>Course:</strong> <?= $course ?></p><br>
    <p><strong>Address:</strong> <?= nl2br($address) ?></p><br>

    <button onclick="window.location.href='index.html'">
        Back to Registration
    </button>
</div>

</body>
</html>

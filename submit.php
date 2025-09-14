<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    if (empty($_POST['name'])) $errors[] = "Name is required";
    if (empty($_POST['roll'])) $errors[] = "Roll No is required";
    if (empty($_POST['fname'])) $errors[] = "Father's Name is required";
    if (empty($_POST['date'])) $errors[] = "Date of Birth is required";
    if (empty($_POST['email'])) $errors[] = "Email is required";
    if (empty($_POST['mobile'])) $errors[] = "Mobile is required";
    if (empty($_POST['pwd'])) $errors[] = "Password is required";

    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (strlen($_POST['mobile']) != 10) {
        $errors[] = "Mobile must be 10 digits";
    }

    $pwd = $_POST['pwd'];
    if (strlen($pwd) < 6 || !preg_match("/[0-9]/", $pwd) || !preg_match("/[A-Z]/", $pwd)) {
        $errors[] = "Password must be at least 6 characters, include a number and an uppercase letter";
    }

    if (count($errors) > 0) {
        echo "❌ Form submission failed:<br>";
        foreach ($errors as $e) {
            echo "- $e <br>";
        }
        exit;
    }

    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $fname = $_POST['fname'];
    $dob = $_POST['date'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $city = $_POST['city'];
    $gender = $_POST['gender'];
    $dept = isset($_POST['dept']) ? implode(", ", $_POST['dept']) : "None";
    $course = $_POST['course'];

    // Save uploaded file
    if (isset($_FILES["img"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $target_file = $target_dir . basename($_FILES["img"]["name"]);
        move_uploaded_file($_FILES["img"]["tmp_name"], $target_file);
    }

    $data = "$name | $roll | $fname | $dob | $email | $mobile | $city | $gender | $dept | $course\n";
    file_put_contents("students.txt", $data, FILE_APPEND);

    echo "✅ Form submitted successfully!<br>";
    echo "Welcome <b>$name</b>, your details have been saved.";
}
?>

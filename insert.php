<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    // 1. Collect inputs
    $fname = trim($_POST['name']);
    $lname = trim($_POST['surname']);
    $phone = trim($_POST['phone_num']);
    $user_id = trim($_POST['user_id']);

    // 2. Validation Logic
    $errors = [];


    // Validate First Name: Only letters, spaces, and hyphens
    if (!preg_match("/^[a-zA-ZāčēģīķļņšūžĀČĒĢĪĶĻŅŠŪŽ\s\-]+$/u", $fname)) {
        $errors[] = "First name can only contain letters.";
    }

    // Validate Last Name: Only letters, spaces, and hyphens
    if (!preg_match("/^[a-zA-ZāčēģīķļņšūžĀČĒĢĪĶĻŅŠŪŽ\s\-]+$/u", $lname)) {
        $errors[] = "Last name can only contain letters.";
    }
    // Validate Phone: Checks for digits, +, -, and spaces (min 7 digits)
    if (!preg_match('/^(\+371)?\d{8}$/', $phone)) {
        $errors[] = "Telefona numuram jābūt 8 cipariem (ar vai bez +371).";
    }

    // Validate User ID: Matches format 050808-21290 (6 digits, hyphen, 5 digits)
    if (!preg_match('/^\d{6}-\d{5}$/', $user_id)) {
        $errors[] = "User ID must be in the format: 000000-00000";
    } else {
        // NEW: Check if User ID already exists in the database
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
        $check_stmt->bind_param("s", $user_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $errors[] = "Šāds personas kods jau ir reģistrēts.";
        }
        $check_stmt->close();
    }

    // 3. Check for errors before inserting
    if (empty($errors)) {
        // Replace 'users_table' with your actual table name
        // Ensure your table columns match: firstname, lastname, phone_num, user_id
        $stmt = $conn->prepare("INSERT INTO users (name, surname, phone_num, user_id) VALUES (?, ?, ?, ?)");
        
        $stmt->bind_param("ssss", $fname, $lname, $phone, $user_id);

        if ($stmt->execute()) {
            header('Location: tabulasdarbs.php');
        } else {
            echo "Database Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        // Display validation errors
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
    
    $conn->close();
}
?>
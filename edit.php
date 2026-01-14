<?php
include 'connect.php';

// STEP 1: Fetch the user data to fill the form (Existing logic)
$user = null;
if (isset($_POST['users'])) {
    $id = $_POST['users'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
}

// STEP 2: Update the data with Validation
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $fname = trim($_POST['name']);
    $lname = trim($_POST['surname']);
    $phone = trim($_POST['phone_num']);
    $user_id = trim($_POST['user_id']);

    $errors = [];

    // --- Validation Checks ---
    if (!preg_match("/^[a-zA-ZāčēģīķļņšūžĀČĒĢĪĶĻŅŠŪŽ\s\-]+$/u", $fname)) {
        $errors[] = "Vārds drīkst saturēt tikai burtus.";
    }
    if (!preg_match("/^[a-zA-ZāčēģīķļņšūžĀČĒĢĪĶĻŅŠŪŽ\s\-]+$/u", $lname)) {
        $errors[] = "Uzvārds drīkst saturēt tikai burtus.";
    }
    if (!preg_match('/^(\+371)?\d{8}$/', $phone)) {
        $errors[] = "Telefona numuram jābūt 8 cipariem (ar vai bez +371).";
    }
    if (!preg_match('/^\d{6}-\d{5}$/', $user_id)) {
        $errors[] = "Personas kodam jābūt formātā: 000000-00000";
    } else {
        // NEW: Check if User ID already exists in the database
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE user_id = ? AND id != ?");
        $check_stmt->bind_param("si", $user_id, $id);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $errors[] = "Šāds personas kods jau ir reģistrēts.";
        }
        $check_stmt->close();
    }

    // --- Process Update if no errors ---
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE users SET name=?, surname=?, phone_num=?, user_id=? WHERE id=?");
        // Note: ssssi (4 strings, 1 integer)
        $stmt->bind_param("ssssi", $fname, $lname, $phone, $user_id, $id);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>User updated successfully! <a href='tabulasdarbs.php'>Go back</a></p>";
            exit;
        } else {
            echo "Error updating: " . $conn->error;
        }
    } else {
        // Show errors
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
        // To keep the form visible after a failed update, we re-fetch the 'user' 
        // Or simply let the user try again in the form below
    }
}
?>

<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
    <h2>Edit User</h2>
    <?php if (isset($user) || isset($_POST['update'])): ?>
    <form action="edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $_POST['id'] ?? $user['id']; ?>">
        
        <label>Vārds:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name'] ?? $_POST['name']); ?>"><br>
        
        <label>Uzvārds:</label><br>
        <input type="text" name="surname" value="<?php echo htmlspecialchars($user['surname'] ?? $_POST['surname']); ?>"><br>
        
        <label>Telefons:</label><br>
        <input type="text" name="phone_num" value="<?php echo htmlspecialchars($_POST['phone_num'] ?? $user['phone_num']); ?>"><br>

        <label>Personas kods:</label><br>
        <input type="text" name="user_id" value="<?php echo htmlspecialchars($_POST['user_id'] ?? $user['user_id']); ?>" required><br><br>
        
        <button type="submit" name="update">Save Changes</button>
        <a href="tabulasdarbs.php">Cancel</a>
    </form>
    <?php else: ?>
        <p>User not found. Please select a user from the list first.</p>
        <?php header("location: tabulasdarbs.php")?>
    <?php endif; ?>
</body>
</html>
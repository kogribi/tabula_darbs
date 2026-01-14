<?php 
include 'connect.php';

// STEP 1: Fetch the user data to fill the form (Existing logic)
$user = null;
if (isset($_POST['users_delete'])) {
    $id = $_POST['users_delete'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
} else {
    header("location: tabulasdarbs.php ");
}
if(isset($user)){
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        
        $stmt->bind_param("i", $user["id"]);

        if ($stmt->execute()) {
            header('Location: tabulasdarbs.php');
        } else {
            echo "Database Error";
        }
        $stmt->close();
}
?>
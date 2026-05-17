<?php
session_start();
include("db.php");
// Login Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Get User Data
$stmt = $conn->prepare(
    "SELECT * FROM users
    WHERE id = ?"
);

$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update Profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    // Default Old Image
    $profile_pic = $user['profile_pic'];

    // New Image Upload
    if (!empty($_FILES['profile_pic']['name'])) {
        $file_name =
        time() . "_" .
        $_FILES['profile_pic']['name'];
        $tmp_name =
        $_FILES['profile_pic']['tmp_name'];
        move_uploaded_file($tmp_name, "uploads/" . $file_name);
        $profile_pic = $file_name;
    }
    // Update Query
    $update = $conn->prepare("UPDATE users SET name = ?, phone = ?, profile_pic = ? WHERE id = ?");

    $update->bind_param("sssi",$name,$phone, $profile_pic, $user_id);

    if ($update->execute()) {
        $_SESSION['user_name'] = $name;
        echo "Profile Updated Successfully.";

        header("Refresh:1; url=profile.php");
    }

    else {
        echo "Update Failed.";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
</head>
<body>
<h2>Edit Profile</h2>
<form method="POST" enctype="multipart/form-data">

    <label>Name</label>
    <br>
    <input type="text" name="name" value="<?php echo $user['name']; ?>">
    <br><br>
    <label>Phone</label>
    <br>
    <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
    <br><br>
    <label>Profile Picture</label>
    <br>
    <input type="file" name="profile_pic">

    <br><br>
    <button type="submit">Update Profile</button>

</form>

<br>
<a href="profile.php">Back To Profile</a>

</body>
</html>
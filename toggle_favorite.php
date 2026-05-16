<?php
include "config.php";
session_start();

if (!isset($_SESSION['user_nickname'])) {
    header("Location: form.php");
    exit();
}

$username = $_SESSION['user_nickname'];
$place_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($place_id > 0) {
    // 1. Get user ID
    $user_sql = "SELECT id FROM `user-data` WHERE username = '$username'";
    $user_result = mysqli_query($conn, $user_sql);
    $user_row = mysqli_fetch_assoc($user_result);
    $user_id = $user_row['id'];

    // 2. Check if already favorited
    $check_sql = "SELECT id FROM `favorites` WHERE user_id = '$user_id' AND place_id = '$place_id'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // Remove from favorites
        $delete_sql = "DELETE FROM `favorites` WHERE user_id = '$user_id' AND place_id = '$place_id'";
        mysqli_query($conn, $delete_sql);
    } else {
        // Add to favorites
        $insert_sql = "INSERT INTO `favorites` (user_id, place_id) VALUES ('$user_id', '$place_id')";
        mysqli_query($conn, $insert_sql);
    }
}

// Redirect back
$referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header("Location: $referrer");
exit();
?>

<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET["id"]) && isset($_GET["action"])) {
    $task_id = $_GET["id"];
    $user_id = $_SESSION["user_id"];
    $action = $_GET["action"];

    if ($action == "complete") {
        mysqli_query($conn, "UPDATE tasks SET status='Completed' WHERE id='$task_id' AND user_id='$user_id'");
    }

    if ($action == "undo") {
        mysqli_query($conn, "UPDATE tasks SET status='Pending' WHERE id='$task_id' AND user_id='$user_id'");
    }

    if ($action == "delete") {
        mysqli_query($conn, "DELETE FROM tasks WHERE id='$task_id' AND user_id='$user_id'");
    }
}

header("Location: planner.php");
exit();
?>
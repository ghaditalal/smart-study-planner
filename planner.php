<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST["subject"];
    $difficulty = $_POST["difficulty"];
    $hours_needed = $_POST["hours_needed"];
    $due_date = $_POST["due_date"];

    $sql = "INSERT INTO tasks (user_id, subject, difficulty, hours_needed, due_date)
            VALUES ('$user_id', '$subject', '$difficulty', '$hours_needed', '$due_date')";

    if (mysqli_query($conn, $sql)) {
        $message = "Task added successfully!";
    } else {
        $message = "Failed to add task.";
    }
}

$tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY due_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Planner | Smart Study Planner</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>Smart Study Planner</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="planner.php">Planner</a>
        <a href="logout.php" class="btn">Logout</a>
    </div>
</nav>

<section class="planner-page">
    <div class="planner-form">
        <h1>Add Study Task</h1>

        <?php if ($message != "") { ?>
            <div class="success"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="subject" placeholder="Subject name" required>

            <select name="difficulty" required>
                <option value="">Select difficulty</option>
                <option value="1">1 - Easy</option>
                <option value="2">2 - Medium</option>
                <option value="3">3 - Hard</option>
            </select>

            <input type="number" name="hours_needed" placeholder="Hours needed" required>
            <input type="date" name="due_date" required>

            <button type="submit">Add Task</button>
        </form>
    </div>

    <div class="task-list">
        <h1>Your Study Plan</h1>

        <?php while ($task = mysqli_fetch_assoc($tasks)) { 
            $today = new DateTime();
            $due = new DateTime($task["due_date"]);
            $days_remaining = $today->diff($due)->days;

            if ($due < $today) {
                $days_remaining = 0;
            }

            $priority = ($task["difficulty"] * $task["hours_needed"]) / max($days_remaining, 1);

            if ($priority >= 6) {
                $level = "High Priority";
            } elseif ($priority >= 3) {
                $level = "Medium Priority";
            } else {
                $level = "Low Priority";
            }
        ?>

        <?php
$difficultyClass = "";

if ($task["difficulty"] == 1) {
    $difficultyClass = "easy";
} elseif ($task["difficulty"] == 2) {
    $difficultyClass = "medium";
} else {
    $difficultyClass = "hard";
}
?>

<div class="task-card <?php echo $difficultyClass; ?>">
    <div class="task-header">
        <div>
            <h3><?php echo $task["subject"]; ?></h3>
            <span class="status <?php echo strtolower($task["status"]); ?>">
                <?php echo $task["status"]; ?>
            </span>
        </div>

        <strong><?php echo $level; ?></strong>
    </div>

    <div class="task-details">
        <p>Difficulty: <?php echo $task["difficulty"]; ?>/3</p>
        <p>Hours Needed: <?php echo $task["hours_needed"]; ?></p>
        <p>Due Date: <?php echo $task["due_date"]; ?></p>
        <p>Days Remaining: <?php echo $days_remaining; ?></p>
    </div>

    <div class="task-actions">
        <?php if ($task["status"] != "Completed") { ?>
            <a href="update_task.php?id=<?php echo $task["id"]; ?>&action=complete" class="complete-btn">Mark Completed</a>
        <?php } else { ?>
            <a href="update_task.php?id=<?php echo $task["id"]; ?>&action=undo" class="undo-btn">Undo</a>
        <?php } ?>

        <a href="update_task.php?id=<?php echo $task["id"]; ?>&action=delete" class="delete-btn">Delete</a>
    </div>
</div>


        <?php } ?>
    </div>
</section>

</body>
</html>
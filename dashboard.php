<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$total_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tasks WHERE user_id='$user_id'"))["total"];
$pending_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tasks WHERE user_id='$user_id' AND status='Pending'"))["total"];
$completed_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tasks WHERE user_id='$user_id' AND status='Completed'"))["total"];
$total_hours = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(hours_needed) AS total FROM tasks WHERE user_id='$user_id'"))["total"];

if ($total_hours == null) {
    $total_hours = 0;
}

$progress = 0;
if ($total_tasks > 0) {
    $progress = round(($completed_tasks / $total_tasks) * 100);
}

if ($progress >= 70) {
    $progress_color = "#45b36b";
} elseif ($progress >= 40) {
    $progress_color = "#f4b400";
} else {
    $progress_color = "#e85d5d";
}

$upcoming_tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY due_date ASC LIMIT 4");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Smart Study Planner</title>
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

<section class="dashboard">

    <div class="dashboard-hero">
        <div>
            <span class="mini-label">Student Productivity Dashboard</span>
            <h1>Hello, <?php echo $_SESSION["username"]; ?> 👋</h1>
            <p>Track your deadlines, study hours, and academic progress in one place.</p>
        </div>

        <div class="progress-card">
            <h3>Overall Progress</h3>

            <div class="circle-progress"
                 style="--progress: <?php echo $progress; ?>%; --progress-color: <?php echo $progress_color; ?>;">
                <span><?php echo $progress; ?>%</span>
            </div>

            <p><?php echo $completed_tasks; ?> of <?php echo $total_tasks; ?> tasks completed</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <h3>Total Tasks</h3>
            <span><?php echo $total_tasks; ?></span>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <h3>Pending Tasks</h3>
            <span><?php echo $pending_tasks; ?></span>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <h3>Completed</h3>
            <span><?php echo $completed_tasks; ?></span>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🕒</div>
            <h3>Study Hours</h3>
            <span><?php echo $total_hours; ?></span>
        </div>
    </div>

    <div class="dashboard-content">
        <div class="upcoming-box">
            <h2>Upcoming Deadlines</h2>

            <?php if (mysqli_num_rows($upcoming_tasks) > 0) { ?>
                <?php while ($task = mysqli_fetch_assoc($upcoming_tasks)) { ?>
                    <div class="upcoming-item">
                        <div>
                            <strong><?php echo $task["subject"]; ?></strong>
                            <p><?php echo $task["hours_needed"]; ?> study hours needed</p>
                        </div>

                        <span><?php echo $task["due_date"]; ?></span>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>No upcoming tasks yet.</p>
            <?php } ?>
        </div>

        <div class="tip-box">
            <h2>Study Tip</h2>
            <p>
                Start with high-priority tasks first. Tasks with higher difficulty and closer deadlines should be completed earlier.
            </p>

            <a href="planner.php">Open Planner</a>
        </div>
    </div>

</section>

</body>
</html>
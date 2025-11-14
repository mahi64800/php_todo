<?php
session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['task'])) {
    $_SESSION['tasks'][] = $_POST['task'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP App</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h1>Simple PHP Application</h1>
    <p>This is a simple PHP app running inside Docker.</p>

    <form method="POST">
        <input type="text" name="task" placeholder="Enter task" required>
        <button type="submit">Add</button>
    </form>

    <h2>Tasks:</h2>
    <ul>
        <?php 
        foreach ($_SESSION['tasks'] as $t) {
            echo "<li>$t</li>";
        }
        ?>
    </ul>
</body>
</html>

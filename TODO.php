<?php
session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

if (isset($_POST['add'])) {
    $task = trim($_POST['task']);
    if ($task != "") {
        $_SESSION['tasks'][] = ['text' => htmlspecialchars($task), 'done' => false];
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['toggle'])) {
    $i = $_POST['toggle'];
    if (isset($_SESSION['tasks'][$i])) {
        $_SESSION['tasks'][$i]['done'] = !$_SESSION['tasks'][$i]['done'];
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['delete'])) {
    $i = $_POST['delete'];
    if (isset($_SESSION['tasks'][$i])) {
        array_splice($_SESSION['tasks'], $i, 1);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : "";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The List That Judges You Silently - And yes, it remembers everything you don’t</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            text-align: center;
            padding: 30px;
        }
        h1 {
            color: #1f3f66;
            margin-bottom: 5px;
        }
        h3 {
            margin-top: 0;
            font-style: italic;
            color: #444;
        }
        .box {
            width: 90%;
            max-width: 450px;
            background: white;
            margin: 20px auto;
            padding: 15px;
            border: 1px solid #ccc;
        }
        input[type=text] {
            padding: 8px;
            width: 70%;
        }
        button {
            padding: 8px 12px;
            background: #1f3f66;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #335c99;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background: #eef2f6;
            margin-bottom: 8px;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        li.done {
            background: #d1e0ff;
            text-decoration: line-through;
            color: #555;
        }
        .delete {
            background: #c0392b;
        }
        .delete:hover {
            background: #a93226;
        }
    </style>
</head>
<body>

<h1>The List That Judges You Silently</h1>
<h3>And yes, it remembers everything you don’t</h3>

<div class="box">
    <form method="get">
        <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Find</button>
    </form>
</div>

<div class="box">
    <form method="post">
        <input type="text" name="task" placeholder="Add a new task">
        <button type="submit" name="add">Add</button>
    </form>

    <ul>
        <?php 
        $found = 0;
        foreach ($_SESSION['tasks'] as $i => $t) {
            if ($search == "" || strpos(strtolower($t['text']), $search) !== false) {
                $found++;
                echo "<li class='" . ($t['done'] ? "done" : "") . "'>";
                echo "<form method='post' style='display:inline;'>";
                echo "<button type='submit' name='toggle' value='$i'>" . ($t['done'] ? "Undo" : "Done") . "</button>";
                echo "</form>";
                echo htmlspecialchars($t['text']);
                echo "<form method='post' style='display:inline;'>";
                echo "<button type='submit' class='delete' name='delete' value='$i'>Delete</button>";
                echo "</form>";
                echo "</li>";
            }
        }

        if ($found == 0) {
            echo "<li style='text-align:center; color:#888;'>No tasks found.</li>";
        }
        ?>
    </ul>
</div>

</body>
</html>
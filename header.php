<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin: 20px;
        }
    </style>
</head>
<body>
    <header>
        <div class="left">
        <a href="index.php">Todolist</a>
        </div>
        <div class="right">
        <a href="profile.php">Profile</a>
        <a href="logout.php?id-user=<?=$id_user['id_user']?>">Logout</a>
        </div>
    </header>
</body>
</html>
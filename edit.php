<?php
    include('connection.php');
    $id=$_REQUEST['id'];
    $data=$con->query("SELECT * FROM user WHERE id='$id'");
    $arr=$data->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #444;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input[type="text"] {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }
        input[type="text"]:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 6px rgba(102,126,234,0.6);
        }
        input[type="submit"] {
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #667eea;
            font-weight: bold;
            transition: 0.3s;
        }
        .back-link:hover {
            color: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit User</h2>
        <form method="post" action="update.php?id=<?php echo $id; ?>">
            <input type="text" name="name" placeholder="Enter Your Name" value="<?php echo $arr['name']; ?>" required>
            <input type="text" name="email" placeholder="Enter Your Email" value="<?php echo $arr['email']; ?>" required>
            <input type="text" name="age" placeholder="Enter Your Age" value="<?php echo $arr['age']; ?>" required>
            <input type="submit" name="btn" value="Update">
        </form>
        <a href="index.php" class="back-link">⬅ Back to List</a>
    </div>
</body>
</html>

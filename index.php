<?php
    include('connection.php');
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $name=$_REQUEST['name'];
        $email=$_REQUEST['email'];
        $age=$_REQUEST['age'];

        $query="INSERT INTO user VALUES('','$name','$email','$age')";
        if($con->query($query)==TRUE){
            echo "<div class='msg success'>✅ Data Inserted</div>";
        }else{
            echo "<div class='msg error'>❌ Something Went Wrong</div>";
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #444;
        }
        form {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        input[type="text"] {
            padding: 10px;
            width: 180px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
        }
        input[type="text"]:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 5px rgba(102,126,234,0.6);
        }
        input[type="submit"] {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #667eea;
            color: white;
        }
        table tr:hover {
            background: #f9f9f9;
        }
        a {
            text-decoration: none;
            color: #667eea;
            font-weight: bold;
            margin: 0 5px;
        }
        a:hover {
            color: #764ba2;
        }
        .msg {
            text-align: center;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .msg.success {
            background: #e6ffed;
            color: #2d9d48;
            border: 1px solid #2d9d48;
        }
        .msg.error {
            background: #ffe6e6;
            color: #d93025;
            border: 1px solid #d93025;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Registration</h2>
        <form method="post">
            <input type="text" name="name" placeholder="Enter Your Name" required>
            <input type="text" name="email" placeholder="Enter Your Email" required>
            <input type="text" name="age" placeholder="Enter Your Age" required>
            <input type="submit" name="btn" value="Register">
        </form>

        <table>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Action</th>
            </tr>
        <?php
            $data=$con->query("SELECT * FROM user");
            while($row=$data->fetch_assoc()){
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['age']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>">🗑️ Delete</a>
                </td>
            </tr>    
        <?php
            }
        ?>
        </table>
    </div>
</body>
</html>

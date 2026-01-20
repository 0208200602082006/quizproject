<?php
$con = mysqli_connect('localhost','root','','quiz_project');

if(!$con){
    die("Database not connected");
}

if(isset($_POST['click']))
{
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $img_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $folder   = "uploads/".$img_name;

    if(move_uploaded_file($tmp_name, $folder))
    {
        $qry = "INSERT INTO `sign up` (`username`,`email`,`password`,`profile_image`) 
                VALUES ('$username','$email','$password','$img_name')";

        $test = mysqli_query($con,$qry);

        if($test)
        {
            header("Location: login.php");
            exit();
        }else{
            echo "<p class='error'>Data not inserted</p>";
        }
    }
    else{
        echo "<p class='error'>Image upload failed</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signup-box{
            background: #fff;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .signup-box h1{
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .signup-box input{
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .signup-box button{
            width: 100%;
            padding: 10px;
            background: #667eea;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .signup-box button:hover{
            background: #5a67d8;
        }

        .signup-box a{
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #667eea;
            text-decoration: none;
        }

        .signup-box a:hover{
            text-decoration: underline;
        }

        .error{
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="signup-box">
    <h1>SIGNUP</h1>

    <form method="POST" enctype="multipart/form-data">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Profile Image</label>
        <input type="file" name="image" required>

        <button type="submit" name="click">Create Account</button>
    </form>

    <a href="login.php">Already have an account?</a>
</div>

</body>
</html>

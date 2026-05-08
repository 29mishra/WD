<!DOCTYPE html>
<html>
<head>
    <title>POST Method Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            width: 350px;
            margin: 80px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 0px 10px gray;
        }

        input {
            width: 90%;
            padding: 8px;
            margin: 10px 0;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        h2 {
            color: #333;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>User Form</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required><br>

        <input type="email" name="email" placeholder="Enter Email" required><br>

        <input type="submit" value="Submit">
    </form>

    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST")
        {
            $name = $_POST['name'];
            $email = $_POST['email'];

            echo "<h3>Entered Details</h3>";
            echo "Name: " . $name . "<br>";
            echo "Email: " . $email;
        }
    ?>

</div>

</body>
</html>
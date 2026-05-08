<!DOCTYPE html>
<html>
<head>
    <title>String Manipulation</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container{
            width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: white;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }

        input[type="text"]{
            width: 90%;
            padding: 10px;
            margin-top: 10px;
        }

        input[type="submit"]{
            padding: 10px 20px;
            margin-top: 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
        }

        h2{
            color: #333;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>String Manipulation Program</h2>

    <form method="post">
        Enter a String:
        <br>
        <input type="text" name="str" required>
        <br>
        <input type="submit" value="Process">
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $str = $_POST['str'];

        echo "<h3>Results</h3>";

        // String Length
        echo "Length of String: " . strlen($str) . "<br><br>";

        // Reverse String
        echo "Reversed String: " . strrev($str) . "<br><br>";

        // Substring
        echo "Substring (First 5 Characters): " . substr($str, 0, 5);
    }
    ?>

</div>

</body>
</html>
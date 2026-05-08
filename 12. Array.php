<!DOCTYPE html>
<html>
<head>
    <title>PHP Array Example</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container{
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
            text-align: center;
            width: 350px;
        }

        h2{
            color: darkblue;
        }

        ul{
            list-style-type: none;
            padding: 0;
        }

        li{
            background-color: #e6f0ff;
            margin: 8px 0;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Student Names Using Array</h2>

    <?php
        // Creating an array
        $students = array("Rahul", "Amit", "Sneha", "Priya", "Karan");

        echo "<ul>";

        // Displaying array values
        foreach($students as $name)
        {
            echo "<li>$name</li>";
        }

        echo "</ul>";
    ?>
</div>

</body>
</html>
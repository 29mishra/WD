<!DOCTYPE html>
<html>
<head>
    <title>Welcome Page</title>

    <style>
        body{
            margin:0;
            padding:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#f2f2f2;
            font-family:Arial, sans-serif;
        }

        .container{
            text-align:center;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            color:#0077cc;
        }

        p{
            font-size:18px;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Welcome to PHP</h1>

    <?php
        date_default_timezone_set("Asia/Kolkata");

        echo "<p><b>Current Date:</b> " . date("d-m-Y") . "</p>";
        echo "<p><b>Current Time:</b> " . date("h:i:s A") . "</p>";
    ?>
</div>

</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $year = $_POST['year'];
    $password = $_POST['password'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Analysis Result</title>
    <style>
        body {
            background: #0a0a0a;
            color: #00e5ff;
            font-family: "Courier New", monospace;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            border: 2px solid #00e5ff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px #00e5ff;
            width: 400px;
            background: rgba(0,0,0,0.8);
        }

        h2 {
            text-align: center;
            color: #00e5ff;
            text-shadow: 0 0 10px #00e5ff;
        }

        p {
            margin: 10px 0;
            font-size: 16px;
        }

        .label {
            color: #bf5af2;
        }

        .value {
            color: #00ff9f;
        }

        .btn {
            margin-top: 20px;
            display: block;
            width: 100%;
            padding: 10px;
            background: black;
            border: 1px solid #00e5ff;
            color: #00e5ff;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        .btn:hover {
            background: #00e5ff;
            color: black;
            box-shadow: 0 0 10px #00e5ff;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>⚡ ANALYSIS RECEIVED ⚡</h2>

    <p><span class="label">Name:</span> <span class="value"><?php echo $name; ?></span></p>
    <p><span class="label">Year:</span> <span class="value"><?php echo $year; ?></span></p>
    <p><span class="label">Password:</span> <span class="value"><?php echo $password; ?></span></p>
    <p><span class="label">Length:</span> <span class="value"><?php echo strlen($password); ?></span></p>
    <a href="#" class="btn" onclick="history.back()">⬅ Back to Analyzer</a>
    
</div>

</body>
</html>
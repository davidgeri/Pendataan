<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Status</title>
    <style>
        .message-box {
            max-width: 600px;
            margin: 100px auto;
            padding: 20px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border-radius: 5px;
        }
        .success {
            border: 2px solid green;
            color: green;
            background: #e8f5e9;
        }
        .error {
            border: 2px solid red;
            color: red;
            background: #ffebee;
        }
    </style>
</head>
<body>
    <div class="message-box {{ session('success') ? 'success' : 'error' }}">
        {{ session('success') ?? session('error') }}
    </div>
</body>
</html>

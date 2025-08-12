<!DOCTYPE html>
<html>
<head>
    <title>Teacher Login Info</title>
</head>
<body>
    <h2>Hello {{ $name }},</h2>

    <p>Welcome to our Sunrise Public School Teacher portal!</p>

    <p>Your login credentials are:</p>
    <ul>
        <li><strong>Email:</strong> {{ $email }}</li>
        <li><strong>Password:</strong> {{ $password }}</li>
    </ul>

    <p>Please keep them safe and don’t share with others.</p>

    <br>
   
</body>
</html>

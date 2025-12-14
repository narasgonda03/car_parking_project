<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login - CPM</title>
    <link rel="stylesheet" href="user_login.css">
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #2c3e50, #3498db);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Login Container */
.login-container {
    background-color: white;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    width: 350px;
    text-align: center;
}

.login-container h2 {
    margin-bottom: 25px;
    color: #2c3e50;
}

.login-container label {
    display: block;
    text-align: left;
    font-weight: bold;
    margin-bottom: 8px;
    color: #34495e;
}

.login-container input {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    transition: 0.3s;
}

.login-container input:focus {
    border-color: #3498db;
    outline: none;
}

.login-container button {
    width: 100%;
    padding: 12px;
    background-color: #3498db;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.login-container button:hover {
    background-color: #2980b9;
}
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2>
        <form action="process_user.php" method="POST">
    <label for="register_number">Registration Number</label>
    <input type="text" id="register_number" name="register_number" placeholder="Enter your registration number" required>
    <button type="submit">Proceed</button>
</form>

    </div>
</body>
</html>

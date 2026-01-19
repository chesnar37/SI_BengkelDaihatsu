<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login </title>
    <style>
       /* Reset CSS */
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #0b3d0b, #2e8b57); /* Warna hijau gelap ke terang */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-container {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
    width: 320px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.login-container:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 15px rgba(34, 139, 34, 0.3);
}

h2 {
    margin-bottom: 15px;
    font-size: 22px;
    color: #1f4f1f; /* Warna hijau gelap */
}

label {
    display: block;
    text-align: left;
    font-weight: bold;
    margin-top: 10px;
    font-size: 14px;
    color: #2e8b57; /* Hijau sedang */
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #2e8b57;
    border-radius: 5px;
    font-size: 14px;
    transition: all 0.3s ease;
}

input:focus {
    border-color: #228b22;
    box-shadow: 0px 0px 5px rgba(34, 139, 34, 0.5);
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: linear-gradient(90deg, #228b22, #2e8b57);
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s;
}

button:hover {
    background: linear-gradient(90deg, #1f4f1f, #228b22);
    transform: scale(1.05);
}

.register-link {
    display: inline-block;
    margin-top: 15px;
    font-size: 14px;
    color: #228b22;
    text-decoration: none;
    transition: color 0.3s ease;
}

.register-link:hover {
    color: #1f4f1f;
    text-decoration: underline;
}


    </style>
    <script>
        function redirectToDashboard(event) {
            event.preventDefault(); // Mencegah pengiriman form
            window.location.href = "dashboard.php"; // Pindah ke dashboard.php
        }
    </script>
</head>
<body>
    <div class="login-container">
        <h2>Login Admin</h2>
        <form onsubmit="redirectToDashboard(event)">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" >
            
            <label for="password">Password</label>
            <input type="password" id="password" name="password" >

            <button type="submit">Login</button>
        </form>
        <a href="dashboard.php" class="dashboard-link">Register</a>
    </div>
</body>
</html>

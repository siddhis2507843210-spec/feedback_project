<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

/* BODY */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    /* Soft Blue Gradient */
    background: linear-gradient(135deg, #667eea, #764ba2);
}

/* LOGIN CARD */
.login-box {
    width: 350px;
    padding: 30px;
    border-radius: 15px;

    background: rgba(255, 255, 255, 0.95);
    text-align: center;

    box-shadow: 0 10px 25px rgba(0,0,0,0.2);

    animation: fadeIn 0.8s ease-in-out;
}

/* TITLE */
.login-box h2 {
    margin-bottom: 5px;
    color: #333;
}

.login-box p {
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
}

/* INPUT BOX */
.input-box {
    display: flex;
    align-items: center;
    background: #f1f1f1;
    padding: 10px;
    border-radius: 10px;
    margin-top: 15px;
}

/* ICON */
.input-box i {
    margin-right: 10px;
    font-size: 18px;
    color: #555;
}

/* INPUT */
.input-box input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    font-size: 14px;
}

/* BUTTON */
button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    border: none;
    border-radius: 10px;

    background: #5a67d8;
    color: white;
    font-size: 16px;

    cursor: pointer;
    transition: 0.3s;
}

/* BUTTON HOVER */
button:hover {
    background: #434190;
    transform: scale(1.05);
}

/* ANIMATION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>
</head>

<body>

<div class="login-box">
    <h2>Admin Login</h2>
    <p>Student Feedback System</p>

    <!-- FORM -->
    <form method="post" action="login.php">

        <div class="input-box">
            <i>👤</i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-box">
            <i>🔒</i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Login</button>

    </form>
</div>

</body>
</html>
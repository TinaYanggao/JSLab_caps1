<?php
session_start();
$_SESSION['username'] = $_SESSION['username'] ?? 'Student';
$_SESSION['email'] = $_SESSION['email'] ?? 'student@jslab.com';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>JSLab | Game</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --bg:#FDFBF0;
    --primary:#465940;
    --secondary:#6b7b63;
    --accent:#a3b18a;
}

body{
    background:var(--bg);
    font-family:'Segoe UI',sans-serif;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    background:var(--primary);
    min-height:100vh;
    position:fixed;
    padding:20px;
}
.sidebar h4{
    color:var(--bg);
    text-align:center;
    font-weight:800;
}
.sidebar a{
    display:block;
    color:#eef2ec;
    padding:12px;
    border-radius:10px;
    text-decoration:none;
    margin-bottom:8px;
}
.sidebar a:hover,
.sidebar a.active{
    background:var(--accent);
    color:var(--primary);
}

/* MAIN */
.main{
    margin-left:250px;
    padding:25px;
}

/* TOP BAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.profile-btn{
    display:flex;
    align-items:center;
    gap:10px;
    cursor:pointer;
}
.profile-circle{
    width:42px;
    height:42px;
    border-radius:50%;
    background:var(--accent);
    color:var(--primary);
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

/* CARD */
.card{
    border:none;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* QUIZ STYLE */
.quiz-option{
    border:2px solid var(--accent);
    border-radius:15px;
    padding:15px;
    margin-bottom:15px;
    cursor:pointer;
    transition:.2s;
}
.quiz-option:hover{
    background:var(--accent);
    color:var(--primary);
}

.btn-main{
    background:var(--primary);
    color:var(--bg);
    border:none;
}
.btn-main:hover{
    background:#3b4c36;
}

/* SECTIONS */
.section{display:none;}
.section.active{display:block;}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>JSLab</h4>
    <hr style="color:#fff">
    <a href="#" class="active" onclick="showSection('home')">🏠 Home</a>
    <a href="#" onclick="showSection('lessons')">📘 Lessons</a>
    <a href="#" onclick="showSection('games')">🎮 Games</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<!-- TOP BAR -->
<div class="topbar">
    <h4 class="fw-bold text-success">Dashboard</h4>
    <div class="profile-btn" onclick="showSection('profile')">
        <div class="profile-circle">
            <?= strtoupper($_SESSION['username'][0]) ?>
        </div>
        <strong><?= $_SESSION['username'] ?></strong>
    </div>
</div>

<!-- HOME -->
<div id="home" class="section active">
    <div class="card p-4">
        <h5 class="fw-bold">Your Progress</h5>
        <div class="progress mb-2">
            <div class="progress-bar" style="width:45%;background:#465940;">45%</div>
        </div>
        <p class="text-muted">Lessons completed: 5 / 11</p>
    </div>
</div>

<!-- LESSONS -->
<div id="lessons" class="section">
    <div class="card p-4">
        <h4 class="fw-bold">JavaScript Basics</h4>
        <p>JavaScript is used to program the behavior of web pages.</p>

        <div class="bg-light p-3 rounded">
<pre>
let x = 5;
let y = 6;
console.log(x + y);
</pre>
        </div>
    </div>
</div>

<!-- GAMES MENU -->
<div id="games" class="section">
    <div class="card p-4">
        <h4 class="fw-bold">Games & Challenges</h4>
        <button class="btn btn-main mt-3" onclick="showSection('quiz')">
            Start Quiz
        </button>
    </div>
</div>

<!-- QUIZ (QUIZ.COM STYLE) -->
<div id="quiz" class="section">
    <button class="btn btn-sm btn-main mb-3" onclick="showSection('games')">← Back</button>

    <div class="card p-4">
        <small class="text-muted">Question 1 of 5</small>
        <h5 class="fw-bold mt-2">
            What keyword is used to declare a variable in JavaScript?
        </h5>

        <div class="quiz-option">var</div>
        <div class="quiz-option">int</div>
        <div class="quiz-option">string</div>
        <div class="quiz-option">declare</div>

        <button class="btn btn-main w-100 mt-3">Next</button>
    </div>
</div>

<!-- PROFILE (TOP BAR ONLY) -->
<div id="profile" class="section">
    <div class="card p-4">
        <h4 class="fw-bold">Profile Settings</h4>

        <div class="mb-3">
            <label>Username</label>
            <input class="form-control" value="<?= $_SESSION['username'] ?>">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input class="form-control" value="<?= $_SESSION['email'] ?>">
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" class="form-control">
        </div>

        <button class="btn btn-main">Save Changes</button>
    </div>
</div>

</div>

<script>
function showSection(id){
    document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
    document.getElementById(id).classList.add('active');

    document.querySelectorAll('.sidebar a').forEach(a=>a.classList.remove('active'));
}
</script>

</body>
</html>

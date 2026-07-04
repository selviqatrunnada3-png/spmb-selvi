<?php
session_start();

// Logout
if (isset($_GET['logout'])) {
    session_destroy();

    echo "<script>
            alert('Anda telah berhasil logout.');
            window.location.href='index.php';
          </script>";
    exit();
}

// Koneksi Database
$host = "localhost";
$username = "root";
$password = "";
$database = "db_aspmb";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Gagal : " . mysqli_connect_error());
}

// Proses Login
if (isset($_POST['login'])) {
    
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $data = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($data) > 0) {

        $_SESSION['email'] = $email;
        $_SESSION['status'] = "login";

        echo "<script>
                alert('Login Berhasil!');
                window.location.href='index.php';
              </script>";
        exit();

    } else {

        echo "<script>
                alert('Email atau Password Salah!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPMB Online</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
       <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    background:linear-gradient(
        -45deg,
        #0f0c29,
        #302b63,
        #24243e,
        #6a11cb,
        #2575fc
    );
    background-size:500% 500%;
    animation:bgMove 15s ease infinite;
    position:relative;
}

/* Background Glow */
body::before{
    content:"";
    position:absolute;
    width:500px;
    height:500px;
    background:#00f7ff;
    border-radius:50%;
    filter:blur(180px);
    top:-150px;
    left:-100px;
    opacity:.4;
    animation:float1 8s ease-in-out infinite;
}

body::after{
    content:"";
    position:absolute;
    width:500px;
    height:500px;
    background:#ff00ff;
    border-radius:50%;
    filter:blur(180px);
    bottom:-150px;
    right:-100px;
    opacity:.3;
    animation:float2 10s ease-in-out infinite;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

@keyframes float1{
    50%{transform:translateY(50px);}
}

@keyframes float2{
    50%{transform:translateY(-50px);}
}

.login-card,
.dashboard-card{
    position:relative;
    z-index:10;
    width:100%;
    max-width:500px;
    padding:40px;
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.15);
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(25px);
    -webkit-backdrop-filter:blur(25px);
    box-shadow:
        0 8px 32px rgba(0,0,0,0.3),
        inset 0 1px 1px rgba(255,255,255,0.2);
    color:white;
}

.login-card h2,
.dashboard-title{
    font-size:34px;
    font-weight:800;
    text-align:center;
    margin-bottom:20px;
    background:linear-gradient(
        90deg,
        #ffffff,
        #00f7ff,
        #ffffff
    );
    background-size:200% auto;
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    animation:textGlow 4s linear infinite;
}

@keyframes textGlow{
    to{
        background-position:200% center;
    }
}

.form-label{
    color:white;
    font-weight:500;
}

.form-control{
    background:rgba(255,255,255,0.12);
    border:none;
    border-radius:15px;
    color:white;
    padding:14px;
    transition:.4s;
}

.form-control:focus{
    background:rgba(255,255,255,0.18);
    color:white;
    box-shadow:
        0 0 15px rgba(0,247,255,.5),
        0 0 30px rgba(0,247,255,.3);
}

.form-control::placeholder{
    color:#d1d5db;
}

.btn-primary{
    width:100%;
    border:none;
    border-radius:15px;
    padding:14px;
    font-size:16px;
    font-weight:700;
    background:linear-gradient(
        45deg,
        #00f7ff,
        #0072ff,
        #6a11cb
    );
    background-size:300%;
    transition:.5s;
}

.btn-primary:hover{
    background-position:right center;
    transform:translateY(-4px);
    box-shadow:
        0 10px 30px rgba(0,114,255,.4);
}

.btn-danger{
    border:none;
    border-radius:15px;
    padding:12px 25px;
    font-weight:700;
    background:linear-gradient(
        45deg,
        #ff416c,
        #ff4b2b
    );
    transition:.4s;
}

.btn-danger:hover{
    transform:translateY(-4px);
    box-shadow:
        0 10px 25px rgba(255,75,43,.4);
}

.logo{
    width:120px;
    height:120px;
    border-radius:50%;
    display:block;
    margin:0 auto 20px;
    border:4px solid rgba(255,255,255,.4);
    padding:5px;
    animation:spinGlow 8s linear infinite;
}

@keyframes spinGlow{
    0%{
        transform:rotate(0deg);
        box-shadow:0 0 20px #00f7ff;
    }
    50%{
        box-shadow:0 0 40px #ff00ff;
    }
    100%{
        transform:rotate(360deg);
        box-shadow:0 0 20px #00f7ff;
    }
}

.alert-info{
    background:rgba(255,255,255,.12);
    border:none;
    color:white;
    border-radius:15px;
    padding:15px;
}

.text-muted{
    color:#dbeafe !important;
}

hr{
    border-color:rgba(255,255,255,.2);
}

.card{
    background:transparent !important;
}

@media(max-width:768px){
    .login-card,
    .dashboard-card{
        margin:20px;
        padding:30px;
    }

    .login-card h2,
    .dashboard-title{
        font-size:28px;
    }
}
</style>

    </style>
</head>
<body>

<?php if(isset($_SESSION['status']) && $_SESSION['status']=="login"){ ?>

    <!-- DASHBOARD -->

    <div class="container mt-5">
        <div class="card p-5 shadow-sm mx-auto text-center" style="max-width:600px;">
            <h2 class="fw-bold mb-3">Selamat Datang! 🎉</h2>

            <p class="text-muted">
                Kamu berhasil masuk menggunakan akun:
            </p>

            <div class="alert alert-info">
                <strong><?php echo $_SESSION['email']; ?></strong>
            </div>

            <hr>

            <a href="index.php?logout=1" class="btn btn-danger">
                Log Out dari Sistem
            </a>
        </div>
    </div>

<?php } else { ?>

    <!-- FORM LOGIN -->

    <div class="container">
        <div class="card login-card shadow p-4">

            <h2 class="text-center mb-4">Login SPMB</h2>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <button type="submit"
                        name="login"
                        class="btn btn-primary w-100">
                    Login
                </button>

            </form>

        </div>
    </div>

<?php } ?>

</body>
</html>
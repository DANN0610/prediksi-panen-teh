<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow">
<div class="card-header text-center">
<h4>Login Sistem</h4>
</div>
<div class="card-body">

<form method="POST" action="proses_login.php">
<input class="form-control mb-2" name="username" placeholder="Username" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button class="btn btn-primary w-100">Login</button>
</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>

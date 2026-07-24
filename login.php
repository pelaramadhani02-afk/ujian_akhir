<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login SIMBAS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">


<style>

*{
    font-family:'Poppins',sans-serif;
}


body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:

linear-gradient(
rgba(0,60,150,.75),
rgba(0,60,150,.75)
),

url("gedung.jpg");

background-size:cover;

background-position:center;

}



/* CARD LOGIN */

.login-card{

width:950px;

min-height:550px;

background:white;

border-radius:30px;

overflow:hidden;

box-shadow:0 20px 50px rgba(0,0,0,.3);

display:flex;

}



/* BAGIAN GEDUNG */

.left{

width:50%;

background:white;

padding:40px;

text-align:center;

display:flex;

flex-direction:column;

justify-content:center;

}


.left img{

width:100%;

height:280px;

object-fit:cover;

border-radius:25px;

box-shadow:0 10px 20px rgba(0,0,0,.2);

}


.left h2{

color:#2563eb;

font-weight:700;

margin-top:25px;

}



/* BAGIAN LOGIN */


.right{

width:50%;

background:

linear-gradient(
135deg,
#2563eb,
#60a5fa
);

color:white;

padding:50px;

display:flex;

align-items:center;

}


.logo{

width:110px;

height:110px;

object-fit:contain;

background:white;

padding:10px;

border-radius:50%;

box-shadow:0 10px 20px rgba(0,0,0,.2);

}



.form-control{

height:50px;

border-radius:15px;

}



.input-group-text{

border-radius:15px 0 0 15px;

}



.btn-login{

height:50px;

border-radius:15px;

font-weight:bold;

font-size:18px;

background:#ffc107;

border:none;

}



.btn-login:hover{

background:#ffb300;

transform:scale(1.03);

}



@media(max-width:800px){

.login-card{

width:90%;

display:block;

}


.left,.right{

width:100%;

}


}


</style>

</head>


<body>


<div class="login-card">


<!-- FOTO GEDUNG -->

<div class="left">


<img src="gedung.jpg">


<h2>
SMA Negeri 1 Ranah Pesisir
</h2>


<p>

Sistem Informasi Pendataan Minat dan Bakat Siswa

</p>


</div>




<!-- LOGIN -->


<div class="right">


<div class="w-100">


<center>


<img src="logo.jpg" class="logo">


<h1 class="mt-3 fw-bold">



</h1>


<p>

Silahkan Login Administrator

</p>


</center>



<form action="proses_login.php" method="POST">


<div class="mb-3">


<label>

Username

</label>


<div class="input-group">


<span class="input-group-text">

<i class="fa fa-user"></i>

</span>


<input 
type="text"
name="username"
class="form-control"
placeholder="Username"
required>


</div>

</div>




<div class="mb-3">


<label>

Password

</label>


<div class="input-group">


<span class="input-group-text">

<i class="fa fa-lock"></i>

</span>


<input 
type="password"
name="password"
id="password"
class="form-control"
placeholder="Password"
required>


<span class="input-group-text"
onclick="lihatPassword()"
style="cursor:pointer">

<i class="fa fa-eye"></i>

</span>


</div>


</div>




<button class="btn btn-login w-100">

<i class="fa fa-right-to-bracket"></i>

LOGIN

</button>


</form>


<br>


<center>

<small>

© 2026 

<br>

SMA Negeri 1 Ranah Pesisir

</small>

</center>


</div>


</div>


</div>




<script>


function lihatPassword(){

let pass=document.getElementById("password");


if(pass.type==="password"){

pass.type="text";

}

else{

pass.type="password";

}


}


</script>


</body>
</html>
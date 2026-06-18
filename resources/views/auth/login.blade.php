<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Rusun Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
--primary:#2f5cf6;
--primary-dark:#2148d8;
--bg:#f4f7ff;
--text:#0f172a;
--muted:#64748b;
}

html,body{
height:100%;
margin:0;
overflow:hidden;
font-family:"Segoe UI",system-ui,-apple-system,sans-serif;
background:linear-gradient(180deg,#f7f9ff 0%,#edf2ff 100%);
}

.login-page{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
padding:20px;
position:relative;
}

.login-page::before,
.login-page::after{
content:"";
position:absolute;
border-radius:50%;
background:rgba(47,92,246,.08);
animation:floatBlob 10s ease-in-out infinite;
}

.login-page::before{
width:240px;
height:240px;
top:50px;
left:60px;
}

.login-page::after{
width:300px;
height:300px;
bottom:40px;
right:80px;
animation-delay:1.5s;
}

@keyframes floatBlob{
0%,100%{transform:translateY(0)}
50%{transform:translateY(-12px)}
}

.login-shell{
width:100%;
max-width:1400px;
height:88vh;
display:grid;
grid-template-columns:1.1fr .9fr;
background:#fff;
border-radius:30px;
overflow:hidden;
box-shadow:0 30px 80px rgba(15,23,42,.12);
animation:fadeUp .8s ease;
}

@keyframes fadeUp{
from{opacity:0;transform:translateY(20px)}
to{opacity:1;transform:translateY(0)}
}

.left-panel{
padding:50px;
background:linear-gradient(135deg,#ffffff,#f3f6ff);
display:flex;
flex-direction:column;
justify-content:space-between;
}

.hero-title{
font-size:42px;
font-weight:800;
color:#1e293b;
line-height:1.1;
margin-bottom:16px;
}

.hero-title span{
background:linear-gradient(90deg,#2f5cf6,#5a78ff);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero-desc{
color:#64748b;
font-size:16px;
max-width:560px;
margin-bottom:20px;
}

.feature-list{
display:flex;
flex-wrap:wrap;
gap:10px;
margin-bottom:25px;
}

.feature-pill{
background:#fff;
border:1px solid #e6ecff;
border-radius:999px;
padding:8px 14px;
font-size:13px;
font-weight:600;
color:#334155;
box-shadow:0 8px 20px rgba(0,0,0,.04);
}

.building{
border-radius:20px;
overflow:hidden;
box-shadow:0 15px 40px rgba(0,0,0,.12);
}

.building img{
width:100%;
display:block;
object-fit:cover;
max-height:380px;
}

.right-panel{
display:flex;
align-items:center;
justify-content:center;
padding:40px;
background:#ffffff;
}

.login-card{
width:100%;
max-width:420px;
}

.logo-box{
width:100px;
height:100px;
border-radius:20px;
margin:auto;
margin-bottom:18px;
background:#fff;
display:flex;
align-items:center;
justify-content:center;
box-shadow:0 15px 40px rgba(0,0,0,.08);
animation:logoFloat 5s ease-in-out infinite;
}

.logo-box img{
max-width:70px;
}

@keyframes logoFloat{
0%,100%{transform:translateY(0)}
50%{transform:translateY(-5px)}
}

.login-title{
text-align:center;
font-weight:800;
font-size:26px;
margin-bottom:6px;
}

.login-subtitle{
text-align:center;
color:#64748b;
margin-bottom:24px;
font-size:14px;
}

.form-label{
font-weight:700;
margin-bottom:6px;
}

.form-control{
height:54px;
border-radius:14px;
border:1px solid #dce4ff;
font-size:15px;
}

.form-control:focus{
border-color:#4f6ef7;
box-shadow:0 0 0 3px rgba(79,110,247,.15);
}

.btn-login{
height:52px;
border-radius:14px;
font-weight:700;
background:linear-gradient(90deg,var(--primary),#5074ff);
border:none;
transition:.2s;
}

.btn-login:hover{
background:linear-gradient(90deg,var(--primary-dark),var(--primary));
transform:translateY(-1px);
}

.helper{
margin-top:14px;
font-size:12px;
color:#64748b;
text-align:center;
}

.footer-note{
text-align:center;
margin-top:10px;
font-size:11px;
color:#94a3b8;
}

@media(max-width:992px){

html,body{
overflow:auto;
}

.login-shell{
grid-template-columns:1fr;
height:auto;
}

.left-panel{
display:none;
}

}

</style>
</head>

<body>

<div class="login-page">

<div class="login-shell">

{{-- LEFT PANEL --}}
<div class="left-panel">

<div>
<h1 class="hero-title">
Sistem Rusun yang <span>Modern & Profesional</span>
</h1>

<div class="hero-desc">
Kelola unit, penghuni, tagihan sewa, token listrik, dan laporan operasional dalam satu sistem yang rapi dan terstruktur.
</div>

<div class="feature-list">
<div class="feature-pill">Inventory</div>
<div class="feature-pill">Billing</div>
<div class="feature-pill">Token Listrik</div>
<div class="feature-pill">Laporan</div>
<div class="feature-pill">Role System</div>
</div>
</div>

<div class="building">
<img src="{{ asset('assets/images/login-rusun.jpg') }}">
</div>

</div>

{{-- RIGHT PANEL --}}
<div class="right-panel">

<div class="login-card">

<div class="logo-box">
<img src="{{ asset('assets/images/logodepok.png') }}">
</div>

<div class="login-title">Selamat Datang</div>
<div class="login-subtitle">
Silakan login untuk mengakses sistem Rusun Management
</div>

@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0 ps-3">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
{{ session('error') }}
</div>
@endif

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('login.attempt') }}">
@csrf

<div class="mb-3">
<label class="form-label">Username</label>
<input
type="text"
name="email"
class="form-control"
value="{{ old('email') }}"
placeholder="Masukkan username"
required
autofocus
>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required
>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="remember" id="remember">
<label class="form-check-label" for="remember">
Remember me
</label>
</div>
</div>

<button class="btn btn-login text-white w-100">
Masuk ke Sistem
</button>

<div class="helper">
Default superadmin: <b>super@rusun.test</b> / <b>password123</b>
</div>

<div class="footer-note">
Rusun Management • Pemerintah Kota Depok
</div>

</form>

</div>

</div>

</div>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Donik Donuts</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:'DM Sans',sans-serif;-webkit-font-smoothing:antialiased}

.wrap{
    display:flex;
    height:100vh;
    overflow:hidden;
}

/* ── Kiri: panel krem ── */
.panel-left{
    width:38%;
    background:#fdf6e3;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:48px;
    position:relative;
    overflow:hidden;
}

.donut-illustration{
    position:relative;
    z-index:1;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* SVG donut illustration */
.donut-svg{
    width:260px;
    height:260px;
    filter: drop-shadow(0 12px 32px rgba(0,0,0,0.12));
}

/* ── Kanan: form ── */
.panel-right{
    flex:1;
    background:#ffffff;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    padding:48px 60px;
    position:relative;
}

.brand-top{
    position:absolute;
    top:28px;
    left:0; right:0;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:9px;
}

.brand-top .brand-ico{
    width:30px; height:30px;
}

.brand-top .brand-name{
    font-family:'Instrument Sans',sans-serif;
    font-weight:800;
    font-size:15px;
    color:#1a1a1a;
    letter-spacing:.5px;
    text-transform:uppercase;
}

.brand-top .brand-sub{
    font-size:10px;
    color:#888;
    text-transform:uppercase;
    letter-spacing:.8px;
    display:block;
    margin-top:-1px;
}

.form-box{
    width:100%;
    max-width:420px;
}

.form-box .welcome{
    text-align:center;
    margin-bottom:32px;
}

.form-box .welcome h2{
    font-family:'Instrument Sans',sans-serif;
    font-size:24px;
    font-weight:800;
    color:#1a1a1a;
    letter-spacing:-.3px;
    margin-bottom:6px;
}

.form-box .welcome p{
    font-size:14px;
    color:#666;
}

.field{
    margin-bottom:16px;
}

.field label{
    display:block;
    font-size:13px;
    font-weight:500;
    color:#555;
    margin-bottom:7px;
}

.inp-wrap{
    position:relative;
    display:flex;
    align-items:center;
}

.inp-wrap input{
    width:100%;
    height:46px;
    padding:0 44px 0 14px;
    border:1.5px solid #e0e0e0;
    border-radius:8px;
    font-size:14px;
    font-family:inherit;
    color:#1a1a1a;
    background:#fafafa;
    transition:border-color .15s, box-shadow .15s;
    outline:none;
}

.inp-wrap input::placeholder{
    color:#bbb;
}

.inp-wrap input:focus{
    border-color:#8b4513;
    box-shadow:0 0 0 3px rgba(139,69,19,.08);
    background:#fff;
}

.inp-wrap .eye-btn{
    position:absolute;
    right:12px;
    background:none;
    border:none;
    cursor:pointer;
    color:#aaa;
    font-size:15px;
    padding:4px;
    line-height:1;
    transition:color .15s;
}

.inp-wrap .eye-btn:hover{ color:#555; }

.extra-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:24px;
}

.remember-wrap{
    display:flex;
    align-items:center;
    gap:8px;
}

.remember-wrap input[type="checkbox"]{
    width:16px; height:16px;
    accent-color:#7a3b1e;
    cursor:pointer;
    border-radius:4px;
}

.remember-wrap label{
    font-size:13px;
    color:#555;
    cursor:pointer;
}

.btn-login{
    width:100%;
    height:48px;
    background:#8b3a1e;
    color:#fff;
    border:none;
    border-radius:8px;
    font-size:15px;
    font-weight:700;
    font-family:'Instrument Sans',sans-serif;
    cursor:pointer;
    transition:background .15s, transform .1s;
    letter-spacing:.5px;
    text-transform:uppercase;
}

.btn-login:hover{ background:#a0471e; }
.btn-login:active{ transform:scale(.98); }

.err-box{
    background:#fef2f2;
    border:1px solid #fecaca;
    border-radius:8px;
    padding:10px 14px;
    font-size:13px;
    color:#dc2626;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    gap:8px;
}

.footer-links{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-top:28px;
    padding-top:20px;
    border-top:1px solid #f0f0f0;
}

.footer-links a{
    font-size:12px;
    color:#888;
    text-decoration:none;
    transition:color .15s;
}

.footer-links a:hover{ color:#555; }

/* responsive */
@media(max-width:768px){
    .wrap{flex-direction:column}
    .panel-left{display:none}
    .panel-right{padding:80px 24px 32px}
    .form-box{max-width:100%}
}
@media(max-width:400px){
    .panel-right{padding:70px 16px 24px}
    .btn-login{font-size:14px;height:44px}
}
</style>
</head>
<body>
<div class="wrap">

    {{-- ── Panel Kiri: Ilustrasi Donut ── --}}
    <div class="panel-left">
        <div class="donut-illustration">
            {{-- Ilustrasi donut SVG dengan warna krem/coklat --}}
            <svg class="donut-svg" viewBox="0 0 260 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Shadow -->
                <ellipse cx="130" cy="230" rx="80" ry="14" fill="rgba(0,0,0,0.08)"/>

                <!-- Donut body (ring) - coklat -->
                <path d="M130 30 C190 30 240 80 240 130 C240 182 190 230 130 230 C70 230 20 182 20 130 C20 80 70 30 130 30 Z" fill="#5c2d0e"/>
                <!-- Hole in center -->
                <circle cx="130" cy="130" r="45" fill="#fdf6e3"/>

                <!-- Glazing (lapisan atas krem/vanilla) -->
                <path d="M130 42 C184 42 228 86 228 130 C228 174 184 218 130 218 C76 218 32 174 32 130 C32 86 76 42 130 42 Z" fill="#f0d9a0"/>
                <!-- Hole cutout for glaze -->
                <circle cx="130" cy="130" r="45" fill="#fdf6e3"/>

                <!-- Sprinkles pink -->
                <rect x="90" y="58" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(-25 90 58)"/>
                <rect x="155" y="62" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(15 155 62)"/>
                <rect x="185" y="95" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(-40 185 95)"/>
                <rect x="190" y="150" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(30 190 150)"/>
                <rect x="160" y="192" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(-15 160 192)"/>
                <rect x="105" y="202" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(20 105 202)"/>
                <rect x="58" y="175" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(-35 58 175)"/>
                <rect x="45" y="118" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(10 45 118)"/>
                <rect x="65" y="75" width="14" height="5" rx="2.5" fill="#e9748c" transform="rotate(40 65 75)"/>

                <!-- Sprinkles extra small dots -->
                <circle cx="118" cy="52" r="4" fill="#e9748c"/>
                <circle cx="170" cy="72" r="4" fill="#e9748c"/>
                <circle cx="207" cy="118" r="4" fill="#e9748c"/>
                <circle cx="200" cy="168" r="4" fill="#e9748c"/>
                <circle cx="140" cy="208" r="4" fill="#e9748c"/>
                <circle cx="82" cy="198" r="4" fill="#e9748c"/>
                <circle cx="45" cy="145" r="4" fill="#e9748c"/>
                <circle cx="52" cy="92" r="4" fill="#e9748c"/>

                <!-- Inner glaze highlight -->
                <path d="M108 68 Q130 55 155 65 Q160 85 148 90 Q130 82 112 88 Q98 82 108 68Z" fill="rgba(255,255,255,0.35)"/>
            </svg>
        </div>
    </div>

    {{-- ── Panel Kanan: Form Login ── --}}
    <div class="panel-right">

        {{-- Brand di atas --}}
        <div class="brand-top">
            <svg class="brand-ico" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="15" cy="15" r="15" fill="#5c2d0e"/>
                <circle cx="15" cy="15" r="12" fill="#f0d9a0"/>
                <circle cx="15" cy="15" r="6" fill="#5c2d0e"/>
                <circle cx="15" cy="15" r="3" fill="#f0d9a0"/>
                <circle cx="10" cy="9" r="1.5" fill="#e9748c"/>
                <circle cx="20" cy="8" r="1.5" fill="#e9748c"/>
                <circle cx="23" cy="16" r="1.5" fill="#e9748c"/>
            </svg>
            <div>
                <span class="brand-name">Donik Donuts</span>
                <span class="brand-sub">Sweets &amp; Treats</span>
            </div>
        </div>

        <div class="form-box">
            <div class="welcome">
                <h2>Selamat Datang di Donik Donuts</h2>
                <p>Silakan masuk ke akun Anda untuk melanjutkan</p>
            </div>

            @if($errors->any())
            <div class="err-box">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <div class="inp-wrap">
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="youremail@email.com"
                               required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="inp-wrap">
                        <input type="password" id="password" name="password"
                               placeholder="••••••••••••"
                               required>
                        <button type="button" class="eye-btn" onclick="togglePwd()">
                            <i class="bi bi-eye-slash" id="eyeIco"></i>
                        </button>
                    </div>
                </div>

                <div class="extra-row">
                    <div class="remember-wrap">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Ingat Password</label>
                    </div>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="footer-links">
                <a href="#">Hubungi Kami</a>
                <a href="#">Kebijakan Privasi</a>
            </div>
        </div>
    </div>

</div>

<script>
function togglePwd() {
    var inp = document.getElementById('password');
    var ico = document.getElementById('eyeIco');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.className = 'bi bi-eye';
    } else {
        inp.type = 'password';
        ico.className = 'bi bi-eye-slash';
    }
}
</script>
</body>
</html>

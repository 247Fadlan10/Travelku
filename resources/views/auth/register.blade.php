<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TravelKu Register</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    {{-- ICON --}}
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

    {{-- THREE JS --}}
    <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter',sans-serif;
        }

        body{
            overflow-x:hidden;
            overflow-y:auto;
            background:#020617;
        }

        /* THREE CANVAS */

        #bg{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            z-index:-2;
        }

        /* OVERLAY */

        .overlay{
            position:fixed;
            inset:0;

            background:
            radial-gradient(circle at top left,
            rgba(37,99,235,0.25),
            transparent 40%),

            radial-gradient(circle at bottom right,
            rgba(16,185,129,0.20),
            transparent 40%),

            rgba(2,6,23,0.65);

            backdrop-filter:blur(10px);
            z-index:-1;
        }

        /* MAIN */

        .main-wrapper{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px;
        }

        /* REGISTER CARD */

        .register-card{

            width:100%;
            max-width:520px;

            background:
            rgba(255,255,255,0.08);

            border:
            1px solid rgba(255,255,255,0.12);

            backdrop-filter:blur(24px);

            border-radius:32px;

            padding:45px;

            box-shadow:
            0 10px 40px rgba(0,0,0,0.45);

            position:relative;

            overflow:hidden;

        }

        .register-card::before{

            content:'';

            position:absolute;

            width:260px;
            height:260px;

            background:
            radial-gradient(circle,
            rgba(16,185,129,0.30),
            transparent 70%);

            top:-130px;
            right:-130px;

        }

        /* BRAND */

        .brand-icon{

            width:90px;
            height:90px;

            margin:auto;

            border-radius:28px;

            background:
            linear-gradient(135deg,#10b981,#059669);

            display:flex;
            justify-content:center;
            align-items:center;

            font-size:38px;

            color:white;

            margin-bottom:25px;

            box-shadow:
            0 10px 30px rgba(16,185,129,0.35);

        }

        .title{

            font-size:38px;

            font-weight:800;

            text-align:center;

            color:white;

            margin-bottom:10px;

            letter-spacing:-1px;

        }

        .subtitle{

            text-align:center;

            color:#94a3b8;

            margin-bottom:40px;

            font-size:15px;

        }

        /* INPUT */

        .form-label{
            color:#e2e8f0;
            margin-bottom:10px;
            font-weight:600;
        }

        .input-group{

            background:
            rgba(255,255,255,0.06);

            border:
            1px solid rgba(255,255,255,0.08);

            border-radius:18px;

            overflow:hidden;

            transition:0.3s;

        }

        .input-group:focus-within{

            border-color:#10b981;

            box-shadow:
            0 0 0 4px rgba(16,185,129,0.18);

        }

        .input-group-text{

            background:transparent;

            border:none;

            color:#94a3b8;

            padding-left:18px;

        }

        .form-control{

            background:transparent!important;

            border:none!important;

            color:white!important;

            padding:16px;

            box-shadow:none!important;

        }

        .form-control::placeholder{
            color:#64748b;
        }

        /* BUTTON */

        .btn-register{

            width:100%;

            border:none;

            padding:16px;

            border-radius:18px;

            font-weight:700;

            font-size:16px;

            color:white;

            background:
            linear-gradient(135deg,#10b981,#059669);

            transition:0.35s;

            margin-top:10px;

        }

        .btn-register:hover{

            transform:translateY(-2px);

            box-shadow:
            0 15px 30px rgba(16,185,129,0.35);

        }

        /* ALERT */

        .alert{

            border:none;

            border-radius:18px;

            background:
            rgba(239,68,68,0.12);

            color:#fecaca;

            backdrop-filter:blur(10px);

        }

        /* LINK */

        .bottom-link{

            margin-top:28px;

            text-align:center;

            color:#94a3b8;

        }

        .bottom-link a{

            color:#10b981;

            text-decoration:none;

            font-weight:600;

        }

        .bottom-link a:hover{
            color:white;
        }

        /* RESPONSIVE */

        @media(max-width:576px){

            .register-card{
                padding:30px;
            }

            .title{
                font-size:30px;
            }

        }

    </style>

</head>

<body>

    {{-- THREE BG --}}
    <canvas id="bg"></canvas>

    {{-- OVERLAY --}}
    <div class="overlay"></div>

    {{-- MAIN --}}
    <div class="main-wrapper">

        <div class="register-card">

            {{-- ICON --}}
            <div class="brand-icon">

                <i class="bi bi-person-plus-fill"></i>

            </div>

            {{-- TITLE --}}
            <h1 class="title">
                Create Account
            </h1>

            <p class="subtitle">
                Join TravelKu Futuristic Dashboard
            </p>

            {{-- ERROR --}}
            @if($errors->any())

                <div class="alert mb-4">

                    {{ $errors->first() }}

                </div>

            @endif

            {{-- FORM --}}
            <form method="POST"
            action="/register">

                @csrf

                {{-- NAME --}}
                <div class="mb-4">

                    <label class="form-label">
                        Full Name
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-person"></i>

                        </span>

                        <input type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter your full name">

                    </div>

                </div>

                {{-- EMAIL --}}
                <div class="mb-4">

                    <label class="form-label">
                        Email Address
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-envelope"></i>

                        </span>

                        <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email">

                    </div>

                </div>

                {{-- PASSWORD --}}
                <div class="mb-4">

                    <label class="form-label">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                        <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Create password">

                    </div>

                </div>

                {{-- CONFIRM --}}
                <div class="mb-4">

                    <label class="form-label">
                        Confirm Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-shield-lock"></i>

                        </span>

                        <input type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Confirm password">

                    </div>

                </div>

                {{-- BUTTON --}}
                <button class="btn-register">

                    <i class="bi bi-person-check-fill"></i>

                    Create Account

                </button>

            </form>

            {{-- LOGIN --}}
            <div class="bottom-link">

                Sudah punya akun?

                <a href="/login">
                    Login Sekarang
                </a>

            </div>

        </div>

    </div>

<script>

    /*
    |--------------------------------------------------------------------------
    | THREE JS BACKGROUND
    |--------------------------------------------------------------------------
    */

    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(
        75,
        window.innerWidth / window.innerHeight,
        0.1,
        1000
    );

    const renderer = new THREE.WebGLRenderer({
        canvas:document.getElementById('bg'),
        alpha:true
    });

    renderer.setSize(window.innerWidth, window.innerHeight);

    renderer.setPixelRatio(window.devicePixelRatio);

    camera.position.z = 30;

    /*
    |--------------------------------------------------------------------------
    | PARTICLES
    |--------------------------------------------------------------------------
    */

    const particlesGeometry = new THREE.BufferGeometry();

    const particlesCount = 2800;

    const posArray = new Float32Array(particlesCount * 3);

    for(let i = 0; i < particlesCount * 3; i++){

        posArray[i] = (Math.random() - 0.5) * 220;

    }

    particlesGeometry.setAttribute(
        'position',
        new THREE.BufferAttribute(posArray, 3)
    );

    const particlesMaterial = new THREE.PointsMaterial({

        size:0.18,
        color:'#10b981',

    });

    const particlesMesh = new THREE.Points(
        particlesGeometry,
        particlesMaterial
    );

    scene.add(particlesMesh);

    /*
    |--------------------------------------------------------------------------
    | ANIMATION
    |--------------------------------------------------------------------------
    */

    function animate(){

        requestAnimationFrame(animate);

        particlesMesh.rotation.y += 0.0007;

        particlesMesh.rotation.x += 0.0002;

        renderer.render(scene, camera);

    }

    animate();

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    window.addEventListener('resize', () => {

        camera.aspect = window.innerWidth / window.innerHeight;

        camera.updateProjectionMatrix();

        renderer.setSize(
            window.innerWidth,
            window.innerHeight
        );

    });

</script>

</body>
</html>
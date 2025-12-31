<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập quản trị</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            color: #fff;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;

            /* GIỮ NGUYÊN ẢNH BANNER */
            background-image: url('https://picture.dzogame.vn/Img/KimDongCenter1_pp_044.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            /* Hiệu ứng phủ thêm lớp mờ tối sang trọng */
            position: relative;
        }

        body::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.35);
            backdrop-filter: blur(5px);
            z-index: 0;
        }

        /* CARD GLASS DEEP BLUR */
        .glass-card-wrapper {
            position: relative;
            z-index: 5;

            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(35px);
            -webkit-backdrop-filter: blur(35px);

            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.25);

            box-shadow:
                0 0 25px rgba(255, 255, 255, 0.15),
                0 18px 40px rgba(0, 0, 0, 0.55),
                inset 0 0 25px rgba(255, 255, 255, 0.05);

            display: flex;
            width: 900px;
            max-width: 90%;
            min-height: 550px;
            overflow: hidden;

            animation: fadeCard 0.9s ease-out;
        }

        @keyframes fadeCard {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* LEFT BANNER */
        .welcome-banner {
            flex-basis: 50%;
            padding: 3.2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;

            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .welcome-banner .icon {
            font-size: 3.8rem;
            margin-bottom: 1.5rem;
            color: #fff;
            text-shadow: 0 0 10px rgba(255,255,255,0.5);
        }

        .welcome-banner h2 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 1rem;
            text-shadow: 0 3px 6px rgba(0,0,0,0.25);
        }

        .welcome-banner p {
            font-size: 1rem;
            color: #f0f0f0;
        }

        /* RIGHT FORM */
        .login-area {
            flex-basis: 50%;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-title {
            font-weight: 600;
            text-align: center;
            margin-bottom: 1.8rem;
            font-size: 1.7rem;
            text-shadow: 0 0 8px rgba(255,255,255,0.4);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 12px;
            padding: 0.85rem;
            color: #fff;
            transition: .3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #fff;
            box-shadow:
                0 0 12px rgba(255,255,255,0.6),
                inset 0 0 12px rgba(255,255,255,0.25);
            color: #fff;
        }

        /* BUTTON */
        .btn-primary {
            background: linear-gradient(135deg, #7f7bff, #5854ff, #3f3adf);
            background-size: 180%;
            border: none;
            border-radius: 12px;
            padding: 0.9rem;
            font-weight: 600;
            transition: .4s;
            color: #fff;
        }

        .btn-primary:hover {
            background-position: right;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(98, 84, 255, 0.6);
        }

        .alert {
            background: rgba(255, 80, 80, 0.8);
            border: 1px solid rgba(255, 0, 0, 0.7);
            border-radius: 12px;
            color: #fff;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .glass-card-wrapper {
                flex-direction: column;
            }
            .welcome-banner { display: none; }
            .login-area { border-left: none !important; }
        }
    </style>
</head>

<body>

<div class="glass-card-wrapper">

    <div class="welcome-banner">
        <div class="icon"><i class="bi bi-book-half"></i></div>
        <h2>Welcome back!</h2>
        <p>Hệ thống quản lý Nhà Sách Kim Đồng. Vui lòng đăng nhập để tiếp tục.</p>
    </div>

    <div class="login-area">
        <h3 class="login-title">Đăng nhập Quản trị</h3>

@error('email')
        <p class="">{{ $message }}</p>
        @enderror

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">📧 Email</label>
                <input type="email" class="form-control" name="email" placeholder="Nhập email..." required>
            </div>

            <div class="mb-3">
                <label class="form-label">🔑 Mật khẩu</label>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            </div>

            <button class="btn btn-primary w-100">Đăng nhập</button>
            <button class="btn btn-primary w-100"
        </form>

    </div>

</div>

</body>
</html>

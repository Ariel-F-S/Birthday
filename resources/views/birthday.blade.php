<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday {{ $recipient }}! 🎀</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --pink-100: #fff0f5;
            --pink-200: #ffe4ec;
            --pink-300: #ffb6c1;
            --pink-400: #ff85a2;
            --pink-500: #ff5c8a;
            --pink-600: #d63384;
            --text-main: #4a2535;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background: radial-gradient(circle at top left, #ffe4ec, #ffc2d4, #ffb3c6);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ==================== FULLSCREEN OVERLAYS ==================== */
        .fullscreen-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(145deg, #ff8fab 0%, #ffb3c6 50%, #ffc2d1 100%);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }

        .fullscreen-overlay.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        /* ==================== 1. PASSCODE BOX ==================== */
        .passcode-box {
            background: rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 2px solid rgba(255, 255, 255, 0.7);
            border-radius: 36px;
            padding: 2.2rem 1.8rem;
            width: 100%;
            max-width: 350px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(214, 51, 132, 0.25);
        }

        .lock-avatar {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center 20%;
            border: 3px solid white;
            margin-bottom: 0.75rem;
            box-shadow: 0 6px 15px rgba(214, 51, 132, 0.25);
        }

        .passcode-title {
            color: white;
            font-weight: 700;
            font-size: 1.4rem;
            text-shadow: 0 2px 6px rgba(214, 51, 132, 0.3);
        }

        .passcode-subtitle {
            color: rgba(255, 255, 255, 0.95);
            font-size: 0.88rem;
            margin-bottom: 1.25rem;
        }

        .pin-dots {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 0.75rem;
        }

        .pin-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2.5px solid white;
            background: transparent;
            transition: all 0.2s ease;
        }

        .pin-dot.filled {
            background: white;
            transform: scale(1.25);
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.9);
        }

        .pin-error {
            color: #fff;
            background: rgba(214, 51, 132, 0.75);
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 4px 12px;
            display: inline-block;
            margin-bottom: 1rem;
            min-height: 26px;
            visibility: hidden;
        }

        .pin-error.show {
            visibility: visible;
        }

        .keypad-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            justify-items: center;
        }

        .key-btn {
            width: 66px;
            height: 66px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.75);
            background: rgba(255, 255, 255, 0.3);
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
        }

        .key-btn:hover {
            background: rgba(255, 255, 255, 0.55);
            transform: scale(1.06);
        }

        .key-btn:active {
            background: white;
            color: var(--pink-600);
            transform: scale(0.94);
        }

        .key-btn.action-btn {
            font-size: 1.1rem;
            background: rgba(255, 255, 255, 0.18);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-10px); }
            40%, 80% { transform: translateX(10px); }
        }

        .shake {
            animation: shake 0.4s ease;
        }

        /* ==================== 2. BIRTHDAY CAKE & MAKE A WISH ==================== */
        .cake-box {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(15px);
            border: 3px solid white;
            border-radius: 36px;
            padding: 2.5rem 1.8rem;
            width: 100%;
            max-width: 420px;
            text-align: center;
            box-shadow: 0 22px 55px rgba(214, 51, 132, 0.28);
        }

        .cake-stage {
            position: relative;
            width: 240px;
            height: 220px;
            margin: 1.5rem auto 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            cursor: pointer;
        }

        .cake-plate {
            width: 230px;
            height: 16px;
            background: #fff;
            border-radius: 50px;
            box-shadow: 0 6px 15px rgba(214, 51, 132, 0.25);
            border: 2px solid #ffc2d1;
        }

        .cake-bottom {
            width: 190px;
            height: 68px;
            background: linear-gradient(180deg, #ff8fab 0%, #ff758f 100%);
            border-radius: 16px 16px 6px 6px;
            position: relative;
            box-shadow: inset 0 -8px 0 rgba(214, 51, 132, 0.15);
            overflow: hidden;
        }

        .cake-bottom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 22px;
            background: #fff0f5;
            border-radius: 0 0 20px 20px;
        }

        .cake-top {
            width: 135px;
            height: 56px;
            background: linear-gradient(180deg, #ffb3c6 0%, #ff8fab 100%);
            border-radius: 16px 16px 0 0;
            position: relative;
            overflow: hidden;
        }

        .cake-top::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 18px;
            background: #ffffff;
            border-radius: 0 0 18px 18px;
        }

        .candles-row {
            display: flex;
            gap: 22px;
            margin-bottom: -2px;
            z-index: 3;
        }

        .candle {
            width: 12px;
            height: 42px;
            background: repeating-linear-gradient(
                45deg,
                #ffffff,
                #ffffff 5px,
                #ff4d6d 5px,
                #ff4d6d 10px
            );
            border-radius: 4px 4px 0 0;
            position: relative;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .candle::before {
            content: '';
            position: absolute;
            top: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 6px;
            background: #4a2535;
        }

        .flame {
            position: absolute;
            top: -24px;
            left: 50%;
            transform: translateX(-50%);
            width: 14px;
            height: 20px;
            background: radial-gradient(circle at 50% 80%, #fff3b0, #ff9f1c 60%, #ff4d6d 100%);
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            box-shadow: 0 0 14px #ff9f1c, 0 0 24px #ffbe0b;
            animation: flicker 0.6s infinite alternate ease-in-out;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .flame.blown-out {
            opacity: 0;
            transform: translateX(-50%) scale(0);
        }

        .smoke {
            position: absolute;
            top: -26px;
            left: 50%;
            transform: translateX(-50%);
            width: 8px;
            height: 8px;
            background: rgba(160, 160, 160, 0.6);
            border-radius: 50%;
            opacity: 0;
            pointer-events: none;
        }

        .smoke.rise {
            animation: smokeRise 1.5s ease-out forwards;
        }

        @keyframes flicker {
            0% { transform: translateX(-50%) scale(1) rotate(-2deg); }
            100% { transform: translateX(-50%) scale(1.12) rotate(3deg); }
        }

        @keyframes smokeRise {
            0% { opacity: 0.8; transform: translate(-50%, 0) scale(1); }
            100% { opacity: 0; transform: translate(-30%, -35px) scale(2.5); }
        }

        /* ==================== 3. QUIZ CARD ==================== */
        .quiz-box {
            background: rgba(255, 255, 255, 0.94);
            border-radius: 32px;
            padding: 2.2rem 1.8rem;
            width: 100%;
            max-width: 430px;
            box-shadow: 0 20px 50px rgba(214, 51, 132, 0.28);
            border: 3px solid white;
        }

        .quiz-badge {
            background: linear-gradient(90deg, #ff758f, #ff4d6d);
            color: white;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 6px 16px;
            border-radius: 50px;
        }

        .quiz-option {
            width: 100%;
            text-align: left;
            background: #fff0f5;
            color: var(--text-main);
            border: 2px solid #ffc2d1;
            border-radius: 18px;
            padding: 14px 18px;
            margin-bottom: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .quiz-option:hover:not(:disabled) {
            background: #ff758f;
            color: white;
            border-color: #ff758f;
            transform: translateY(-2px);
        }

        .quiz-option.wrong {
            background: #ffe3e3;
            border-color: #ff6b6b;
            color: #c92a2a;
        }

        .quiz-option.correct {
            background: #d3f9d8;
            border-color: #40c057;
            color: #2b8a3e;
        }

        /* ==================== 4. MAIN CELEBRATION PAGE ==================== */
        .main-wrapper {
            max-width: 860px;
            margin: 0 auto;
            padding: 2.5rem 1rem 5.5rem;
            position: relative;
            z-index: 2;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(14px);
            border: 2px solid rgba(255, 255, 255, 0.95);
            border-radius: 32px;
            padding: 2.2rem 1.5rem;
            margin-bottom: 1.75rem;
            box-shadow: 0 14px 35px rgba(214, 51, 132, 0.14);
        }

        .script-title {
            font-family: 'Dancing Script', cursive;
            color: var(--pink-600);
            font-size: clamp(2.3rem, 7vw, 3.1rem);
            line-height: 1.2;
        }

        .hero-profile {
            width: 165px;
            height: 165px;
            object-fit: cover;
            object-position: center 20%;
            border-radius: 50%;
            border: 6px solid white;
            box-shadow: 0 10px 28px rgba(255, 92, 138, 0.4);
            animation: floatAvatar 3.5s ease-in-out infinite;
        }

        @keyframes floatAvatar {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .letter-paper {
            background: #fff9fb;
            border: 2px dashed #ff8fab;
            border-radius: 22px;
            padding: 1.5rem;
        }

        .btn-pink-glow {
            background: linear-gradient(135deg, #ff758f, #ff4d6d);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(255, 77, 109, 0.35);
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .btn-pink-glow:hover {
            color: white;
            transform: translateY(-3px) scale(1.03);
        }

        /* Polaroid Gallery (Mobile & Desktop Responsive) */
        .polaroid-card {
            background: white;
            padding: 12px 12px 22px;
            border-radius: 18px;
            box-shadow: 0 8px 22px rgba(214, 51, 132, 0.15);
            transition: transform 0.3s ease;
            max-width: 310px;
            margin: 0 auto;
        }

        .polaroid-col:nth-child(1) .polaroid-card { transform: rotate(-1.5deg); }
        .polaroid-col:nth-child(2) .polaroid-card { transform: rotate(1.5deg); }
        .polaroid-col:nth-child(3) .polaroid-card { transform: rotate(-1deg); }

        .polaroid-card:hover {
            transform: rotate(0deg) scale(1.03) !important;
            z-index: 5;
        }

        .polaroid-img {
            width: 100%;
            height: auto;
            aspect-ratio: 3 / 4;
            object-fit: cover;
            object-position: center 20%;
            border-radius: 12px;
            display: block;
        }

        /* Music Floating Pill */
        .music-pill {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #ff758f, #d63384);
            color: white;
            border: 3px solid white;
            border-radius: 50px;
            padding: 10px 18px;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 8px 24px rgba(214, 51, 132, 0.4);
            cursor: pointer;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .spin-icon {
            animation: spinDisc 3.5s linear infinite;
        }

        @keyframes spinDisc {
            100% { transform: rotate(360deg); }
        }

        .floating-item {
            position: fixed;
            color: #ff5c8a;
            pointer-events: none;
            z-index: 1;
            animation: floatUp 5.5s linear forwards;
        }

        @keyframes floatUp {
            0% { transform: translateY(105vh) rotate(0deg); opacity: 0.9; }
            100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
        }
    </style>
</head>
<body>

    <!-- Background Audio -->
    <audio id="bg-music" loop>
        <source src="{{ asset('music/birthday.mp3') }}" type="audio/mpeg">
    </audio>

    <!-- Floating Music Button -->
    <button id="music-toggle" class="music-pill" type="button">
        <i id="music-icon" class="fas fa-compact-disc"></i>
        <span id="music-label">Play Music</span>
    </button>

    <!-- 1. PASSCODE LOCK SCREEN (PIN: 1012) -->
    <div id="opening-screen" class="fullscreen-overlay">
        <div class="passcode-box">
            <img src="{{ asset('images/armelle.jpeg') }}" alt="{{ $recipient }}" class="lock-avatar" onerror="this.style.display='none'">
            <div class="passcode-title">Hi, {{ $recipient }}! 🎀</div>
            <div class="passcode-subtitle">Enter Passcode (Tanggal & Bulan Ultah)</div>

            <div id="pin-dots" class="pin-dots">
                <span class="pin-dot"></span>
                <span class="pin-dot"></span>
                <span class="pin-dot"></span>
                <span class="pin-dot"></span>
            </div>

            <div id="pin-error" class="pin-error">PIN salah, coba lagi!</div>

            <div class="keypad-grid">
                <button type="button" class="key-btn" data-num="1">1</button>
                <button type="button" class="key-btn" data-num="2">2</button>
                <button type="button" class="key-btn" data-num="3">3</button>
                <button type="button" class="key-btn" data-num="4">4</button>
                <button type="button" class="key-btn" data-num="5">5</button>
                <button type="button" class="key-btn" data-num="6">6</button>
                <button type="button" class="key-btn" data-num="7">7</button>
                <button type="button" class="key-btn" data-num="8">8</button>
                <button type="button" class="key-btn" data-num="9">9</button>
                <button type="button" class="key-btn action-btn" id="pin-clear" title="Reset"><i class="fas fa-rotate-left"></i></button>
                <button type="button" class="key-btn" data-num="0">0</button>
                <button type="button" class="key-btn action-btn" id="pin-del" title="Hapus"><i class="fas fa-delete-left"></i></button>
            </div>
        </div>
    </div>

    <!-- 2. BIRTHDAY CAKE & MAKE A WISH SCREEN -->
    <div id="cake-screen" class="fullscreen-overlay hidden">
        <div class="cake-box">
            <span class="quiz-badge">Make a Wish ✨</span>
            <h4 class="fw-bold mt-3 mb-1" style="color: #d63384;">Happy 19th Birthday, {{ $recipient }}!</h4>
            <p id="cake-instruction" class="text-muted small mb-2">
                Pejamkan mata, ucapkan harapanmu dalam hati, lalu tiup lilinnya!
            </p>

            <!-- Kue Ulang Tahun Pink 2 Tingkat -->
            <div id="cake-stage" class="cake-stage" title="Klik untuk meniup lilin">
                <div class="candles-row">
                    <div class="candle">
                        <div class="flame"></div>
                        <div class="smoke"></div>
                    </div>
                    <div class="candle">
                        <div class="flame"></div>
                        <div class="smoke"></div>
                    </div>
                    <div class="candle">
                        <div class="flame"></div>
                        <div class="smoke"></div>
                    </div>
                </div>
                <div class="cake-top"></div>
                <div class="cake-bottom"></div>
                <div class="cake-plate"></div>
            </div>

            <button id="blow-candle-btn" type="button" class="btn-pink-glow mt-3">
                <i class="fas fa-wind me-2"></i> Tiup Lilin & Make a Wish!
            </button>
        </div>
    </div>

    <!-- 3. INTERACTIVE QUIZ SCREEN -->
    <div id="quiz-screen" class="fullscreen-overlay hidden">
        <div class="quiz-box">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="quiz-badge">Question <span id="quiz-step">1</span> of 3</span>
                <span class="fs-4">🎀✨</span>
            </div>

            <h5 id="quiz-question" class="fw-bold mb-4" style="color: #d63384;">
                1. Berapa usia kamu sekarang?
            </h5>

            <div id="quiz-options"></div>

            <div id="quiz-feedback" class="text-center small fw-bold mt-2" style="color: #d63384; min-height: 22px;"></div>
        </div>
    </div>

    <!-- 4. MAIN CELEBRATION CONTENT -->
    <div class="main-wrapper">
        
        <!-- Hero Card -->
        <div class="glass-card text-center">
            <img src="{{ asset('images/armelle.jpeg') }}" alt="{{ $recipient }}" class="hero-profile mb-3">
            <div>
                <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: #ffe4ec; color: #d63384;">
                    🎉 10 Desember • Level 19 Unlocked
                </span>
            </div>
            <h1 class="script-title mb-2">Happy Birthday, {{ $recipient }}!</h1>
            <p class="text-muted mb-0">Wishing you a day full of pink vibes, good laughs, and unforgettable moments ✨</p>
        </div>

        <!-- Wishes Letter Card -->
        <div class="glass-card">
            <h4 class="fw-bold mb-3" style="color: #d63384;">
                <i class="fas fa-envelope-open-text me-2"></i> Special Note For You
            </h4>
            <div class="letter-paper mb-4">
                <p id="typewriter-text" class="fs-5 lh-lg mb-0" style="min-height: 110px;"
                   data-text="Selamat ulang tahun yang ke-19, {{ $recipient }}! Terima kasih udah jadi temen yang asik dan selalu bawa energi positif. Semoga di umur yang baru ini semua rencana dan target lo tercapai, dilancarin rezekinya, sehat selalu, dan makin banyak momen seru bareng. Ingattt kamu itu sedang berkembang, jangan merasa dirimu terus tertinggal yaaaaa, semangat calon Nurse......!!! Jangan lupa traktirannya ya! 🎂🎀✨">
                </p>
            </div>
            <div class="text-center">
                <button id="wish-btn" type="button" class="btn-pink-glow">
                    <i class="fas fa-wand-magic-sparkles me-2"></i> Tap for More Confetti!
                </button>
            </div>
        </div>

        <!-- Polaroid Photo Gallery -->
        <div class="glass-card">
            <h4 class="fw-bold text-center mb-4" style="color: #d63384;">
                <i class="fas fa-camera-retro me-2"></i> Random Moments
            </h4>
            <div class="row g-4 px-2">
                <div class="col-md-4 polaroid-col">
                    <div class="polaroid-card text-center">
                        <img src="{{ asset('images/photo2.jpeg') }}" alt="Moment 1" class="polaroid-img mb-2">
                        <small class="fw-bold text-muted">Moment #1 🌸<br> Moment kamu lagi ditempa di SMK dan lagi sibuk kegiatan organisasi</small>
                    </div>
                </div>
                <div class="col-md-4 polaroid-col">
                    <div class="polaroid-card text-center">
                        <img src="{{ asset('images/photo1.jpeg') }}" alt="Moment 2" class="polaroid-img mb-2">
                        <small class="fw-bold text-muted">Moment #2 🎀<br> Moment kamu mau melanjutkan ke jenjang berikutnya</small>
                    </div>
                </div>
                <div class="col-md-4 polaroid-col">
                    <div class="polaroid-card text-center">
                        <img src="{{ asset('images/photo3.jpeg') }}" alt="Moment 3" class="polaroid-img mb-2">
                        <small class="fw-bold text-muted">Moment #3 ✨ <br> Moment kamu udah nyaman dan berhasil memasuki dunia perkuliahan</small>
                    </div>
                </div>
            </div>
        </div>

        <footer class="text-center fw-semibold" style="color: #d63384;">
            Cheers to 19, {{ $recipient }}! 🥂🎀
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const CORRECT_PIN = '1012';
            let enteredPin = '';

            const quizData = [
                {
                    question: '1. Berapa usia kamu sekarang?',
                    options: [
                        { text: '17 tahun selamanya', correct: false, msg: 'Halu terus, jawab yang bener!' },
                        { text: '19', correct: true },
                        { text: '25 tahun', correct: false, msg: 'Kejauhan woy!' },
                        { text: 'Rahasia negara', correct: false, msg: 'Nggak usah ditutup-tutupin!' }
                    ]
                },
                {
                    question: '2. Siapa orang yang paling kamu sayang?',
                    options: [
                        { text: 'Artis Korea', correct: false, msg: 'Sadarr, mereka nggak kenal lo!' },
                        { text: 'Yang bikin web ini', correct: false, msg: 'Bukan, salah pencet tuh!' },
                        { text: 'Mama dan Papa', correct: true },
                        { text: 'Saldo ATM', correct: false, msg: 'Itu mah kebutuhan, coba lagi!' }
                    ]
                },
                {
                    question: '3. Siapa yang paling kamu rindukan?',
                    options: [
                        { text: 'Masa kecil tanpa tugas', correct: false, msg: 'Valid sih, tapi bukan itu jawabannya!' },
                        { text: 'Kipli', correct: true },
                        { text: 'Libur panjang', correct: false, msg: 'Salah, fokus ke opsi lain!' },
                        { text: 'Kang paket', correct: false, msg: 'Bukan itu juga!' }
                    ]
                }
            ];

            let currentQuizIndex = 0;
            let candlesBlown = false;

            // Screen Elements
            const openingScreen = document.getElementById('opening-screen');
            const cakeScreen = document.getElementById('cake-screen');
            const quizScreen = document.getElementById('quiz-screen');

            // PIN Elements
            const pinDotsContainer = document.getElementById('pin-dots');
            const dots = document.querySelectorAll('.pin-dot');
            const pinError = document.getElementById('pin-error');
            const numButtons = document.querySelectorAll('.key-btn[data-num]');
            const clearBtn = document.getElementById('pin-clear');
            const delBtn = document.getElementById('pin-del');

            // Cake Elements
            const cakeStage = document.getElementById('cake-stage');
            const blowCandleBtn = document.getElementById('blow-candle-btn');
            const cakeInstruction = document.getElementById('cake-instruction');
            const flames = document.querySelectorAll('.flame');
            const smokes = document.querySelectorAll('.smoke');

            // Quiz Elements
            const quizStep = document.getElementById('quiz-step');
            const quizQuestion = document.getElementById('quiz-question');
            const quizOptions = document.getElementById('quiz-options');
            const quizFeedback = document.getElementById('quiz-feedback');

            // Audio Elements
            const bgMusic = document.getElementById('bg-music');
            const musicToggle = document.getElementById('music-toggle');
            const musicIcon = document.getElementById('music-icon');
            const musicLabel = document.getElementById('music-label');
            let isPlaying = false;

            function updateDots() {
                dots.forEach((dot, idx) => {
                    dot.classList.toggle('filled', idx < enteredPin.length);
                });
            }

            function showPinError(text) {
                pinError.textContent = text;
                pinError.classList.add('show');
            }

            function hidePinError() {
                pinError.classList.remove('show');
            }

            // STEP 1: Cek PIN -> Lanjut ke Birthday Cake
            function checkPin() {
                if (enteredPin === CORRECT_PIN) {
                    hidePinError();
                    playMusic();
                    openingScreen.classList.add('hidden');
                    cakeScreen.classList.remove('hidden');
                } else {
                    showPinError('PIN salah! Hint: Tanggal & bulan ultah (1012)');
                    pinDotsContainer.classList.add('shake');
                    setTimeout(() => {
                        pinDotsContainer.classList.remove('shake');
                        enteredPin = '';
                        updateDots();
                    }, 450);
                }
            }

            // STEP 2: Tiup Lilin & Make a Wish -> Lanjut ke Quiz
            function blowCandles() {
                if (candlesBlown) return;
                candlesBlown = true;

                flames.forEach(flame => flame.classList.add('blown-out'));
                smokes.forEach(smoke => smoke.classList.add('rise'));

                blowCandleBtn.disabled = true;
                blowCandleBtn.innerHTML = '<i class="fas fa-sparkles me-2"></i> Yeay! Wish terkabul ✨';
                cakeInstruction.textContent = 'Semoga semua harapan baikmu di usia 19 tahun ini terwujud!';

                launchPinkConfetti();

                setTimeout(() => {
                    cakeScreen.classList.add('hidden');
                    quizScreen.classList.remove('hidden');
                    renderQuiz();
                }, 1800);
            }

            blowCandleBtn.addEventListener('click', blowCandles);
            cakeStage.addEventListener('click', blowCandles);

            // STEP 3: Quiz 3 Pertanyaan -> Lanjut ke Halaman Ucapan Utama
            function renderQuiz() {
                const current = quizData[currentQuizIndex];
                quizStep.textContent = currentQuizIndex + 1;
                quizQuestion.textContent = current.question;
                quizFeedback.textContent = '';
                quizOptions.innerHTML = '';

                current.options.forEach(opt => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'quiz-option';
                    btn.innerHTML = `<span>${opt.text}</span>`;

                    btn.addEventListener('click', () => {
                        quizOptions.querySelectorAll('.quiz-option').forEach(b => b.classList.remove('wrong'));

                        if (opt.correct) {
                            btn.classList.add('correct');
                            btn.innerHTML = `<span>${opt.text}</span> <i class="fas fa-check-circle"></i>`;
                            quizFeedback.textContent = 'Bener banget! ✨';
                            quizOptions.querySelectorAll('.quiz-option').forEach(b => b.disabled = true);

                            setTimeout(() => {
                                currentQuizIndex++;
                                if (currentQuizIndex < quizData.length) {
                                    renderQuiz();
                                } else {
                                    quizScreen.classList.add('hidden');
                                    unlockCelebration();
                                }
                            }, 600);
                        } else {
                            btn.classList.add('wrong');
                            quizFeedback.textContent = opt.msg || 'Salah, coba lagi!';
                        }
                    });

                    quizOptions.appendChild(btn);
                });
            }

            // STEP 4: Halaman Utama
            function unlockCelebration() {
                launchPinkConfetti();
                startTypewriter();
                setInterval(createFloatingParticle, 650);
            }

            function playMusic() {
                bgMusic.play().then(() => {
                    isPlaying = true;
                    musicIcon.classList.add('spin-icon');
                    musicLabel.textContent = 'Playing';
                }).catch(() => {});
            }

            numButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    if (enteredPin.length < 4) {
                        enteredPin += btn.getAttribute('data-num');
                        updateDots();
                        hidePinError();
                        if (enteredPin.length === 4) setTimeout(checkPin, 200);
                    }
                });
            });

            delBtn.addEventListener('click', () => {
                enteredPin = enteredPin.slice(0, -1);
                updateDots();
                hidePinError();
            });

            clearBtn.addEventListener('click', () => {
                enteredPin = '';
                updateDots();
                hidePinError();
            });

            document.addEventListener('keydown', (e) => {
                if (openingScreen.classList.contains('hidden')) return;
                if (e.key >= '0' && e.key <= '9' && enteredPin.length < 4) {
                    enteredPin += e.key;
                    updateDots();
                    hidePinError();
                    if (enteredPin.length === 4) setTimeout(checkPin, 200);
                } else if (e.key === 'Backspace') {
                    enteredPin = enteredPin.slice(0, -1);
                    updateDots();
                }
            });

            function launchPinkConfetti() {
                if (typeof confetti === 'function') {
                    confetti({
                        particleCount: 130,
                        spread: 90,
                        origin: { y: 0.6 },
                        colors: ['#ff4d6d', '#ff758f', '#ffb3c1', '#ffffff', '#ffd166']
                    });
                }
            }

            musicToggle.addEventListener('click', () => {
                if (isPlaying) {
                    bgMusic.pause();
                    musicIcon.classList.remove('spin-icon');
                    musicLabel.textContent = 'Paused';
                } else {
                    playMusic();
                }
                isPlaying = !isPlaying;
            });

            const wishBtn = document.getElementById('wish-btn');
            if (wishBtn) wishBtn.addEventListener('click', launchPinkConfetti);

            function startTypewriter() {
                const textElement = document.getElementById('typewriter-text');
                const message = textElement.getAttribute('data-text');
                textElement.innerHTML = '';
                let i = 0;
                function type() {
                    if (i < message.length) {
                        textElement.innerHTML += message.charAt(i);
                        i++;
                        setTimeout(type, 35);
                    }
                }
                type();
            }

            function createFloatingParticle() {
                const icons = ['fa-star', 'fa-gift', 'fa-crown', 'fa-sparkles', 'fa-cake-candles'];
                const randomIcon = icons[Math.floor(Math.random() * icons.length)];
                const el = document.createElement('div');
                el.classList.add('floating-item');
                el.innerHTML = `<i class="fas ${randomIcon}"></i>`;
                el.style.left = Math.random() * 100 + 'vw';
                el.style.fontSize = (Math.random() * 14 + 14) + 'px';
                document.body.appendChild(el);
                setTimeout(() => el.remove(), 5500);
            }
        });
    </script>
</body>
</html>
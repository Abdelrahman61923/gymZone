@extends('layouts.home')

@section('title', 'المدربين')

@push('styles')
    <style>
        :root {
            --bg-primary: #0a0a0a;
            --bg-secondary: #0f0f0f;
            --bg-tertiary: #1a1a1a;
            --bg-card: #1a1a1a;
            --text-primary: #fff;
            --text-secondary: #ccc;
            --text-muted: #aaa;
            --accent-color: #ff8c00;
            --accent-hover: #ff6b00;
            --navbar-bg: rgba(0, 0, 0, 0.9);
            --navbar-scrolled: rgba(0, 0, 0, 0.95);
        }

        [data-theme="light"] {
            --bg-primary: #f5f5f5;
            --bg-secondary: #ffffff;
            --bg-tertiary: #e8e8e8;
            --bg-card: #ffffff;
            --text-primary: #1a1a1a;
            --text-secondary: #333;
            --text-muted: #666;
            --accent-color: #ff8c00;
            --accent-hover: #ff6b00;
            --navbar-bg: rgba(255, 255, 255, 0.95);
            --navbar-scrolled: rgba(255, 255, 255, 0.98);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background: var(--bg-primary);
            color: var(--text-primary);
            transition: background 0.3s ease, color 0.3s ease;
            padding-top: 80px;
        }

        .navbar {
            background: var(--navbar-bg) !important;
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 20px rgba(255, 140, 0, 0.1);
        }

        .navbar.scrolled {
            background: var(--navbar-scrolled) !important;
            padding: 0.5rem 0;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent-color) !important;
            text-shadow: 0 0 10px rgba(255, 140, 0, 0.5);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 10px rgba(255, 140, 0, 0.5);
            }

            to {
                text-shadow: 0 0 20px rgba(255, 140, 0, 0.8), 0 0 30px rgba(255, 140, 0, 0.5);
            }
        }

        .nav-link {
            color: var(--text-primary) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            right: 0;
            width: 0;
            height: 2px;
            background: var(--accent-color);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link:hover {
            color: var(--accent-color) !important;
            transform: translateY(-2px);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            border: none;
            padding: 0.6rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-right: 1rem;
            margin-left: 1rem;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, var(--accent-hover) 0%, var(--accent-color) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.5);
            color: #fff;
        }

        .theme-toggle {
            background: transparent;
            border: 2px solid var(--accent-color);
            color: var(--accent-color);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .theme-toggle:hover {
            background: var(--accent-color);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
        }

        .hero-section {
            padding: 100px 0 60px;
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-tertiary) 100%);
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            color: var(--accent-color);
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .hero-section p {
            font-size: 1.3rem;
            color: var(--text-secondary);
            max-width: 700px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
            padding-top: 60px;
        }

        .section-title h2 {
            font-size: 2.8rem;
            color: var(--accent-color);
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            right: 50%;
            transform: translateX(50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--accent-color), transparent);
        }

        .trainer-card {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-tertiary) 100%);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.4s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            height: 100%;
            margin-bottom: 30px;
        }

        .trainer-card:hover {
            transform: translateY(-15px);
            border-color: var(--accent-color);
            box-shadow: 0 20px 50px rgba(255, 140, 0, 0.3);
        }

        .trainer-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            color: #fff;
            border: 5px solid var(--bg-card);
            box-shadow: 0 10px 30px rgba(255, 140, 0, 0.3);
        }

        .trainer-card h3 {
            color: var(--text-primary);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .trainer-specialty {
            color: var(--accent-color);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .trainer-card p {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .trainer-experience {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            text-align: right;
        }

        .trainer-experience li {
            color: var(--text-secondary);
            padding: 8px 0;
            font-size: 0.95rem;
        }

        .trainer-experience li i {
            color: var(--accent-color);
            margin-left: 10px;
        }

        .trainer-social {
            margin-top: 20px;
        }

        .trainer-social a {
            color: var(--accent-color);
            font-size: 1.5rem;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .trainer-social a:hover {
            color: var(--text-primary);
            transform: translateY(-5px) scale(1.2);
        }

        .btn-trainer {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        .btn-trainer:hover {
            background: linear-gradient(135deg, var(--accent-hover) 0%, var(--accent-color) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.5);
            color: #fff;
        }

        .footer {
            background: var(--bg-primary);
            padding: 40px 0;
            text-align: center;
            color: var(--text-muted);
            transition: background 0.3s ease, color 0.3s ease;
            margin-top: 80px;
        }

        .footer .social-icons {
            margin-top: 20px;
        }

        .footer .social-icons a {
            color: var(--accent-color);
            font-size: 1.5rem;
            margin: 0 15px;
            transition: all 0.3s ease;
        }

        .footer .social-icons a:hover {
            color: var(--text-primary);
            transform: translateY(-5px) scale(1.2);
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .trainer-image {
                width: 150px;
                height: 150px;
                font-size: 4rem;
            }
        }
    </style>
@endpush

@section('contect')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="fade-in">فريق المدربين 🧍</h1>
            <p class="fade-in">مدربون محترفون ومعتمدون جاهزون لمساعدتك في تحقيق أهدافك</p>
        </div>
    </section>

    <!-- Trainers Section -->
    <section class="why-choose-section">
        <div class="container">
            <div class="section-title fade-in">
                <h2>مدربونا المحترفون</h2>
                <p>فريق من الخبراء في مجال اللياقة البدنية والتغذية</p>
            </div>
            <div class="row g-4">
                @foreach ($trainers as $trainer)
                    <div class="col-md-4">
                        <div class="trainer-card fade-in">
                            <div class="trainer-image">
                                <i class="fas fa-user"></i>
                            </div>
                            <h3>{{ $trainer->name }}</h3>
                            <div class="trainer-specialty">{{ $trainer->specialty }}</div>
                            <p>{{ $trainer->experience }}</p>
                            <ul class="trainer-experience">
                                <li><i class="fas fa-certificate"></i>{{ $trainer->certificate_1 }}</li>
                                <li><i class="fas fa-trophy"></i>{{ $trainer->certificate_2 }}</li>
                                <li><i class="fas fa-users"></i>{{ $trainer->certificate_3 }}</li>
                            </ul>
                            <div class="trainer-social">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                            <a href="#" class="btn-trainer">احجز جلسة</a>
                        </div>
                    </div>
                @endforeach
                {{-- <div class="col-md-4">
                    <div class="trainer-card fade-in">
                        <div class="trainer-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3> ندي هشام</h3>
                        <div class="trainer-specialty">مدربة كارديو وإنقاص وزن</div>
                        <p>متخصصة في برامج الكارديو وإنقاص الوزن. تساعد عملاءها على تحقيق أهدافهم من خلال خطط تدريبية مخصصة.
                        </p>
                        <ul class="trainer-experience">
                            <li><i class="fas fa-certificate"></i> شهادة مدرب معتمد</li>
                            <li><i class="fas fa-heart"></i> متخصصة في اللياقة القلبية</li>
                            <li><i class="fas fa-users"></i> أكثر من 300 عميل راضٍ</li>
                        </ul>
                        <div class="trainer-social">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                        <a href="#" class="btn-trainer">احجز جلسة</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trainer-card fade-in">
                        <div class="trainer-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3>خالد وليد</h3>
                        <div class="trainer-specialty">مدرب يوجا ومرونة</div>
                        <p>خبير في اليوجا وتمارين المرونة. يساعد على تحسين المرونة والتوازن والاسترخاء من خلال جلسات مخصصة.
                        </p>
                        <ul class="trainer-experience">
                            <li><i class="fas fa-certificate"></i> شهادة مدرب يوجا معتمد</li>
                            <li><i class="fas fa-medal"></i> خبرة 8 سنوات</li>
                            <li><i class="fas fa-users"></i> أكثر من 200 عميل راضٍ</li>
                        </ul>
                        <div class="trainer-social">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                        <a href="#" class="btn-trainer">احجز جلسة</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trainer-card fade-in">
                        <div class="trainer-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3>فاطمة </h3>
                        <div class="trainer-specialty">مدربة تغذية ولياقة</div>
                        <p>تجمع بين خبرتها في التغذية واللياقة البدنية لمساعدة العملاء على تحقيق أهدافهم الصحية والجسدية.
                        </p>
                        <ul class="trainer-experience">
                            <li><i class="fas fa-certificate"></i> شهادة تغذية معتمدة</li>
                            <li><i class="fas fa-graduation-cap"></i> بكالوريوس علوم التغذية</li>
                            <li><i class="fas fa-users"></i> أكثر من 400 عميل راضٍ</li>
                        </ul>
                        <div class="trainer-social">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                        <a href="#" class="btn-trainer">احجز جلسة</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trainer-card fade-in">
                        <div class="trainer-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3> احمد ابراهيم</h3>
                        <div class="trainer-specialty">مدرب لياقة عامة</div>
                        <p>متخصص في برامج اللياقة العامة للمبتدئين. يساعد على بناء أساس قوي لللياقة البدنية من خلال برامج
                            تدريبية متدرجة.</p>
                        <ul class="trainer-experience">
                            <li><i class="fas fa-certificate"></i> شهادة مدرب معتمد</li>
                            <li><i class="fas fa-star"></i> متخصص في المبتدئين</li>
                            <li><i class="fas fa-users"></i> أكثر من 350 عميل راضٍ</li>
                        </ul>
                        <div class="trainer-social">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                        <a href="#" class="btn-trainer">احجز جلسة</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trainer-card fade-in">
                        <div class="trainer-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3>نورا سعيد</h3>
                        <div class="trainer-specialty">مدربة HIIT وتمارين مكثفة</div>
                        <p>متخصصة في تمارين HIIT عالية الكثافة. تساعد على حرق الدهون وبناء القوة من خلال جلسات تدريبية مكثفة
                            وفعالة.</p>
                        <ul class="trainer-experience">
                            <li><i class="fas fa-certificate"></i> شهادة مدرب HIIT معتمد</li>
                            <li><i class="fas fa-fire"></i> متخصصة في التمارين المكثفة</li>
                            <li><i class="fas fa-users"></i> أكثر من 250 عميل راضٍ</li>
                        </ul>
                        <div class="trainer-social">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                        <a href="#" class="btn-trainer">احجز جلسة</a>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const themeText = document.getElementById('themeText');
        const html = document.documentElement;

        const currentTheme = localStorage.getItem('theme') || 'dark';
        html.setAttribute('data-theme', currentTheme);
        updateThemeIcon(currentTheme);

        themeToggle.addEventListener('click', function() {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            if (theme === 'light') {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                themeText.textContent = 'Light';
            } else {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                themeText.textContent = 'Dark';
            }
        }
    </script>
@endpush

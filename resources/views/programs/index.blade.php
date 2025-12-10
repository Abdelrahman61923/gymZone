@extends('layouts.home')

@section('title', 'البرامج التدريبية')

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
            from { text-shadow: 0 0 10px rgba(255, 140, 0, 0.5); }
            to { text-shadow: 0 0 20px rgba(255, 140, 0, 0.8), 0 0 30px rgba(255, 140, 0, 0.5); }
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

        .program-card {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-tertiary) 100%);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.4s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            height: 100%;
            margin-bottom: 30px;
        }

        .program-card:hover {
            transform: translateY(-15px);
            border-color: var(--accent-color);
            box-shadow: 0 20px 50px rgba(255, 140, 0, 0.3);
        }

        .program-icon {
            font-size: 4rem;
            color: var(--accent-color);
            margin-bottom: 25px;
        }

        .program-card h3 {
            color: var(--text-primary);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .program-card p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .program-features {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            text-align: right;
        }

        .program-features li {
            color: var(--text-secondary);
            padding: 8px 0;
            font-size: 1rem;
        }

        .program-features li i {
            color: var(--accent-color);
            margin-left: 10px;
        }

        .btn-program {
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

        .btn-program:hover {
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
        }
    </style>
@endpush

@section('contect')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="fade-in">البرامج التدريبية 💪</h1>
            <p class="fade-in">اختر البرنامج الذي يناسب أهدافك وابدأ رحلتك نحو اللياقة البدنية</p>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="why-choose-section">
        <div class="container">
            <div class="section-title fade-in">
                <h2>برامجنا التدريبية</h2>
                <p>برامج متنوعة تناسب جميع المستويات والأهداف</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="program-card fade-in">
                        <div class="program-icon">
                            <i class="fas fa-fire"></i>
                        </div>
                        <h3>تدريب القوة</h3>
                        <p>برنامج متخصص لبناء العضلات وزيادة القوة البدنية باستخدام الأوزان الحرة والأجهزة الحديثة.</p>
                        <ul class="program-features">
                            <li><i class="fas fa-check"></i> 3-4 جلسات أسبوعياً</li>
                            <li><i class="fas fa-check"></i> تمارين متنوعة للجسم كامل</li>
                            <li><i class="fas fa-check"></i> متابعة من مدرب محترف</li>
                            <li><i class="fas fa-check"></i> خطة تغذية مخصصة</li>
                        </ul>
                        <a href="#" class="btn-program">سجل الآن</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="program-card fade-in">
                        <div class="program-icon">
                            <i class="fas fa-running"></i>
                        </div>
                        <h3>الكارديو واللياقة</h3>
                        <p>برنامج لتحسين اللياقة القلبية والتنفسية وحرق الدهون من خلال تمارين الكارديو المتنوعة.</p>
                        <ul class="program-features">
                            <li><i class="fas fa-check"></i> 4-5 جلسات أسبوعياً</li>
                            <li><i class="fas fa-check"></i> تمارين HIIT و LISS</li>
                            <li><i class="fas fa-check"></i> تتبع معدل ضربات القلب</li>
                            <li><i class="fas fa-check"></i> برنامج تمارين متنوع</li>
                        </ul>
                        <a href="#" class="btn-program">سجل الآن</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="program-card fade-in">
                        <div class="program-icon">
                            <i class="fas fa-yoga"></i>
                        </div>
                        <h3>اليوجا والمرونة</h3>
                        <p>برنامج لتحسين المرونة والتوازن والاسترخاء من خلال جلسات يوجا وتمارين الإطالة.</p>
                        <ul class="program-features">
                            <li><i class="fas fa-check"></i> 2-3 جلسات أسبوعياً</li>
                            <li><i class="fas fa-check"></i> تمارين إطالة متقدمة</li>
                            <li><i class="fas fa-check"></i> تقنيات التنفس والاسترخاء</li>
                            <li><i class="fas fa-check"></i> تحسين المرونة والتوازن</li>
                        </ul>
                        <a href="#" class="btn-program">سجل الآن</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="program-card fade-in">
                        <div class="program-icon">
                            <i class="fas fa-weight"></i>
                        </div>
                        <h3>إنقاص الوزن</h3>
                        <p>برنامج شامل يجمع بين التمارين الرياضية والتغذية الصحية لإنقاص الوزن بشكل آمن وفعال.</p>
                        <ul class="program-features">
                            <li><i class="fas fa-check"></i> خطة تمارين مكثفة</li>
                            <li><i class="fas fa-check"></i> نظام غذائي مخصص</li>
                            <li><i class="fas fa-check"></i> متابعة الوزن والتقدم</li>
                            <li><i class="fas fa-check"></i> دعم مستمر من المدربين</li>
                        </ul>
                        <a href="#" class="btn-program">سجل الآن</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="program-card fade-in">
                        <div class="program-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <h3>بناء العضلات</h3>
                        <p>برنامج متخصص لزيادة الكتلة العضلية والحجم باستخدام تمارين القوة والتغذية البروتينية.</p>
                        <ul class="program-features">
                            <li><i class="fas fa-check"></i> تمارين قوة متقدمة</li>
                            <li><i class="fas fa-check"></i> خطة تغذية غنية بالبروتين</li>
                            <li><i class="fas fa-check"></i> متابعة التقدم الأسبوعي</li>
                            <li><i class="fas fa-check"></i> نصائح من مدربين محترفين</li>
                        </ul>
                        <a href="#" class="btn-program">سجل الآن</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="program-card fade-in">
                        <div class="program-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h3>اللياقة العامة</h3>
                        <p>برنامج متوازن يجمع بين تمارين القوة والكارديو لتحسين اللياقة البدنية العامة.</p>
                        <ul class="program-features">
                            <li><i class="fas fa-check"></i> مزيج من التمارين المتنوعة</li>
                            <li><i class="fas fa-check"></i> مناسب للمبتدئين</li>
                            <li><i class="fas fa-check"></i> تحسين القوة والتحمل</li>
                            <li><i class="fas fa-check"></i> جدول مرن</li>
                        </ul>
                        <a href="#" class="btn-program">سجل الآن</a>
                    </div>
                </div>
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

@extends('layouts.home')

@section('title', 'المدونة')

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

        .blog-card {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-tertiary) 100%);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 2px solid transparent;
            height: 100%;
            margin-bottom: 30px;
        }

        .blog-card:hover {
            transform: translateY(-15px);
            border-color: var(--accent-color);
            box-shadow: 0 20px 50px rgba(255, 140, 0, 0.3);
        }

        .blog-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #fff;
        }

        .blog-content {
            padding: 30px;
        }

        .blog-date {
            color: var(--accent-color);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .blog-card h3 {
            color: var(--text-primary);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .blog-card p {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .blog-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .blog-tag {
            background: var(--bg-primary);
            color: var(--accent-color);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .btn-read-more {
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
        }

        .btn-read-more:hover {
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
            <h1 class="fade-in">المدونة 📰</h1>
            <p class="fade-in">نصائح ومقالات مفيدة عن اللياقة البدنية والصحة والتغذية</p>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="why-choose-section">
        <div class="container">
            <div class="section-title fade-in">
                <h2>آخر المقالات</h2>
                <p>اكتشف نصائحنا وأحدث مقالاتنا</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="blog-card fade-in">
                        <div class="blog-image">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date"><i class="fas fa-calendar me-2"></i>15 يناير 2025</div>
                            <h3>كيف تبدأ رحلتك في بناء العضلات</h3>
                            <p>دليل شامل للمبتدئين في رفع الأثقال وبناء العضلات. تعلم الأساسيات والتمارين المهمة والخطوات الأولى.</p>
                            <div class="blog-tags">
                                <span class="blog-tag">بناء عضلات</span>
                                <span class="blog-tag">مبتدئين</span>
                            </div>
                            <a href="#" class="btn-read-more">اقرأ المزيد</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="blog-card fade-in">
                        <div class="blog-image">
                            <i class="fas fa-apple-alt"></i>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date"><i class="fas fa-calendar me-2"></i>12 يناير 2025</div>
                            <h3>أفضل الأطعمة للرياضيين</h3>
                            <p>اكتشف الأطعمة التي يجب أن تتضمنها وجباتك اليومية لتحسين الأداء الرياضي والاستشفاء العضلي.</p>
                            <div class="blog-tags">
                                <span class="blog-tag">تغذية</span>
                                <span class="blog-tag">صحة</span>
                            </div>
                            <a href="#" class="btn-read-more">اقرأ المزيد</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="blog-card fade-in">
                        <div class="blog-image">
                            <i class="fas fa-running"></i>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date"><i class="fas fa-calendar me-2"></i>10 يناير 2025</div>
                            <h3>تمارين الكارديو: دليل شامل</h3>
                            <p>كل ما تحتاج معرفته عن تمارين الكارديو، فوائدها، أنواعها، وكيفية دمجها في روتينك التدريبي.</p>
                            <div class="blog-tags">
                                <span class="blog-tag">كارديو</span>
                                <span class="blog-tag">لياقة</span>
                            </div>
                            <a href="#" class="btn-read-more">اقرأ المزيد</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="blog-card fade-in">
                        <div class="blog-image">
                            <i class="fas fa-bed"></i>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date"><i class="fas fa-calendar me-2"></i>8 يناير 2025</div>
                            <h3>أهمية النوم للرياضيين</h3>
                            <p>كيف يؤثر النوم على أدائك الرياضي واستشفاء عضلاتك. نصائح للحصول على نوم أفضل.</p>
                            <div class="blog-tags">
                                <span class="blog-tag">نوم</span>
                                <span class="blog-tag">استشفاء</span>
                            </div>
                            <a href="#" class="btn-read-more">اقرأ المزيد</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="blog-card fade-in">
                        <div class="blog-image">
                            <i class="fas fa-weight"></i>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date"><i class="fas fa-calendar me-2"></i>5 يناير 2025</div>
                            <h3>خطة إنقاص الوزن في 30 يوم</h3>
                            <p>خطة شاملة تجمع بين التمارين الرياضية والتغذية الصحية لإنقاص الوزن بشكل آمن وفعال.</p>
                            <div class="blog-tags">
                                <span class="blog-tag">إنقاص وزن</span>
                                <span class="blog-tag">نظام غذائي</span>
                            </div>
                            <a href="#" class="btn-read-more">اقرأ المزيد</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="blog-card fade-in">
                        <div class="blog-image">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date"><i class="fas fa-calendar me-2"></i>3 يناير 2025</div>
                            <h3>فوائد التمرين المنتظم على الصحة</h3>
                            <p>اكتشف الفوائد الصحية المذهلة للتمرين المنتظم على القلب والدماغ والصحة العامة.</p>
                            <div class="blog-tags">
                                <span class="blog-tag">صحة</span>
                                <span class="blog-tag">فوائد</span>
                            </div>
                            <a href="#" class="btn-read-more">اقرأ المزيد</a>
                        </div>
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

@extends('layouts.home')

@section('title', 'التواصل معنا')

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

        .contact-section {
            padding: 80px 0;
            background: var(--bg-secondary);
        }

        .contact-card {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-tertiary) 100%);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            transition: all 0.4s ease;
            border: 2px solid transparent;
        }

        .contact-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent-color);
            box-shadow: 0 20px 50px rgba(255, 140, 0, 0.3);
        }

        .contact-icon {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 20px;
        }

        .contact-card h3 {
            color: var(--text-primary);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .contact-card p {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.6;
        }

        .contact-form {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-tertiary) 100%);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .contact-form h2 {
            color: var(--accent-color);
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            color: var(--text-primary);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        .form-control {
            background: var(--bg-primary);
            border: 2px solid var(--bg-tertiary);
            color: var(--text-primary);
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(255, 140, 0, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            border: none;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            color: #fff;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--accent-hover) 0%, var(--accent-color) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.5);
        }

        .map-section {
            padding: 60px 0;
            background: var(--bg-primary);
        }

        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            height: 400px;
            background: var(--bg-tertiary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 1.2rem;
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

            .contact-form {
                padding: 30px 20px;
            }
        }
    </style>
@endpush

@section('contect')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="fade-in">تواصل معنا 📞</h1>
            <p class="fade-in">نحن هنا للإجابة على جميع استفساراتك ومساعدتك في رحلتك نحو اللياقة البدنية</p>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="contact-card fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>العنوان</h3>
                        <p> <br> معهد العالي للدراسات المتطورة<br>مبنى GymZone</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-card fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3>الهاتف</h3>
                        <p>01156860111<br>01096295395<br>متاح من 6 صباحاً حتى 11 مساءً</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-card fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>البريد الإلكتروني</h3>
                        <p>info@gymzone.com<br>support@gymzone.com<br>نرد خلال 24 ساعة</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Contact Form Section -->
    <section style="padding: 80px 0; background: var(--bg-primary);">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="contact-form fade-in">
                        <h2>أرسل لنا رسالة</h2>
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form id="contactForm" action="{{ route('store') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">الاسم</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="أدخل اسمك" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">البريد الإلكتروني</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="أدخل بريدك الإلكتروني" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="phone">رقم الهاتف</label>
                                <input type="tel" class="form-control" id="phone" name="phone_number"
                                    placeholder="أدخل رقم هاتفك">
                            </div>
                            <div class="form-group">
                                <label for="">المدربين</label>
                                <select class="form-control" name="trainer_id">
                                    <option selected>إختر المدرب الذى تريد التواصل معه</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="subject">الموضوع</label>
                                <input type="text" class="form-control" id="subject" name="subject"
                                    placeholder="موضوع الرسالة" required>
                            </div>
                            <div class="form-group">
                                <label for="message">الرسالة</label>
                                <textarea class="form-control" id="message" name="message" placeholder="اكتب رسالتك هنا..." required></textarea>
                            </div>
                            <button type="submit" class="btn-submit" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="map-container fade-in">
                <div>
                    <i class="fas fa-map-marked-alt"
                        style="font-size: 3rem; color: var(--accent-color); margin-bottom: 20px;"></i>
                    <p>خريطة الموقع</p>
                    <p style="font-size: 0.9rem; margin-top: 10px;"> معهد العالي للدراسات المتطوره</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            @if (!auth()->check())
                e.preventDefault();
                alert('يجب تسجيل الدخول لإرسال رسالة.');
                window.location.href = "{{ route('login') }}";
            @endif
        });
    </script>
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

        // Contact Form
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('شكراً لك! تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');
            this.reset();
        });
    </script>
@endpush

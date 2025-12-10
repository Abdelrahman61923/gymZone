@extends('layouts.home')

@section('title', 'حاسبة مؤشر كتلة الجسم')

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

        .bmi-calculator {
            max-width: 600px;
            margin: 60px auto;
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-tertiary) 100%);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .bmi-calculator h2 {
            color: var(--accent-color);
            font-size: 2rem;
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
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(255, 140, 0, 0.1);
        }

        .btn-calculate {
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
            margin-top: 20px;
        }

        .btn-calculate:hover {
            background: linear-gradient(135deg, var(--accent-hover) 0%, var(--accent-color) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.5);
        }

        .result {
            margin-top: 30px;
            padding: 30px;
            background: var(--bg-primary);
            border-radius: 15px;
            text-align: center;
            display: none;
        }

        .result.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bmi-value {
            font-size: 3rem;
            font-weight: 800;
            color: var(--accent-color);
            margin: 20px 0;
        }

        .bmi-category {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 15px 0;
        }

        .bmi-description {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.6;
            margin-top: 15px;
        }

        .bmi-scale {
            margin-top: 30px;
            padding: 20px;
            background: var(--bg-tertiary);
            border-radius: 10px;
        }

        .bmi-scale h3 {
            color: var(--text-primary);
            font-size: 1.2rem;
            margin-bottom: 15px;
        }

        .scale-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--bg-primary);
        }

        .scale-item:last-child {
            border-bottom: none;
        }

        .scale-item span {
            color: var(--text-secondary);
            font-size: 0.95rem;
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

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }

            .bmi-calculator {
                padding: 30px 20px;
            }
        }
    </style>
@endpush

@section('contect')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>حاسبة مؤشر كتلة الجسم ⚖️</h1>
            <p>احسب مؤشر كتلة جسمك واكتشف حالتك الصحية</p>
        </div>
    </section>

    <!-- BMI Calculator -->
    <section style="padding: 60px 0; background: var(--bg-secondary);">
        <div class="container">
            <div class="bmi-calculator">
                <h2>احسب مؤشر كتلة جسمك</h2>
                <form id="bmiForm">
                    <div class="form-group">
                        <label for="weight">الوزن (كيلوجرام)</label>
                        <input type="number" class="form-control" id="weight" placeholder="أدخل وزنك" required
                            min="1" max="500">
                    </div>
                    <div class="form-group">
                        <label for="height">الطول (سنتيمتر)</label>
                        <input type="number" class="form-control" id="height" placeholder="أدخل طولك" required
                            min="50" max="250">
                    </div>
                    <button type="submit" class="btn-calculate">
                        <i class="fas fa-calculator me-2"></i>احسب الآن
                    </button>
                </form>

                <div class="result" id="result">
                    <h3 style="color: var(--text-primary); margin-bottom: 20px;">نتيجة حسابك</h3>
                    <div class="bmi-value" id="bmiValue">0</div>
                    <div class="bmi-category" id="bmiCategory"></div>
                    <div class="bmi-description" id="bmiDescription"></div>
                </div>

                <div class="bmi-scale">
                    <h3>مقياس مؤشر كتلة الجسم</h3>
                    <div class="scale-item">
                        <span>أقل من 18.5</span>
                        <span style="color: #4a90e2;">نقص في الوزن</span>
                    </div>
                    <div class="scale-item">
                        <span>18.5 - 24.9</span>
                        <span style="color: #7ed321;">وزن طبيعي</span>
                    </div>
                    <div class="scale-item">
                        <span>25 - 29.9</span>
                        <span style="color: #f5a623;">زيادة في الوزن</span>
                    </div>
                    <div class="scale-item">
                        <span>30 - 34.9</span>
                        <span style="color: #ff6b6b;">سمنة من الدرجة الأولى</span>
                    </div>
                    <div class="scale-item">
                        <span>35 - 39.9</span>
                        <span style="color: #d63031;">سمنة من الدرجة الثانية</span>
                    </div>
                    <div class="scale-item">
                        <span>أكثر من 40</span>
                        <span style="color: #b71c1c;">سمنة مفرطة</span>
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

        // BMI Calculator
        document.getElementById('bmiForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const weight = parseFloat(document.getElementById('weight').value);
            const height = parseFloat(document.getElementById('height').value);

            if (!weight || !height || weight <= 0 || height <= 0) {
                alert('يرجى إدخال قيم صحيحة للوزن والطول');
                return;
            }

            // Convert height from cm to meters
            const heightInMeters = height / 100;

            // Calculate BMI
            const bmi = weight / (heightInMeters * heightInMeters);

            // Display result
            document.getElementById('bmiValue').textContent = bmi.toFixed(1);

            let category = '';
            let description = '';
            let color = '';

            if (bmi < 18.5) {
                category = 'نقص في الوزن';
                description =
                    'يُنصح بزيادة الوزن من خلال نظام غذائي صحي وتمارين بناء العضلات. استشر مدربنا للحصول على خطة مخصصة.';
                color = '#4a90e2';
            } else if (bmi >= 18.5 && bmi < 25) {
                category = 'وزن طبيعي';
                description =
                    'ممتاز! أنت في نطاق الوزن الصحي. استمر في الحفاظ على نمط حياة صحي ومارس التمارين بانتظام.';
                color = '#7ed321';
            } else if (bmi >= 25 && bmi < 30) {
                category = 'زيادة في الوزن';
                description =
                    'يُنصح بإنقاص الوزن من خلال ممارسة التمارين الرياضية ونظام غذائي متوازن. يمكن لمدربينا مساعدتك.';
                color = '#f5a623';
            } else if (bmi >= 30 && bmi < 35) {
                category = 'سمنة من الدرجة الأولى';
                description =
                    'يُنصح بشدة بإنقاص الوزن. يمكن لبرامجنا التدريبية ومدربينا المحترفين مساعدتك في تحقيق أهدافك.';
                color = '#ff6b6b';
            } else if (bmi >= 35 && bmi < 40) {
                category = 'سمنة من الدرجة الثانية';
                description =
                    'يُنصح بإنقاص الوزن تحت إشراف طبي. يمكن لمدربينا المتخصصين مساعدتك في وضع خطة آمنة وفعالة.';
                color = '#d63031';
            } else {
                category = 'سمنة مفرطة';
                description =
                    'يُنصح بشدة بإنقاص الوزن تحت إشراف طبي متخصص. يمكن لمدربينا مساعدتك في وضع خطة تدريبية آمنة.';
                color = '#b71c1c';
            }

            document.getElementById('bmiCategory').textContent = category;
            document.getElementById('bmiCategory').style.color = color;
            document.getElementById('bmiDescription').textContent = description;

            document.getElementById('result').classList.add('show');

            // Scroll to result
            document.getElementById('result').scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        });
    </script>
@endpush

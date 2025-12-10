@extends('layouts.home')

@section('title', 'ابدأ رحلتك نحو جسم أقوى')

@section('contect')
<!-- Carousel -->
    <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1920&q=80"
                    alt="Gym Training" class="d-block w-100">
                <div class="carousel-caption">
                    <h1>ابدأ رحلتك نحو جسم أقوى وصحة أفضل معنا 💪</h1>
                    <p>نقدم لك أفضل البرامج التدريبية والمعدات الحديثة</p>
                    <a href="#cta" class="btn-cta">ابدأ اليوم</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1920&q=80"
                    alt="Gym Equipment" class="d-block w-100">
                <div class="carousel-caption">
                    <h1>معدات حديثة ومدربين محترفين</h1>
                    <p>احصل على أفضل تجربة تدريبية في بيئة محفزة</p>
                    <a href="#cta" class="btn-cta">انضم إلينا</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1920&q=80"
                    alt="Fitness Training" class="d-block w-100">
                <div class="carousel-caption">
                    <h1>خطط مرنة تناسب الجميع</h1>
                    <p>ابدأ رحلتك نحو اللياقة البدنية مع خطط مخصصة لك</p>
                    <a href="#cta" class="btn-cta">ابدأ الآن</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Welcome Section -->
    <section class="welcome-section" id="about">
        <div class="container">
            <div class="welcome-content fade-in">
                <h2>مرحباً بك في GymZone</h2>
                <p>ابدأ رحلتك نحو جسم أقوى وصحة أفضل معنا 💪</p>
                <p style="font-size: 1.2rem; margin-top: 1rem; color: #ccc;">
                    نحن هنا لمساعدتك في تحقيق أهدافك الرياضية من خلال برامج تدريبية متخصصة،
                    معدات حديثة، ومدربين محترفين جاهزين لدعمك في كل خطوة من رحلتك.
                </p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-section" id="services">
        <div class="container">
            <div class="section-title fade-in">
                <h2>لماذا تختارنا؟</h2>
                <p>نقدم لك أفضل ما لدينا لتحقيق أهدافك</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>مدربين محترفين</h3>
                        <p>فريق من المدربين المعتمدين ذوي الخبرة الواسعة في مجال اللياقة البدنية والتغذية،
                            جاهزون لمساعدتك في تحقيق أفضل النتائج.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <h3>معدات حديثة</h3>
                        <p>أحدث المعدات والأجهزة الرياضية من أفضل الماركات العالمية،
                            لضمان تجربة تدريبية آمنة وفعالة.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3>خطط مرنة تناسب الجميع</h3>
                        <p>برامج تدريبية متنوعة ومرنة تناسب جميع المستويات والأهداف،
                            من المبتدئين إلى المحترفين.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="cta">
        <div class="container">
            <div class="cta-content">
                <h2>جاهز لبدء رحلتك؟</h2>
                <p>انضم إلينا اليوم وابدأ رحلتك نحو جسم أقوى وصحة أفضل</p>
                <a href="#" class="btn-cta-large">انضم الآن <i class="fas fa-arrow-left ms-2"></i></a>
            </div>
        </div>
    </section>
@endsection

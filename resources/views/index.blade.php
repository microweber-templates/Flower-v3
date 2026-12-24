@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Flower .navigation-holder,
    body.Flower .footer-background {
        display: none !important;
    }
    .flower-page {
        background: #fff;
        color: #161616;
        font-family: Jost, "Segoe UI", sans-serif;
    }
    .flower-page h1,
    .flower-page h2,
    .flower-page h3,
    .flower-page h4,
    .flower-page p,
    .flower-page a {
        font-family: Jost, "Segoe UI", sans-serif;
    }
    .flower-page h1,
    .flower-page h2,
    .flower-page h3,
    .flower-page h4,
    .flower-page p {
        color: #161616;
    }
    .flower-page a {
        text-decoration: none;
    }
    .flower-on-dark,
    .flower-on-dark h1,
    .flower-on-dark h2,
    .flower-on-dark h3,
    .flower-on-dark p,
    .flower-on-dark a {
        color: #fff;
    }
    .flower-header a.flower-wordmark {
        color: #ff2359;
    }
    .flower-header a.flower-signup,
    .flower-mentor-meta h3 {
        color: #161616;
    }
    .flower-mentor-meta p {
        color: #8d8d8d;
    }
    .flower-page a.flower-btn {
        color: #fff;
    }
    .flower-page a.flower-btn-ghost {
        color: #111;
    }
    .flower-header {
        background: #000;
        color: #fff;
    }
    .flower-header-bar {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 22px;
        min-height: 84px;
        padding: 8px 182px;
    }
    .flower-nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 28px;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .flower-nav a {
        color: #fff;
        font-size: 16px;
    }
    .flower-wordmark {
        color: #ff2359;
        font-size: 28px;
        font-weight: 700;
        letter-spacing: 0;
    }
    .flower-header-tools {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-left: auto;
    }
    .flower-header a.flower-icon-btn,
    .flower-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 999px;
        color: #ff2359;
    }
    .flower-icon-btn svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }
    .flower-signup {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
        min-width: 126px;
        height: 47px;
        background: #fff;
        color: #111;
        border-radius: 999px;
        padding: 0 22px;
        font-size: 16px;
        font-weight: 600;
    }
    .flower-burger {
        display: none;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        padding: 0;
        border: 0;
        background: transparent;
        color: #ff2359;
    }
    .flower-burger svg {
        width: 22px;
        height: 22px;
        fill: currentColor;
    }
    .flower-nav a[href="#about"] {
        display: inline-block;
        max-width: 48px;
        line-height: 1.45;
    }
    .flower-hero {
        background: #000;
        padding: 64px 0 0;
    }
    .flower-hero h1 {
        color: #fff;
        font-size: 60px;
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.17;
        margin-bottom: 0;
    }
    .flower-hero p {
        color: #f0f0f0;
        font-size: 16px;
        max-width: 360px;
    }
    .flower-btn {
        display: inline-block;
        background: #ff2359;
        color: #fff;
        border: 0;
        border-radius: 999px;
        padding: 12px 22px;
        font-weight: 600;
    }
    .flower-btn-pale {
        background: #ffd0dc;
        color: #ff2359;
    }
    .flower-btn-ghost {
        background: #fff;
        color: #111;
        border: 1px solid #f0d5dc;
        padding: 8px 16px;
    }
    .flower-portraits {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 28px;
        margin-top: 36px;
        padding: 0 24px;
        background: linear-gradient(#000 0 46%, #fff 46% 100%);
    }
    .flower-portraits img {
        width: min(280px, 30vw);
        height: auto;
        display: block;
    }
    .flower-logos {
        display: flex;
        align-items: center;
        justify-content: space-around;
        gap: 24px;
        flex-wrap: wrap;
        background: #ff2359;
        padding: 28px 40px;
    }
    .flower-logos img {
        height: 28px;
        width: auto;
        max-width: 180px;
    }
    .flower-why {
        padding: 88px 0 40px;
        background: #fff;
    }
    .flower-why h2 {
        font-size: 42px;
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }
    .flower-feature-icon {
        width: 64px;
        height: 64px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        font-size: 22px;
    }
    .flower-feature h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .flower-feature p {
        color: #8d8d8d;
        font-size: 14px;
    }
    .flower-courses {
        background: #fcf3ec;
        padding: 72px 0;
    }
    .flower-courses h2 {
        font-size: 40px;
        font-weight: 700;
        text-align: center;
        letter-spacing: -0.03em;
    }
    .flower-courses .flower-lead {
        color: #9a9a9a;
        text-align: center;
        max-width: 640px;
        margin: 0 auto 28px;
    }
    .flower-filters {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }
    .flower-card {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        height: 100%;
    }
    .flower-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
    }
    .flower-card-body {
        padding: 18px 18px 16px;
    }
    .flower-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .flower-card p {
        color: #8d8d8d;
        font-size: 14px;
        min-height: 66px;
    }
    .flower-price {
        font-size: 22px;
        font-weight: 700;
    }
    .flower-mentors {
        background: #000;
        padding: 80px 0 48px;
    }
    .flower-mentors h2 {
        color: #fff;
        font-size: 42px;
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }
    .flower-mentor {
        background: #fff;
        border-radius: 18px;
        padding: 8px;
        height: 100%;
    }
    .flower-mentor img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        border-radius: 14px;
        display: block;
    }
    .flower-mentor-meta {
        background: #fff;
        border-radius: 14px;
        margin: -28px 10px 8px;
        position: relative;
        padding: 10px 12px 6px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .flower-mentor-meta h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }
    .flower-mentor-meta p {
        color: #8d8d8d;
        font-size: 13px;
        margin: 0;
    }
    .flower-book {
        background: #fff;
        padding: 80px 0;
    }
    .flower-book h2 {
        font-size: 42px;
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }
    .flower-stat {
        border-left: 2px solid #eee;
        padding-left: 16px;
    }
    .flower-stat strong {
        display: block;
        font-size: 22px;
    }
    .flower-stat span {
        color: #8d8d8d;
        font-size: 13px;
    }
    .flower-skill {
        position: relative;
        background: #3ec6c3;
        border-radius: 28px 28px 12px 12px;
        min-height: 360px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }
    .flower-skill img {
        max-width: 100%;
        height: auto;
        display: block;
    }
    .flower-free {
        position: absolute;
        top: 28px;
        left: 50%;
        transform: translateX(-50%);
        background: #fff;
        color: #111;
        border-radius: 12px;
        padding: 8px 14px;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }
    .flower-subscribe-wrap {
        background: #fff;
        padding: 10px 0 40px;
    }
    .flower-subscribe {
        background: #000;
        border-radius: 36px;
        padding: 64px 24px;
        text-align: center;
    }
    .flower-subscribe h2 {
        color: #fff;
        font-size: 36px;
        font-weight: 700;
        letter-spacing: -0.03em;
    }
    .flower-subscribe p {
        color: #ddd;
    }
    .flower-mail {
        display: flex;
        gap: 0;
        max-width: 460px;
        margin: 24px auto 0;
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        padding: 6px;
    }
    .flower-mail input {
        border: 0;
        flex: 1;
        padding: 10px 14px;
        outline: none;
    }
    .flower-footer {
        background: #fff;
        padding: 56px 0 24px;
    }
    .flower-footer h2,
    .flower-footer h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 14px;
    }
    .flower-footer a,
    .flower-footer p {
        color: #444;
        display: block;
        margin-bottom: 10px;
    }
    .flower-social {
        display: flex;
        gap: 10px;
    }
    .flower-social a {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        background: #ff2359;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    .flower-fineprint {
        border-top: 1px solid #eee;
        margin-top: 28px;
        padding-top: 16px;
        color: #888;
        font-size: 13px;
    }
    @media (min-width: 1024px) {
        .flower-first {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .flower-first .flower-hero {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }
        .flower-first .flower-portraits {
            margin-top: auto;
        }
    }
    @media (max-width: 991px) {
        .flower-wordmark {
            order: -1;
            width: 100%;
            text-align: center;
        }
        .flower-why h2,
        .flower-mentors h2,
        .flower-book h2,
        .flower-courses h2 {
            font-size: 34px;
        }
        .flower-portraits {
            gap: 8px;
        }
    }
    @media (max-width: 767px) {
        .flower-header,
        .flower-header-bar {
            min-height: 164px;
        }
        .flower-header-bar {
            flex-wrap: wrap;
            align-content: flex-start;
            gap: 10px 12px;
            padding: 18px 26px 14px;
        }
        .flower-header nav,
        .flower-header nav a {
            display: none;
            width: 0;
            height: 0;
            overflow: hidden;
        }
        .flower-wordmark {
            order: 0;
            width: auto;
            margin-right: 0;
            text-align: left;
            font-size: 28px;
        }
        .flower-header-tools {
            order: 1;
            margin-left: auto;
        }
        .flower-burger {
            display: inline-flex;
            order: 2;
            width: 56px;
            height: 49px;
            margin: 18px auto 0;
            border: 1px solid #ff2359;
            border-radius: 6px;
            background: transparent;
        }
        .flower-hero h1 {
            font-size: 60px;
            line-height: 2.33;
            text-align: center;
            max-width: 335px;
            margin-left: auto;
            margin-right: auto;
        }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">

    <div class="flower-page">
        <div class="flower-first">
        <header class="flower-header flower-on-dark">
            <div class="flower-header-bar">
                <nav aria-label="Primary">
                    <ul class="flower-nav">
                        <li><a href="#top">Home</a></li>
                        <li><a href="#courses">Shop</a></li>
                        <li><a href="#courses">Course</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#courses">Shop</a></li>
                    </ul>
                </nav>
                <a class="flower-wordmark" href="#top">E-Learn</a>
                <div class="flower-header-tools">
                    <a class="flower-icon-btn" href="#subscribe" aria-label="Account">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12zm0 2c-4.1 0-7.5 2.2-7.5 5v2h15v-2c0-2.8-3.4-5-7.5-5z"/></svg>
                    </a>
                    <a class="flower-signup" href="#subscribe">Sign Up</a>
                </div>
                <button class="flower-burger" type="button" aria-label="Menu" aria-expanded="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/></svg>
                </button>
            </div>
        </header>

        <section class="flower-hero flower-on-dark" id="top">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-7">
                        <h1>Online Learning<br>You Can Access<br>Anywhere Easily</h1>
                    </div>
                    <div class="col-lg-5">
                        <p>a Solution for easy and flexible online learning, you can study anywhere through this platform</p>
                        <a class="flower-btn" href="#courses">Get Started</a>
                    </div>
                </div>
            </div>
            <div class="flower-portraits">
                <img src="{{ template_asset('img/elearn/student-1.png') }}" alt="">
                <img src="{{ template_asset('img/elearn/student-2.png') }}" alt="">
                <img src="{{ template_asset('img/elearn/student-3.png') }}" alt="">
            </div>
        </section>
        </div>

        <section class="flower-logos" aria-label="Partners">
            <img src="{{ template_asset('img/elearn/logo-1.png') }}" alt="CONSULATE">
            <img src="{{ template_asset('img/elearn/logo-2.png') }}" alt="Lamborghini">
            <img src="{{ template_asset('img/elearn/logo-3.png') }}" alt="indeed">
            <img src="{{ template_asset('img/elearn/logo-4.png') }}" alt="HOONIGAN">
        </section>

        <section class="flower-why" id="about">
            <div class="container">
                <div class="row align-items-center gy-4 mb-5">
                    <div class="col-lg-6">
                        <h2>Why Online<br>Learning Method</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <p>Studying online teaches important time management skills, which makes it easier for you to find a good work-studt balance</p>
                        <a class="flower-btn" href="#courses">Get Started</a>
                    </div>
                </div>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <div class="flower-feature">
                            <div class="flower-feature-icon" style="background:#e7f0ff;">&#128100;</div>
                            <h3>Flexible Time</h3>
                            <p>Online education allows teachers and students to set their own pace of learning, and there is added flexibility in setting a schedule that fits everyone's agenda.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="flower-feature">
                            <div class="flower-feature-icon" style="background:#ffe4ec;">&#127891;</div>
                            <h3>Certificate</h3>
                            <p>Online education allows teachers and students to set their own pace of learning, and there is added flexibility in setting a schedule that fits everyone's agenda.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="flower-feature">
                            <div class="flower-feature-icon" style="background:#e5f8ef;">&#9729;</div>
                            <h3>Access Anywhere</h3>
                            <p>Online education allows teachers and students to set their own pace of learning, and there is added flexibility in setting a schedule that fits everyone's agenda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="flower-courses" id="courses">
            <div class="container">
                <h2>We Provide Many Types Of Course</h2>
                <p class="flower-lead">Price pattern glossy waistine ensemnle trend pumps petticoat sewing pretportrt value young availability original hondbong influence</p>
                <div class="flower-filters">
                    <span class="flower-btn">Popular</span>
                    <span class="flower-btn flower-btn-pale">Design</span>
                    <span class="flower-btn flower-btn-pale">Marketing</span>
                    <span class="flower-btn flower-btn-pale">Development</span>
                </div>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <article class="flower-card">
                            <img src="{{ template_asset('img/elearn/course-1.png') }}" alt="">
                            <div class="flower-card-body">
                                <h3>Marketing</h3>
                                <p>Creative Business InstagramMode pumps inspiration skit consumer haiter limited imprint braiding.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="flower-price">$ 180.00</span>
                                    <a class="flower-btn flower-btn-ghost" href="#subscribe">Join Now</a>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="flower-card">
                            <img src="{{ template_asset('img/elearn/course-2.png') }}" alt="">
                            <div class="flower-card-body">
                                <h3>UI/UX</h3>
                                <p>Basic Exploration For UI/UX DesignMode pumps inspiration skit consumer haiter limited imprint braiding.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="flower-price">$ 80.00</span>
                                    <a class="flower-btn flower-btn-ghost" href="#subscribe">Join Now</a>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="flower-card">
                            <img src="{{ template_asset('img/elearn/course-3.png') }}" alt="">
                            <div class="flower-card-body">
                                <h3>Web Development</h3>
                                <p>Html and Cas From Zero To HeroMode pumps inspiration skit consumer haiter limited imprint braiding.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="flower-price">$ 110.00</span>
                                    <a class="flower-btn flower-btn-ghost" href="#subscribe">Join Now</a>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="flower-mentors flower-on-dark">
            <div class="container">
                <div class="row align-items-center gy-4 mb-4">
                    <div class="col-lg-6">
                        <h2>Meet Our<br>Proffessional Mentor</h2>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tincidunt amet sit placerat diam praesent pharetra at. Gravida ornare mauris pretium tortor, ac in nulla eleifend.</p>
                        <a class="flower-btn" href="#mentors">View All</a>
                    </div>
                </div>
                <div class="row gy-4" id="mentors">
                    <div class="col-6 col-lg-3">
                        <article class="flower-mentor">
                            <img src="{{ template_asset('img/elearn/mentor-1.png') }}" alt="">
                            <div class="flower-mentor-meta">
                                <h3>Thomas Lynn</h3>
                                <p>UI/UX DEsigner</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-lg-3">
                        <article class="flower-mentor">
                            <img src="{{ template_asset('img/elearn/mentor-2.png') }}" alt="">
                            <div class="flower-mentor-meta">
                                <h3>Alex Reena</h3>
                                <p>Web Development</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-lg-3">
                        <article class="flower-mentor">
                            <img src="{{ template_asset('img/elearn/mentor-3.png') }}" alt="">
                            <div class="flower-mentor-meta">
                                <h3>Tom Curran</h3>
                                <p>Marketing</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-lg-3">
                        <article class="flower-mentor">
                            <img src="{{ template_asset('img/elearn/mentor-4.png') }}" alt="">
                            <div class="flower-mentor-meta">
                                <h3>David Miller</h3>
                                <p>Digital Marketing</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="flower-book">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h2>Book Our Course &amp;<br>Improve Your Skill.</h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tincidunt amet sit placerat diam praesent pharetra at. Gravida ornare mauris pretium tortor, ac in nulla eleifend.</p>
                        <p><a class="flower-btn" href="#subscribe">Contact Us</a></p>
                        <div class="row gy-3 mt-4">
                            <div class="col-6">
                                <div class="flower-stat">
                                    <strong>586K+ Student</strong>
                                    <span>Lorem upsum dolor sit amet, consectetur adipiscing elit.</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="flower-stat">
                                    <strong>250+ Course</strong>
                                    <span>Lorem upsum dolor sit amet, consectetur adipiscing elit.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="flower-skill">
                            <span class="flower-free">Free Courses</span>
                            <img src="{{ template_asset('img/elearn/skill.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="flower-subscribe-wrap" id="subscribe">
            <div class="container">
                <div class="flower-subscribe flower-on-dark">
                    <h2>Subscribe for Get Update Every<br>New Courses</h2>
                    <p>586K Students daily learn with e-learning. Subscribe for new course</p>
                    <form class="flower-mail" action="#subscribe" method="get">
                        <input type="email" name="email" placeholder="Enter Your Email" aria-label="Email">
                        <button class="flower-btn" type="submit">Contact Now</button>
                    </form>
                </div>
            </div>
        </section>

        <footer class="flower-footer">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-md-3">
                        <h2>E-Learn</h2>
                        <p>Venture customer niche market adopters monetization.</p>
                        <p>Follow Us</p>
                        <div class="flower-social">
                            <a href="#subscribe" aria-label="Facebook">f</a>
                            <a href="#subscribe" aria-label="Twitter">t</a>
                            <a href="#subscribe" aria-label="Instagram">i</a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h3>Company</h3>
                        <a href="#about">About Us</a>
                        <a href="#about">Careers</a>
                        <a href="#about">Press Kit</a>
                    </div>
                    <div class="col-md-3">
                        <h3>Resourse</h3>
                        <a href="#courses">Blog</a>
                        <a href="#courses">Help Center</a>
                        <a href="#courses">UX Reserch</a>
                    </div>
                    <div class="col-md-3">
                        <h3>Product</h3>
                        <a href="#courses">Pricing</a>
                        <a href="#courses">Enterprise</a>
                        <a href="#courses">Integrate</a>
                    </div>
                </div>
                <div class="flower-fineprint">© All Rights Reserved. Your Website Design</div>
            </div>
        </footer>
    </div>

</div>
@endsection

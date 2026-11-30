<?php
// ========== CONFIGURATION & ASSETS ==========
// Save the uploaded SWE Developer image as 'owner.jpg' in the same folder, or put its URL here:
$owner_image = 'owner.jpg';

// ========== DATABASE SETUP ==========
$db_host = 'sql111.infinityfree.com';
$db_name = 'if0_43559144_portfolio';
$db_user = 'if0_43559144';
$db_pass = 'bOgIthSTZiF';

$form_message = '';
$pdo = null;

try {
    $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
    $pdo->exec("USE `$db_name`");
    $pdo->exec("CREATE TABLE IF NOT EXISTS `contacts` (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    $pdo = null;
}

// ========== FORM HANDLING ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($msg)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if ($pdo) {
                $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
                if ($stmt->execute([$name, $email, $msg])) {
                    $form_message = '<div class="success">✅ Message sent! I will respond promptly.</div>';
                } else {
                    $form_message = '<div class="error">❌ Could not save your message. Please try again.</div>';
                }
            } else {
                $form_message = '<div class="success">✅ Thank you! Message received.</div>';
            }
        } else {
            $form_message = '<div class="error">⚠️ Please enter a valid email address.</div>';
        }
    } else {
        $form_message = '<div class="error">⚠️ All fields are required.</div>';
    }
}

// ========== ROUTING ==========
$page = $_GET['page'] ?? 'home';
$allowed_pages = ['home', 'about', 'services', 'gallery', 'contact'];
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Petros Tsibika | SWE Software Engineer & Full-Stack Developer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0a0e;
            color: #ededed;
            line-height: 1.6;
            min-height: 100vh;
            position: relative;
        }

        .flag-corner {
            position: fixed;
            z-index: 2000;
            width: 75px;
            height: auto;
            opacity: 0.9;
            pointer-events: none;
        }

        .flag-bottom-left {
            bottom: 10px;
            left: 10px;
        }

        .flag-bottom-right {
            bottom: 10px;
            right: 10px;
        }

        .top-images {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: #111116;
            border-bottom: 1px solid #242430;
            flex-wrap: wrap;
        }

        .owner-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5a93c;
            box-shadow: 0 0 10px rgba(229, 169, 60, 0.4);
        }

        .brand-badge {
            text-align: center;
        }

        .brand-badge h1 {
            font-size: 1.4rem;
            color: #f7b731;
            letter-spacing: 2px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .brand-badge span {
            font-size: 0.75rem;
            color: #aaa;
            letter-spacing: 3px;
        }

        .nav-bar {
            background: #161622;
            padding: 0.8rem;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.6rem;
            border-bottom: 1px solid #2a2a3a;
        }

        .nav-btn {
            background: transparent;
            border: none;
            color: #ddd;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            cursor: pointer;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .nav-btn:hover,
        .nav-btn.active {
            background: linear-gradient(135deg, #e5a93c, #ff6600);
            color: #000;
            font-weight: 700;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(229, 169, 60, 0.4);
        }

        .full-width-img {
            width: 100%;
            display: block;
            object-fit: cover;
            max-height: 260px;
        }

        .hero-owner-container {
            display: flex;
            justify-content: center;
            margin: 2rem 0 1rem;
        }

        .hero-owner-img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f7b731;
            box-shadow: 0 0 35px rgba(247, 183, 49, 0.45);
            transition: transform 0.3s;
        }

        .hero-owner-img:hover {
            transform: scale(1.04);
        }

        .welcome-heading {
            text-align: center;
            font-size: 2.4rem;
            font-weight: 800;
            background: linear-gradient(45deg, #f7b731, #ff6600);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 1.5px;
            padding: 0 1rem;
        }

        .sub-welcome {
            text-align: center;
            color: #bbb;
            font-size: 1.15rem;
            margin-top: 0.4rem;
            margin-bottom: 2rem;
        }

        /* Languages Grid Style */
        .languages-section {
            max-width: 1200px;
            margin: 3rem auto 2rem;
            padding: 0 1.5rem;
        }

        .languages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 1.2rem;
            margin-top: 1.5rem;
        }

        .lang-card {
            background: #14141e;
            border: 1px solid #28283c;
            border-radius: 16px;
            padding: 1.4rem 1rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .lang-card:hover {
            transform: translateY(-5px);
            border-color: #f7b731;
            box-shadow: 0 6px 20px rgba(247, 183, 49, 0.2);
        }

        .lang-icon {
            font-size: 2.4rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .lang-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #f7b731;
        }

        .lang-level {
            font-size: 0.85rem;
            color: #888;
            margin-top: 0.3rem;
        }

        /* Slider Section */
        .slider-container {
            position: relative;
            max-width: 1200px;
            margin: 2rem auto;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease;
        }

        .slide {
            min-width: 100%;
            position: relative;
        }

        .slide img,
        .slide video {
            width: 100%;
            height: 460px;
            object-fit: cover;
        }

        .slide-caption {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            padding: 0.6rem 1.4rem;
            border-radius: 12px;
            font-weight: 600;
            border-left: 4px solid #f7b731;
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.65);
            color: white;
            border: none;
            font-size: 1.8rem;
            padding: 0.6rem 1rem;
            cursor: pointer;
            border-radius: 50%;
        }

        .prev {
            left: 15px;
        }

        .next {
            right: 15px;
        }

        .desc-boxes {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            justify-content: center;
            margin: 3rem auto;
            max-width: 1200px;
            padding: 0 1rem;
        }

        .desc-card {
            background: #14141e;
            padding: 1.8rem;
            border-radius: 20px;
            flex: 1;
            min-width: 260px;
            border-top: 4px solid #f7b731;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }

        section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2.4rem;
            margin-bottom: 1.5rem;
            color: #f7b731;
            border-left: 5px solid #f7b731;
            padding-left: 1rem;
        }

        /* Matrix & Skills Styling */
        .skills-category {
            margin-bottom: 2.5rem;
        }

        .skills-category h3 {
            color: #ffaa00;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .skill-bar-container {
            margin-bottom: 1.2rem;
        }

        .skill-label-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }

        .progress-track {
            width: 100%;
            height: 10px;
            background: #232332;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(90deg, #e5a93c, #ff6600);
        }

        .services-grid,
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .service-card,
        .gallery-item {
            background: #14141f;
            border: 1px solid #252538;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover,
        .gallery-item:hover {
            transform: translateY(-5px);
            border-color: #f7b731;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }

        .service-card img,
        .gallery-item img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .service-card h3,
        .gallery-item h3 {
            padding: 1rem 1.2rem 0.4rem;
            color: #f7b731;
        }

        .service-card p,
        .gallery-item p {
            padding: 0 1.2rem 1.4rem;
            color: #bbb;
            font-size: 0.95rem;
        }

        .tech-tags {
            padding: 0 1.2rem 1.2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: auto;
        }

        .tech-tag {
            background: rgba(247, 183, 49, 0.12);
            color: #f7b731;
            border: 1px solid rgba(247, 183, 49, 0.3);
            border-radius: 20px;
            font-size: 0.75rem;
            padding: 0.2rem 0.6rem;
            font-weight: 700;
        }

        .contact-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .contact-info,
        .contact-form {
            background: #14141f;
            border: 1px solid #252538;
            padding: 2rem;
            border-radius: 20px;
            flex: 1;
            min-width: 300px;
        }

        input,
        textarea {
            width: 100%;
            padding: 0.9rem;
            margin-bottom: 1.2rem;
            background: #20202e;
            border: 1px solid #3d3d52;
            border-radius: 12px;
            color: white;
            font-size: 1rem;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #f7b731;
        }

        .submit-btn {
            background: linear-gradient(135deg, #e5a93c, #ff6600);
            color: #000;
            font-weight: 800;
            font-size: 1rem;
            border: none;
            padding: 0.9rem 2.2rem;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 18px rgba(247, 183, 49, 0.4);
        }

        .social-links {
            display: flex;
            gap: 0.8rem;
            margin-top: 1.2rem;
            flex-wrap: wrap;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 40px;
            text-decoration: none;
            color: white;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .social-icon.github {
            background: #24292e;
            border: 1px solid #444;
        }

        .social-icon.youtube {
            background: #FF0000;
        }

        .social-icon.facebook {
            background: #1877F2;
        }

        .social-icon.telegram {
            background: #0088cc;
        }

        .social-icon.tiktok {
            background: #000;
            border: 1px solid #ff0050;
        }

        .success {
            background: #18331d;
            color: #00ff99;
            padding: 0.9rem;
            border-radius: 12px;
            margin-bottom: 1.2rem;
        }

        .error {
            background: #3a1c1c;
            color: #ff8888;
            padding: 0.9rem;
            border-radius: 12px;
            margin-bottom: 1.2rem;
        }

        footer {
            background: #0d0d12;
            text-align: center;
            padding: 2.5rem 1rem;
            margin-top: 3rem;
            border-top: 1px solid #20202e;
        }

        @media (max-width: 768px) {
            .nav-btn {
                font-size: 0.9rem;
                padding: 0.4rem 0.8rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .welcome-heading {
                font-size: 1.8rem;
            }

            .flag-corner {
                width: 50px;
            }
        }
    </style>
</head>

<body>

    <!-- Ethiopian Flag Decor -->
    <img src="https://www.tigraionline.com/tasset/images/flag-day-2017.jpg" alt="Ethiopian Flag"
        class="flag-corner flag-bottom-left">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1egTiW81nTHg6LU74SvXgw6J9rl3_IEm-9A&s"
        alt="Ethiopian Flag" class="flag-corner flag-bottom-right">

    <!-- Top Header -->
    <div class="top-images">
        <img src="<?php echo htmlspecialchars($owner_image); ?>" alt="Petros Tsibika" class="owner-img"
            onerror="this.src='https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEh7Fet0x04GIhGqNbWCs0jykU1g3Qjj-473QWf1Okmtfk9mrzl3BTKByiJRk9lxDCEx8eoBO3C3Lrh7RGm_0mUxtDdCUvLT4AlNgaF16lBzJmFFxYEUX7y9zuYbbvtEhKtzQst2WjGiVMVRsrANEQCKhsawKx9jCYhKZT7jtTcEoDZQm6SOysuY0IBPI2WA/w180-h320/photo_2026-04-18_21-55-17.jpg'">
        <div class="brand-badge">
            <h1>SWE DEVELOPER</h1>
            <span>PETROS TSIBIKA</span>
        </div>
        <img src="<?php echo htmlspecialchars($owner_image); ?>" alt="Petros Tsibika" class="owner-img"
            onerror="this.src='https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEh7Fet0x04GIhGqNbWCs0jykU1g3Qjj-473QWf1Okmtfk9mrzl3BTKByiJRk9lxDCEx8eoBO3C3Lrh7RGm_0mUxtDdCUvLT4AlNgaF16lBzJmFFxYEUX7y9zuYbbvtEhKtzQst2WjGiVMVRsrANEQCKhsawKx9jCYhKZT7jtTcEoDZQm6SOysuY0IBPI2WA/w180-h320/photo_2026-04-18_21-55-17.jpg'">
    </div>

    <!-- Navigation Bar -->
    <nav class="nav-bar">
        <a href="?page=home" class="nav-btn <?php echo $page === 'home' ? 'active' : ''; ?>">Home</a>
        <a href="?page=about" class="nav-btn <?php echo $page === 'about' ? 'active' : ''; ?>">About Me</a>
        <a href="?page=services" class="nav-btn <?php echo $page === 'services' ? 'active' : ''; ?>">Skills &
            Languages</a>
        <a href="?page=gallery" class="nav-btn <?php echo $page === 'gallery' ? 'active' : ''; ?>">Real Projects</a>
        <a href="?page=contact" class="nav-btn <?php echo $page === 'contact' ? 'active' : ''; ?>">Contact Us</a>
    </nav>

    <!-- University Cover Banner -->
    <img src="https://media.licdn.com/dms/image/v2/C4E1BAQF-M1LWk9zBeA/company-background_10000/company-background_10000/0/1653045805742/mekdela_amba_university_mau_cover?e=2147483647&v=beta&t=I-DBlRDgkMAY2xEkR5mZzWIDg06J1gqNsXMno2mbXqU"
        alt="Cover" class="full-width-img">

    <!-- ================= HOME PAGE ================= -->
    <?php if ($page === 'home'): ?>
        <div class="hero-owner-container">
            <img src="<?php echo htmlspecialchars($owner_image); ?>" alt="Petros Tsibika SWE Developer"
                class="hero-owner-img"
                onerror="this.src='https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEh7Fet0x04GIhGqNbWCs0jykU1g3Qjj-473QWf1Okmtfk9mrzl3BTKByiJRk9lxDCEx8eoBO3C3Lrh7RGm_0mUxtDdCUvLT4AlNgaF16lBzJmFFxYEUX7y9zuYbbvtEhKtzQst2WjGiVMVRsrANEQCKhsawKx9jCYhKZT7jtTcEoDZQm6SOysuY0IBPI2WA/w180-h320/photo_2026-04-18_21-55-17.jpg'">
        </div>

        <h2 class="welcome-heading">PETROS TSIBIKA | SOFTWARE ENGINEER</h2>
        <p class="sub-welcome">Full-Stack Developer • Video Editor • Visual Media Creator</p>

        <!-- Languages & Core Tech Bar (Added to Home Page) -->
        <div class="languages-section">
            <h2 style="text-align: center; color: #f7b731; font-size: 1.8rem; margin-bottom: 0.5rem;">Core Programming
                Languages & Technologies</h2>
            <p style="text-align: center; color: #999; margin-bottom: 1.5rem;">Primary development languages utilized in
                production software and scalable backends</p>

            <div class="languages-grid">
                <div class="lang-card">
                    <span class="lang-icon">⚡</span>
                    <div class="lang-title">Node.js</div>
                    <div class="lang-level">Server Runtimes & APIs</div>
                </div>
                <div class="lang-card">
                    <span class="lang-icon">🟨</span>
                    <div class="lang-title">JavaScript</div>
                    <div class="lang-level">ES6+ / Asynchronous</div>
                </div>
                <div class="lang-card">
                    <span class="lang-icon">🔷</span>
                    <div class="lang-title">TypeScript</div>
                    <div class="lang-level">Typed Applications</div>
                </div>
                <div class="lang-card">
                    <span class="lang-icon">🐍</span>
                    <div class="lang-title">Python</div>
                    <div class="lang-level">Backend & Automation</div>
                </div>
                <div class="lang-card">
                    <span class="lang-icon">⚛️</span>
                    <div class="lang-title">React</div>
                    <div class="lang-level">Frontend Web Apps</div>
                </div>
                <div class="lang-card">
                    <span class="lang-icon">🐘</span>
                    <div class="lang-title">PHP / SQL</div>
                    <div class="lang-level">Database & Servers</div>
                </div>
            </div>
        </div>

        <!-- Slider Section -->
        <div class="slider-container">
            <div class="slider" id="slider">
                <div class="slide">
                    <img src="https://images.pexels.com/photos/1181675/pexels-photo-1181675.jpeg?auto=compress&cs=tinysrgb&w=1200"
                        alt="Full-Stack Dev">
                    <div class="slide-caption">💻 Full-Stack Software Engineering (Node.js, React, APIs)</div>
                </div>
                <div class="slide">
                    <img src="https://images.pexels.com/photos/39284/macbook-apple-imac-computer-39284.jpeg?auto=compress&cs=tinysrgb&w=1200"
                        alt="Editing">
                    <div class="slide-caption">🎬 High-End Professional Video Editing & VFX</div>
                </div>
                <div class="slide">
                    <img src="https://images.pexels.com/photos/257904/pexels-photo-257904.jpeg?auto=compress&cs=tinysrgb&w=1200"
                        alt="Design">
                    <div class="slide-caption">🎨 High-Impact Branding & Graphic Identity</div>
                </div>
            </div>
            <button class="slider-btn prev" id="prev">❮</button>
            <button class="slider-btn next" id="next">❯</button>
        </div>

        <div class="desc-boxes">
            <div class="desc-card">
                <h3 style="color: #f7b731; margin-bottom: 0.6rem;">⚡ Backend Systems & APIs</h3>
                <p>Developing scalable Node.js microservices, secure authentication layers, database query pipelines, and
                    RESTful architectures.</p>
            </div>
            <div class="desc-card">
                <h3 style="color: #f7b731; margin-bottom: 0.6rem;">🖥️ Modern Frontend Solutions</h3>
                <p>Crafting reactive, mobile-first web user interfaces utilizing React, modern JavaScript, and clean
                    component architecture.</p>
            </div>
            <div class="desc-card">
                <h3 style="color: #f7b731; margin-bottom: 0.6rem;">🎥 Multimedia & Growth Production</h3>
                <p>Bringing code to life with professional video editing, motion graphics, and audience retention strategies
                    for digital channels.</p>
            </div>
        </div>

        <!-- ================= ABOUT PAGE ================= -->
    <?php elseif ($page === 'about'): ?>
        <section>
            <div class="section-title">About Me</div>
            <div style="display: flex; flex-wrap: wrap; gap: 2.5rem; align-items: center;">
                <div style="flex: 1; min-width: 300px;">
                    <p>I am <strong>Petros Tsibika</strong>, a professional <strong>Software Engineer (SWE)</strong> and
                        Full-Stack Developer specializing in <strong>Node.js, JavaScript, TypeScript, and modern web
                            architectures</strong>.</p>

                    <p style="margin-top: 1rem;">With strong fundamentals in computer science and backend engineering, I
                        focus on building robust, scalable web applications, designing efficient database schemas, and
                        writing clean, maintainable code. My technical stack centers around Node.js, Express, React, SQL,
                        and Python.</p>

                    <p style="margin-top: 1rem;">Complementing my software engineering career, I bring over 5+ years of
                        digital media production expertise—delivering premier video editing, motion graphics, and brand
                        identity design. This unique combination allows me to engineer high-performance platforms that are
                        both technically rock-solid and visually world-class.</p>
                </div>
                <div style="flex: 1; min-width: 280px; text-align: center;">
                    <img src="<?php echo htmlspecialchars($owner_image); ?>" alt="Petros Tsibika SWE"
                        style="width: 100%; max-width: 380px; border-radius: 20px; border: 3px solid #f7b731; box-shadow: 0 10px 30px rgba(0,0,0,0.6);"
                        onerror="this.src='https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEh7Fet0x04GIhGqNbWCs0jykU1g3Qjj-473QWf1Okmtfk9mrzl3BTKByiJRk9lxDCEx8eoBO3C3Lrh7RGm_0mUxtDdCUvLT4AlNgaF16lBzJmFFxYEUX7y9zuYbbvtEhKtzQst2WjGiVMVRsrANEQCKhsawKx9jCYhKZT7jtTcEoDZQm6SOysuY0IBPI2WA/w180-h320/photo_2026-04-18_21-55-17.jpg'">
                </div>
            </div>
        </section>

        <!-- ================= SKILLS & SERVICES PAGE ================= -->
    <?php elseif ($page === 'services'): ?>
        <section>
            <div class="section-title">Software Engineering Languages & Tech Matrix</div>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; margin-top: 2rem;">

                <!-- Category 1: Programming Languages -->
                <div class="skills-category">
                    <h3>💻 Programming & Scripting Languages</h3>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>JavaScript (ES6+)</span><span>95%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 95%;"></div>
                        </div>
                    </div>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>TypeScript</span><span>85%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 85%;"></div>
                        </div>
                    </div>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>Python</span><span>80%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 80%;"></div>
                        </div>
                    </div>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>PHP & SQL</span><span>85%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 85%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Category 2: Backend & Frameworks -->
                <div class="skills-category">
                    <h3>⚡ Backend & Architecture</h3>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>Node.js / Express</span><span>92%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 92%;"></div>
                        </div>
                    </div>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>RESTful API Architecture</span><span>90%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 90%;"></div>
                        </div>
                    </div>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>MySQL / PostgreSQL / MongoDB</span><span>82%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 82%;"></div>
                        </div>
                    </div>

                    <div class="skill-bar-container">
                        <div class="skill-label-row"><span>Git, GitHub & CI/CD</span><span>88%</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: 88%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services Cards Grid -->
            <h2 style="color: #f7b731; margin-top: 3rem; font-size: 1.8rem;">Engineering & Creative Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <img src="https://images.pexels.com/photos/1181263/pexels-photo-1181263.jpeg?auto=compress&cs=tinysrgb&w=400"
                        alt="Backend Development">
                    <h3>⚡ Node.js Backend & API Engineering</h3>
                    <p>Architecting production-ready RESTful APIs with Node.js and Express.js, featuring rate limiting, JWT
                        authentication, and database optimization.</p>
                    <div class="tech-tags">
                        <span class="tech-tag">Node.js</span>
                        <span class="tech-tag">Express.js</span>
                        <span class="tech-tag">REST APIs</span>
                    </div>
                </div>

                <div class="service-card">
                    <img src="https://images.pexels.com/photos/1779487/pexels-photo-1779487.jpeg?auto=compress&cs=tinysrgb&w=400"
                        alt="Full-Stack React Apps">
                    <h3>💻 Full-Stack Web Development</h3>
                    <p>Developing scalable web applications connecting React frontends with asynchronous Node.js
                        microservices and SQL/NoSQL databases.</p>
                    <div class="tech-tags">
                        <span class="tech-tag">React</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">TypeScript</span>
                    </div>
                </div>

                <div class="service-card">
                    <img src="https://images.pexels.com/photos/270404/pexels-photo-270404.jpeg?auto=compress&cs=tinysrgb&w=400"
                        alt="Video Production">
                    <h3>🎬 Video Editing & Motion Graphics</h3>
                    <p>High-end pacing, color grading, sound engineering, and visual effects built to maximize social reach
                        and viewer retention.</p>
                    <div class="tech-tags">
                        <span class="tech-tag">Premiere Pro</span>
                        <span class="tech-tag">After Effects</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= GALLERY / REAL PAGE ================= -->
    <?php elseif ($page === 'gallery'): ?>
        <section>
            <div class="section-title">Software & Creative</div>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="https://images.pexels.com/photos/577585/pexels-photo-577585.jpeg?auto=compress&cs=tinysrgb&w=400"
                        alt="Node.js API Service">
                    <h3>⚡ Node.js & Express RESTful API</h3>
                    <p>Designed a high-throughput backend service featuring token authorization, dynamic SQL queries, and
                        error handling middleware.</p>
                    <div class="tech-tags">
                        <span class="tech-tag">Node.js</span>
                        <span class="tech-tag">Express</span>
                        <span class="tech-tag">PostgreSQL</span>
                    </div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg?auto=compress&cs=tinysrgb&w=400"
                        alt="Full Stack App">
                    <h3>💻 Real-Time Full-Stack Application</h3>
                    <p>Modern React user interface paired with a Node.js runtime and database backend for responsive live
                        data management.</p>
                    <div class="tech-tags">
                        <span class="tech-tag">React</span>
                        <span class="tech-tag">Node.js</span>
                        <span class="tech-tag">REST</span>
                    </div>
                </div>

                <div class="gallery-item">
                    <img src="https://picsum.photos/id/101/400/250" alt="YouTube Production">
                    <h3>🎬 Commercial Video & Motion Reel</h3>
                    <p>High-retention editing showcase featuring kinetic typography, custom sound design, and color grading.
                    </p>
                    <div class="tech-tags">
                        <span class="tech-tag">Motion Graphics</span>
                        <span class="tech-tag">Video Editing</span>
                    </div>
                </div>

                <div class="gallery-item">
                    <img src="https://picsum.photos/id/106/400/250" alt="Brand Identity Pack">
                    <h3>🎨 Visual Brand Identity Suite</h3>
                    <p>Comprehensive visual branding package including typography, high-CTR thumbnails, vector logos, and
                        social banners.</p>
                    <div class="tech-tags">
                        <span class="tech-tag">Branding</span>
                        <span class="tech-tag">Photoshop</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= CONTACT PAGE ================= -->
    <?php elseif ($page === 'contact'): ?>
        <section>
            <div class="section-title">Contact & Inquiries</div>
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h3 style="color:#f7b731;">📧 Email:</h3>
                    <p style="margin-bottom: 1.2rem;">petrostsibika@gmail.com</p>

                    <h3 style="color:#f7b731;">📞 Phone:</h3>
                    <p style="margin-bottom: 1.2rem;">+251-973402670</p>

                    <h3 style="color:#f7b731;">🌐 Connect With Me:</h3>
                    <div class="social-links">
                        <a href="https://github.com" target="_blank" rel="noopener noreferrer" class="social-icon github">💻
                            GitHub</a>
                        <a href="https://www.youtube.com/@EthioTv" target="_blank" rel="noopener noreferrer"
                            class="social-icon youtube">▶ YouTube</a>
                        <a href="https://facebook.com/pitertech2" target="_blank" rel="noopener noreferrer"
                            class="social-icon facebook">📘 Facebook</a>
                        <a href="https://t.me/Melkuts688" target="_blank" rel="noopener noreferrer"
                            class="social-icon telegram">✈ Telegram</a>
                        <a href="https://www.tiktok.com/@happ_love566" target="_blank" rel="noopener noreferrer"
                            class="social-icon tiktok">🎵 TikTok</a>
                    </div>
                </div>

                <div class="contact-form">
                    <h3 style="color:#f7b731; margin-bottom: 0.5rem;">Send a Direct Message</h3>
                    <p style="color: #999; margin-bottom: 1rem; font-size: 0.9rem;">Available for software engineering
                        contracts, web development, and media projects.</p>
                    <?php echo $form_message; ?>
                    <form method="POST" action="?page=contact">
                        <input type="text" name="name" placeholder="Your Name *" required>
                        <input type="email" name="email" placeholder="Your Email *" required>
                        <textarea name="message" rows="5" placeholder="Project details or message... *" required></textarea>
                        <button type="submit" name="submit_contact" class="submit-btn">Send Message 🚀</button>
                    </form>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Bottom Banner -->
    <img src="https://media.licdn.com/dms/image/v2/C4E1BAQF-M1LWk9zBeA/company-background_10000/company-background_10000/0/1653045805742/mekdela_amba_university_mau_cover?e=2147483647&v=beta&t=I-DBlRDgkMAY2xEkR5mZzWIDg06J1gqNsXMno2mbXqU"
        alt="Cover" class="full-width-img">

    <footer>
        <p>© <?php echo date('Y'); ?> Petros Tsibika — SWE Software Engineer & Full-Stack Developer.</p>
        <p style="color: #666; margin-top: 0.3rem; font-size: 0.85rem;">📍 Ethiopia | Available for remote engineering
            worldwide</p>
    </footer>

    <script>
        const slider = document.getElementById('slider');
        if (slider) {
            const slides = slider.querySelectorAll('.slide');
            const prevBtn = document.getElementById('prev');
            const nextBtn = document.getElementById('next');
            let index = 0;
            const total = slides.length;

            function updateSlider() { slider.style.transform = `translateX(-${index * 100}%)`; }
            function nextSlide() { index = (index + 1) % total; updateSlider(); }
            function prevSlide() { index = (index - 1 + total) % total; updateSlider(); }

            if (nextBtn && prevBtn) {
                nextBtn.addEventListener('click', nextSlide);
                prevBtn.addEventListener('click', prevSlide);
            }
            setInterval(nextSlide, 5000);
        }
    </script>
</body>

</html>
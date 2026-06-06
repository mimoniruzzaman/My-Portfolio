@extends('layouts.app')
@section('content')

<!-- ===============
 All Hero Section 
================ -->
<section id="home" class="section">
            <!-- Animated Background -->
            <div class="hero-bg">
                <div class="hero-orb hero-orb-1"></div>
                <div class="hero-orb hero-orb-2"></div>
                <div class="hero-orb hero-orb-3"></div>
                <div class="hero-grid"></div>
            </div>

            <div class="container">
                <div class="hero-content">
                    <!-- Left: Text -->
                    <div class="hero-text-area">
                        <div
                            class="hero-badge"
                            data-aos="fade-down"
                            data-aos-duration="800"
                        >
                            <span class="dot"></span>
                            Available for freelance work
                        </div>

                        <h1
                            class="hero-title"
                            data-aos="fade-up"
                            data-aos-duration="900"
                            data-aos-delay="100"
                        >
                            Hi, I'm
                            <span class="hero-title-gradient"
                                >Mi Moniruzzaman</span
                            >
                        </h1>

                        <p
                            class="hero-role"
                            data-aos="fade-up"
                            data-aos-duration="900"
                            data-aos-delay="200"
                        >
                            Full Stack Developer & UI/UX Enthusiast
                        </p>

                        <p
                            class="hero-desc"
                            data-aos="fade-up"
                            data-aos-duration="900"
                            data-aos-delay="300"
                        >
                            I craft modern, scalable web applications with clean
                            code and intuitive user experiences. Specializing in
                            Laravel, Vue.js, and building products that make a
                            difference.
                        </p>

                        <div
                            class="hero-cta"
                            data-aos="fade-up"
                            data-aos-duration="900"
                            data-aos-delay="400"
                        >
                            <a href="#projects" class="btn-primary">
                                <i class="bx bx-rocket"></i> View Projects
                            </a>
                            <a href="#contact" class="btn-outline">
                                <i class="bx bx-message-rounded"></i> Hire Me
                            </a>
                        </div>

                        <div
                            class="hero-socials"
                            data-aos="fade-up"
                            data-aos-duration="900"
                            data-aos-delay="500"
                        >
                            <a href="#" class="social-icon" aria-label="GitHub"
                                ><i class="bx bxl-github"></i
                            ></a>
                            <a
                                href="#"
                                class="social-icon"
                                aria-label="LinkedIn"
                                ><i class="bx bxl-linkedin"></i
                            ></a>
                            <a href="#" class="social-icon" aria-label="Twitter"
                                ><i class="bx bxl-twitter"></i
                            ></a>
                            <a
                                href="#"
                                class="social-icon"
                                aria-label="Dribbble"
                                ><i class="bx bxl-dribbble"></i
                            ></a>
                        </div>
                    </div>

                    <!-- Right: Image -->
                    <div
                        class="hero-image-area"
                        data-aos="zoom-in"
                        data-aos-duration="1000"
                        data-aos-delay="200"
                    >
                        <div class="hero-image-wrapper">
                            <div class="hero-image-ring"></div>
                            <div class="hero-image-ring-2"></div>
                            <div class="hero-image-frame">
                                <!-- Replace with: <img src="{{ asset('img/profile.jpg') }}" alt="Alex Morgan"> -->
                                <img
                                    src="images/mimoniruzzaman.png"
                                    alt="Mi Moniruzzaman"
                                />
                                <div class="hero-image-placeholder">
                                    <i class="bx bxs-user"></i>
                                </div>
                            </div>

                            <!-- Floating Cards -->
                            <div class="hero-floating-card">
                                <div class="float-card-icon blue">
                                    <i class="bx bx-code-alt"></i>
                                </div>
                                <div class="float-card-text">
                                    <strong>50+ Projects</strong>
                                    <span>Delivered</span>
                                </div>
                            </div>

                            <div class="hero-floating-card">
                                <div class="float-card-icon purple">
                                    <i class="bx bx-star"></i>
                                </div>
                                <div class="float-card-text">
                                    <strong>5★ Rating</strong>
                                    <span>Client Reviews</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="scroll-indicator">
                <div class="scroll-mouse"></div>
                <span>Scroll</span>
            </div>
</section>

        <!-- ===========================
         ABOUT SECTION
    =========================== -->
        <section id="about" class="section">
            <div class="container">
                <div class="about-grid">
                    <!-- Image -->
                    <div
                        class="about-image-area"
                        data-aos="fade-right"
                        data-aos-duration="1000"
                    >
                        <div class="about-image-decoration"></div>
                        <div class="about-image-decoration-2"></div>
                        <div class="about-image-container">
                            <img
                                src="images/mimoniruzzaman.png"
                                alt="About Alex"
                            />
                            <div class="about-image-placeholder">
                                <i class="bx bxs-user-detail"></i>
                            </div>
                        </div>
                        <div
                            class="about-experience-badge"
                            data-aos="zoom-in"
                            data-aos-delay="300"
                        >
                            <span class="number" data-count="5">0</span
                            ><span class="number">+</span>
                            <div class="label">Years Experience</div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div
                        class="about-content"
                        data-aos="fade-left"
                        data-aos-duration="1000"
                    >
                        <div class="section-header">
                            <div class="section-tag">About Me</div>
                            <h2 class="section-title">
                                Passionate about
                                <span>crafting digital</span> experiences
                            </h2>
                            <div class="divider left"></div>
                        </div>

                        <p class="about-desc">
                            I'm a Full Stack Web Developer with over 5 years of
                            professional experience building scalable,
                            high-performance web applications. I specialize in
                            the PHP/Laravel ecosystem paired with modern
                            JavaScript frameworks.
                        </p>
                        <p class="about-desc">
                            My passion lies at the intersection of clean code
                            and beautiful design — I believe that great software
                            is both technically excellent and delightful to use.
                            I work collaboratively, communicate clearly, and
                            deliver on time.
                        </p>

                        <div class="about-highlights">
                            <div class="highlight-item">
                                <i class="bx bx-check-circle"></i>
                                Laravel & PHP Expert
                            </div>
                            <div class="highlight-item">
                                <i class="bx bx-check-circle"></i>
                                Vue.js & React Developer
                            </div>
                            <div class="highlight-item">
                                <i class="bx bx-check-circle"></i>
                                RESTful API Design
                            </div>
                            <div class="highlight-item">
                                <i class="bx bx-check-circle"></i>
                                Database Architecture
                            </div>
                            <div class="highlight-item">
                                <i class="bx bx-check-circle"></i>
                                UI/UX Principles
                            </div>
                            <div class="highlight-item">
                                <i class="bx bx-check-circle"></i>
                                Cloud & DevOps Basics
                            </div>
                        </div>

                        <div
                            class="about-stats"
                            data-aos="fade-up"
                            data-aos-delay="200"
                        >
                            <div class="stat-card">
                                <span class="stat-number" data-count="50"
                                    >0</span
                                ><span class="stat-number gradient-text"
                                    >+</span
                                >
                                <div class="stat-label">Projects Completed</div>
                            </div>
                            <div class="stat-card">
                                <span class="stat-number" data-count="30"
                                    >0</span
                                ><span class="stat-number gradient-text"
                                    >+</span
                                >
                                <div class="stat-label">Happy Clients</div>
                            </div>
                            <div class="stat-card">
                                <span class="stat-number" data-count="10"
                                    >0</span
                                ><span class="stat-number gradient-text"
                                    >k+</span
                                >
                                <div class="stat-label">Hours Coded</div>
                            </div>
                        </div>

                        <div style="margin-top: 32px">
                            <a
                                href="#contact"
                                class="btn-primary"
                                data-aos="fade-up"
                                data-aos-delay="300"
                            >
                                <i class="bx bx-download"></i> Download CV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===========================
         SKILLS SECTION
    =========================== -->
        <section id="skills" class="section">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <div class="section-tag">My Skills</div>
                    <h2 class="section-title">
                        Technologies I <span>Work With</span>
                    </h2>
                    <div class="divider"></div>
                    <p class="section-subtitle" style="margin-top: 16px">
                        A curated set of skills I've honed over years of
                        professional development.
                    </p>
                </div>

                <div class="skills-grid">
                    <!-- Frontend -->
                    <div
                        class="skill-category-card"
                        data-aos="fade-up"
                        data-aos-delay="100"
                    >
                        <div class="skill-category-header">
                            <div class="skill-category-icon icon-blue">
                                <i class="bx bx-code-alt"></i>
                            </div>
                            <div class="skill-category-title">
                                Frontend Development
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">HTML5 / CSS3</span>
                                <span class="skill-percent">95%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-fill" data-width="95"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name"
                                    >JavaScript (ES6+)</span
                                >
                                <span class="skill-percent">90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-fill" data-width="90"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">Vue.js</span>
                                <span class="skill-percent">85%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-fill" data-width="85"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">React.js</span>
                                <span class="skill-percent">78%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-fill" data-width="78"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Backend -->
                    <div
                        class="skill-category-card"
                        data-aos="fade-up"
                        data-aos-delay="200"
                    >
                        <div class="skill-category-header">
                            <div class="skill-category-icon icon-purple">
                                <i class="bx bx-server"></i>
                            </div>
                            <div class="skill-category-title">
                                Backend Development
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">PHP 8.x</span>
                                <span class="skill-percent">92%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill alt"
                                    data-width="92"
                                ></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">Laravel</span>
                                <span class="skill-percent">90%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill alt"
                                    data-width="90"
                                ></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name"
                                    >Node.js / Express</span
                                >
                                <span class="skill-percent">75%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill alt"
                                    data-width="75"
                                ></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name"
                                    >REST API / GraphQL</span
                                >
                                <span class="skill-percent">88%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill alt"
                                    data-width="88"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <!-- Database -->
                    <div
                        class="skill-category-card"
                        data-aos="fade-up"
                        data-aos-delay="300"
                    >
                        <div class="skill-category-header">
                            <div class="skill-category-icon icon-green">
                                <i class="bx bx-data"></i>
                            </div>
                            <div class="skill-category-title">
                                Database & Storage
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">MySQL / MariaDB</span>
                                <span class="skill-percent">88%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill green"
                                    data-width="88"
                                ></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">PostgreSQL</span>
                                <span class="skill-percent">80%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill green"
                                    data-width="80"
                                ></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">MongoDB</span>
                                <span class="skill-percent">72%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill green"
                                    data-width="72"
                                ></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span class="skill-name">Redis</span>
                                <span class="skill-percent">70%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill green"
                                    data-width="70"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <!-- Tools -->
                    <div
                        class="skill-category-card"
                        data-aos="fade-up"
                        data-aos-delay="400"
                    >
                        <div class="skill-category-header">
                            <div class="skill-category-icon icon-orange">
                                <i class="bx bx-wrench"></i>
                            </div>
                            <div class="skill-category-title">
                                Tools & Technologies
                            </div>
                        </div>
                        <div style="margin-bottom: 20px">
                            <div class="skill-info" style="margin-bottom: 8px">
                                <span class="skill-name">Git & GitHub</span>
                                <span class="skill-percent">95%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill orange"
                                    data-width="95"
                                ></div>
                            </div>
                        </div>
                        <div style="margin-bottom: 20px">
                            <div class="skill-info" style="margin-bottom: 8px">
                                <span class="skill-name">Docker & Linux</span>
                                <span class="skill-percent">75%</span>
                            </div>
                            <div class="skill-bar">
                                <div
                                    class="skill-fill orange"
                                    data-width="75"
                                ></div>
                            </div>
                        </div>
                        <div class="tech-tags">
                            <span class="tech-tag">Figma</span>
                            <span class="tech-tag">VS Code</span>
                            <span class="tech-tag">Postman</span>
                            <span class="tech-tag">AWS S3</span>
                            <span class="tech-tag">CI/CD</span>
                            <span class="tech-tag">Jira</span>
                            <span class="tech-tag">Vite</span>
                            <span class="tech-tag">npm/yarn</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===========================
         PROJECTS SECTION
    =========================== -->

        <section id="projects" class="section">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <div class="section-tag">My Work</div>
                    <h2 class="section-title">
                        Featured <span>Projects</span>
                    </h2>
                    <div class="divider"></div>
                    <p class="section-subtitle" style="margin-top: 16px">
                        A selection of projects I've built that showcase my
                        capabilities and attention to detail.
                    </p>
                </div>

                <div class="projects-grid">
                    <!-- Project 1 -->
                    <div
                        class="project-card"
                        data-aos="fade-up"
                        data-aos-delay="100"
                    >
                        <div class="project-image">
                            <div class="project-image-placeholder p1">🛒</div>
                            <div class="project-overlay">
                                <a
                                    href="#"
                                    class="overlay-btn"
                                    title="Live Demo"
                                    ><i class="bx bx-link-external"></i
                                ></a>
                                <a href="#" class="overlay-btn" title="GitHub"
                                    ><i class="bx bxl-github"></i
                                ></a>
                            </div>
                        </div>
                        <div class="project-body">
                            <div class="project-tags">
                                <span class="project-tag blue">Laravel</span>
                                <span class="project-tag purple">Vue.js</span>
                                <span class="project-tag green">MySQL</span>
                            </div>
                            <h3 class="project-title">E-Commerce Platform</h3>
                            <p class="project-desc">
                                A full-featured e-commerce solution with cart,
                                payments via Stripe, real-time inventory, and an
                                admin dashboard.
                            </p>
                            <div class="project-links">
                                <a href="#" class="project-link-btn"
                                    ><i class="bx bx-link-external"></i> Live
                                    Demo</a
                                >
                                <a href="#" class="project-link-btn outline"
                                    ><i class="bx bxl-github"></i> GitHub</a
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Project 2 -->
                    <div
                        class="project-card"
                        data-aos="fade-up"
                        data-aos-delay="200"
                    >
                        <div class="project-image">
                            <div class="project-image-placeholder p2">📋</div>
                            <div class="project-overlay">
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bx-link-external"></i
                                ></a>
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bxl-github"></i
                                ></a>
                            </div>
                        </div>
                        <div class="project-body">
                            <div class="project-tags">
                                <span class="project-tag blue">Laravel</span>
                                <span class="project-tag cyan">REST API</span>
                                <span class="project-tag orange">React</span>
                            </div>
                            <h3 class="project-title">
                                Project Management SaaS
                            </h3>
                            <p class="project-desc">
                                A Jira-inspired task manager with team
                                collaboration, role-based access, Kanban boards,
                                and real-time updates.
                            </p>
                            <div class="project-links">
                                <a href="#" class="project-link-btn"
                                    ><i class="bx bx-link-external"></i> Live
                                    Demo</a
                                >
                                <a href="#" class="project-link-btn outline"
                                    ><i class="bx bxl-github"></i> GitHub</a
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Project 3 -->
                    <div
                        class="project-card"
                        data-aos="fade-up"
                        data-aos-delay="300"
                    >
                        <div class="project-image">
                            <div class="project-image-placeholder p3">🏥</div>
                            <div class="project-overlay">
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bx-link-external"></i
                                ></a>
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bxl-github"></i
                                ></a>
                            </div>
                        </div>
                        <div class="project-body">
                            <div class="project-tags">
                                <span class="project-tag green">Laravel</span>
                                <span class="project-tag purple">Livewire</span>
                                <span class="project-tag blue">Alpine.js</span>
                            </div>
                            <h3 class="project-title">
                                Hospital Management System
                            </h3>
                            <p class="project-desc">
                                Comprehensive HMS covering patient records,
                                appointment booking, billing, and doctor
                                scheduling.
                            </p>
                            <div class="project-links">
                                <a href="#" class="project-link-btn"
                                    ><i class="bx bx-link-external"></i> Live
                                    Demo</a
                                >
                                <a href="#" class="project-link-btn outline"
                                    ><i class="bx bxl-github"></i> GitHub</a
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Project 4 -->
                    <div
                        class="project-card"
                        data-aos="fade-up"
                        data-aos-delay="100"
                    >
                        <div class="project-image">
                            <div class="project-image-placeholder p4">📊</div>
                            <div class="project-overlay">
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bx-link-external"></i
                                ></a>
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bxl-github"></i
                                ></a>
                            </div>
                        </div>
                        <div class="project-body">
                            <div class="project-tags">
                                <span class="project-tag orange">Node.js</span>
                                <span class="project-tag cyan">MongoDB</span>
                                <span class="project-tag purple">Vue.js</span>
                            </div>
                            <h3 class="project-title">Analytics Dashboard</h3>
                            <p class="project-desc">
                                Real-time analytics platform with dynamic
                                charts, user segmentation, funnel analysis, and
                                exportable reports.
                            </p>
                            <div class="project-links">
                                <a href="#" class="project-link-btn"
                                    ><i class="bx bx-link-external"></i> Live
                                    Demo</a
                                >
                                <a href="#" class="project-link-btn outline"
                                    ><i class="bx bxl-github"></i> GitHub</a
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Project 5 -->
                    <div
                        class="project-card"
                        data-aos="fade-up"
                        data-aos-delay="200"
                    >
                        <div class="project-image">
                            <div class="project-image-placeholder p5">💬</div>
                            <div class="project-overlay">
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bx-link-external"></i
                                ></a>
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bxl-github"></i
                                ></a>
                            </div>
                        </div>
                        <div class="project-body">
                            <div class="project-tags">
                                <span class="project-tag blue">Laravel</span>
                                <span class="project-tag green"
                                    >WebSockets</span
                                >
                                <span class="project-tag orange">Redis</span>
                            </div>
                            <h3 class="project-title">Real-Time Chat App</h3>
                            <p class="project-desc">
                                Group and private messaging app with file
                                sharing, read receipts, online presence, and
                                push notifications.
                            </p>
                            <div class="project-links">
                                <a href="#" class="project-link-btn"
                                    ><i class="bx bx-link-external"></i> Live
                                    Demo</a
                                >
                                <a href="#" class="project-link-btn outline"
                                    ><i class="bx bxl-github"></i> GitHub</a
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Project 6 -->
                    <div
                        class="project-card"
                        data-aos="fade-up"
                        data-aos-delay="300"
                    >
                        <div class="project-image">
                            <div class="project-image-placeholder p6">🌐</div>
                            <div class="project-overlay">
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bx-link-external"></i
                                ></a>
                                <a href="#" class="overlay-btn"
                                    ><i class="bx bxl-github"></i
                                ></a>
                            </div>
                        </div>
                        <div class="project-body">
                            <div class="project-tags">
                                <span class="project-tag cyan"
                                    >Laravel API</span
                                >
                                <span class="project-tag purple"
                                    >React Native</span
                                >
                            </div>
                            <h3 class="project-title">
                                Travel Booking Mobile App
                            </h3>
                            <p class="project-desc">
                                Cross-platform mobile app for booking hotels and
                                flights, with interactive maps and itinerary
                                management.
                            </p>
                            <div class="project-links">
                                <a href="#" class="project-link-btn"
                                    ><i class="bx bx-link-external"></i> Live
                                    Demo</a
                                >
                                <a href="#" class="project-link-btn outline"
                                    ><i class="bx bxl-github"></i> GitHub</a
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===========================
         SERVICES SECTION
    =========================== -->

        <section id="services" class="section">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <div class="section-tag">What I Offer</div>
                    <h2 class="section-title">My <span>Services</span></h2>
                    <div class="divider"></div>
                    <p class="section-subtitle" style="margin-top: 16px">
                        Comprehensive digital solutions to help your business
                        thrive online.
                    </p>
                </div>

                <div class="services-grid">
                    <!-- Service 1 -->
                    <div
                        class="service-card"
                        data-aos="flip-left"
                        data-aos-duration="900"
                        data-aos-delay="100"
                    >
                        <div class="service-icon-wrapper icon-blue">
                            <i class="bx bx-code-block"></i>
                        </div>
                        <h3 class="service-title">Web Development</h3>
                        <p class="service-desc">
                            Modern, responsive websites and web apps built with
                            clean, maintainable code and optimal performance.
                        </p>
                        <ul class="service-list">
                            <li>Custom web applications</li>
                            <li>Progressive Web Apps (PWA)</li>
                            <li>Performance optimization</li>
                            <li>Cross-browser compatibility</li>
                        </ul>
                    </div>

                    <!-- Service 2 -->
                    <div
                        class="service-card"
                        data-aos="flip-left"
                        data-aos-duration="900"
                        data-aos-delay="200"
                    >
                        <div class="service-icon-wrapper icon-purple">
                            <i class="bx bxl-laravel"></i>
                        </div>
                        <h3 class="service-title">Laravel Development</h3>
                        <p class="service-desc">
                            Expert Laravel development for scalable, secure
                            backends — from MVPs to enterprise-grade platforms.
                        </p>
                        <ul class="service-list">
                            <li>Custom Laravel applications</li>
                            <li>Livewire & Inertia.js</li>
                            <li>Package development</li>
                            <li>Migration & refactoring</li>
                        </ul>
                    </div>

                    <!-- Service 3 -->
                    <div
                        class="service-card"
                        data-aos="flip-left"
                        data-aos-duration="900"
                        data-aos-delay="300"
                    >
                        <div class="service-icon-wrapper icon-green">
                            <i class="bx bx-transfer"></i>
                        </div>
                        <h3 class="service-title">API Development</h3>
                        <p class="service-desc">
                            Robust RESTful and GraphQL APIs with comprehensive
                            documentation, authentication, and versioning.
                        </p>
                        <ul class="service-list">
                            <li>REST & GraphQL APIs</li>
                            <li>Third-party integrations</li>
                            <li>API documentation</li>
                            <li>Webhook systems</li>
                        </ul>
                    </div>

                    <!-- Service 4 -->
                    <div
                        class="service-card"
                        data-aos="flip-left"
                        data-aos-duration="900"
                        data-aos-delay="100"
                    >
                        <div class="service-icon-wrapper icon-orange">
                            <i class="bx bx-palette"></i>
                        </div>
                        <h3 class="service-title">UI/UX Design</h3>
                        <p class="service-desc">
                            User-centred design that balances aesthetics with
                            usability — wireframes, prototypes, and
                            pixel-perfect implementation.
                        </p>
                        <ul class="service-list">
                            <li>UI/UX design in Figma</li>
                            <li>Design system creation</li>
                            <li>Responsive layouts</li>
                            <li>Accessibility (WCAG)</li>
                        </ul>
                    </div>

                    <!-- Service 5 -->
                    <div
                        class="service-card"
                        data-aos="flip-left"
                        data-aos-duration="900"
                        data-aos-delay="200"
                    >
                        <div
                            class="service-icon-wrapper"
                            style="
                                background: linear-gradient(
                                    135deg,
                                    #06b6d4,
                                    #3b82f6
                                );
                            "
                        >
                            <i class="bx bx-search-alt"></i>
                        </div>
                        <h3 class="service-title">SEO Optimization</h3>
                        <p class="service-desc">
                            Technical SEO, performance audits, and structured
                            data implementation to improve your search
                            visibility.
                        </p>
                        <ul class="service-list">
                            <li>Technical SEO audit</li>
                            <li>Page speed optimization</li>
                            <li>Schema markup</li>
                            <li>Core Web Vitals</li>
                        </ul>
                    </div>

                    <!-- Service 6 -->
                    <div
                        class="service-card"
                        data-aos="flip-left"
                        data-aos-duration="900"
                        data-aos-delay="300"
                    >
                        <div
                            class="service-icon-wrapper"
                            style="
                                background: linear-gradient(
                                    135deg,
                                    #f59e0b,
                                    #ef4444
                                );
                            "
                        >
                            <i class="bx bx-support"></i>
                        </div>
                        <h3 class="service-title">Maintenance & Support</h3>
                        <p class="service-desc">
                            Ongoing technical support, security patches, feature
                            updates, and proactive monitoring for peace of mind.
                        </p>
                        <ul class="service-list">
                            <li>Bug fixing & updates</li>
                            <li>Security monitoring</li>
                            <li>Server management</li>
                            <li>Monthly reporting</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===========================
         CONTACT SECTION
    =========================== -->

        <section id="contact" class="section">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <div class="section-tag">Get In Touch</div>
                    <h2 class="section-title">
                        Let's <span>Work Together</span>
                    </h2>
                    <div class="divider"></div>
                    <p class="section-subtitle" style="margin-top: 16px">
                        Have a project in mind? I'd love to hear about it. Let's
                        create something great.
                    </p>
                </div>

                <div class="contact-grid">
                    <!-- Info -->
                    <div
                        class="contact-info-area"
                        data-aos="fade-right"
                        data-aos-duration="1000"
                    >
                        <p class="contact-intro">
                            I'm currently open to new opportunities — freelance
                            projects, full-time roles, or just a friendly chat
                            about technology. My inbox is always open!
                        </p>

                        <div class="contact-info-cards">
                            <div class="contact-info-card">
                                <div class="contact-info-icon">
                                    <i class="bx bx-envelope"></i>
                                </div>
                                <div class="contact-info-text">
                                    <strong>Email</strong>
                                    <span>mimoniruzzaman43@gmail.com</span>
                                </div>
                            </div>
                            <div class="contact-info-card">
                                <div class="contact-info-icon">
                                    <i class="bx bx-phone"></i>
                                </div>
                                <div class="contact-info-text">
                                    <strong>Phone</strong>
                                    <span>+888 01793-359288</span>
                                </div>
                            </div>
                            <div class="contact-info-card">
                                <div class="contact-info-icon">
                                    <i class="bx bx-map"></i>
                                </div>
                                <div class="contact-info-text">
                                    <strong>Location</strong>
                                    <span>Dhaka,Tangail, Bangladesh — Available Remote</span>
                                </div>
                            </div>
                        </div>

                        <div class="contact-socials">
                            <a
                                href="#"
                                class="contact-social-btn"
                                aria-label="GitHub"
                                ><i class="bx bxl-github"></i
                            ></a>
                            <a
                                href="#"
                                class="contact-social-btn"
                                aria-label="LinkedIn"
                                ><i class="bx bxl-linkedin"></i
                            ></a>
                            <a
                                href="#"
                                class="contact-social-btn"
                                aria-label="Twitter"
                                ><i class="bx bxl-twitter"></i
                            ></a>
                            <a
                                href="#"
                                class="contact-social-btn"
                                aria-label="Dribbble"
                                ><i class="bx bxl-dribbble"></i
                            ></a>
                        </div>
                    </div>

                    <!-- Form -->
                    <div data-aos="fade-left" data-aos-duration="1000">
                        <div class="contact-form-wrapper">
                            <h3 class="form-title">Send a Message</h3>

                            <form id="contactForm" novalidate>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label" for="name"
                                            >Full Name *</label
                                        >
                                        <input
                                            type="text"
                                            id="name"
                                            class="form-control"
                                            placeholder="John Smith"
                                        />
                                        <div
                                            class="form-error-msg"
                                            id="nameError"
                                        >
                                            Please enter your name.
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="email"
                                            >Email Address *</label
                                        >
                                        <input
                                            type="email"
                                            id="email"
                                            class="form-control"
                                            placeholder="john@example.com"
                                        />
                                        <div
                                            class="form-error-msg"
                                            id="emailError"
                                        >
                                            Please enter a valid email.
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="subject"
                                        >Subject *</label
                                    >
                                    <input
                                        type="text"
                                        id="subject"
                                        class="form-control"
                                        placeholder="Project enquiry"
                                    />
                                    <div
                                        class="form-error-msg"
                                        id="subjectError"
                                    >
                                        Please enter a subject.
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="message"
                                        >Message *</label
                                    >
                                    <textarea
                                        id="message"
                                        class="form-control"
                                        placeholder="Tell me about your project..."
                                    ></textarea>
                                    <div
                                        class="form-error-msg"
                                        id="messageError"
                                    >
                                        Please enter your message (at least 20
                                        characters).
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="form-submit"
                                    id="submitBtn"
                                >
                                    <i class="bx bx-send"></i> Send Message
                                </button>

                                <div
                                    class="form-alert success"
                                    id="formSuccess"
                                >
                                    <i
                                        class="bx bx-check-circle"
                                        style="font-size: 1.3rem"
                                    ></i>
                                    Message sent! I'll be in touch shortly.
                                </div>
                                <div class="form-alert error" id="formError">
                                    <i
                                        class="bx bx-error-circle"
                                        style="font-size: 1.3rem"
                                    ></i>
                                    Something went wrong. Please try again.
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection
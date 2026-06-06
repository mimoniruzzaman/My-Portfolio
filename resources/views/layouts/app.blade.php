<!doctype html>
<html lang="en" data-theme="dark">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta
            name="description"
            content="Professional Portfolio - Full Stack Web Developer"
        />
        <title>Mi Moniruzzaman | Full Stack Developer</title>

        <!-- Google Fonts -->
        <!-- <link rel="preconnect" href="https://fonts.googleapis.com" />

        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap"
            rel="stylesheet"
        /> -->

        <!-- AOS - Animate On Scroll Library -->
        <link
            rel="stylesheet"
            href="https://unpkg.com/aos@2.3.4/dist/aos.css"
        />

        <!-- Boxicons -->
        <link
            rel="stylesheet"
            href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
        />
        <link rel="stylesheet" href="assets/css/style.css" />
    </head>
    <body>
        <!-- ===========================
         LOADING SCREEN
    =========================== -->
        <div id="loader">
            <div class="loader-logo">
                Mi Moniruzzaman <br /><span class="loader-logo-subtitle"
                    >Full Stack Developer</span
                >
            </div>

            <div class="loader-bar">
                <div class="loader-bar-fill"></div>
            </div>
        </div>

        <!-- Scroll Progress -->
        <div id="scroll-progress"></div>

        <!-- ===========================
         NAVIGATION Iclude
    =========================== -->
        @include('component.nav')

        <!-- ===========================
         HERO SECTION Yield
    =========================== -->
        @yield('content')

        <!-- ===========================
         FOOTER Include
    =========================== -->

        @include('component.footer')

        <!-- Scroll to Top Button -->
        <button id="scrollTopBtn" aria-label="Scroll to top">
            <i class="bx bx-up-arrow-alt"></i>
        </button>

        <!-- ===========================
         SCRIPTS
    =========================== -->

        <!-- AOS Library -->
        <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

        <!-- ========================
         Js Code
        =========================== -->

        <script>
            /* ============================================================
   PORTFOLIO JAVASCRIPT
   Alex Morgan | Full Stack Developer
============================================================ */

            /* ============================================================
           JAVASCRIPT
        ============================================================ */

            // ===========================
            // UTILITY: DOM helpers
            // ===========================
            const $ = (sel) => document.querySelector(sel);
            const $$ = (sel) => document.querySelectorAll(sel);

            // ===========================
            // 1. LOADER
            // ===========================
            window.addEventListener("load", () => {
                setTimeout(() => {
                    const loader = $("#loader");
                    loader.classList.add("hidden");
                    document.body.style.overflow = "";
                }, 1800);
            });

            // Prevent scroll during load
            document.body.style.overflow = "hidden";

            // ===========================
            // 2. THEME TOGGLE (Dark/Light)
            // ===========================
            const themeToggle = $("#themeToggle");
            const themeIcon = $("#themeIcon");
            const htmlEl = document.documentElement;

            // Load saved theme preference
            const savedTheme =
                localStorage.getItem("portfolio-theme") || "dark";
            htmlEl.setAttribute("data-theme", savedTheme);
            updateThemeIcon(savedTheme);

            themeToggle.addEventListener("click", () => {
                const current = htmlEl.getAttribute("data-theme");
                const next = current === "dark" ? "light" : "dark";
                htmlEl.setAttribute("data-theme", next);
                localStorage.setItem("portfolio-theme", next);
                updateThemeIcon(next);
            });

            function updateThemeIcon(theme) {
                themeIcon.className =
                    theme === "dark" ? "bx bx-moon" : "bx bx-sun";
            }

            // ===========================
            // 3. SCROLL PROGRESS BAR
            // ===========================
            const progressBar = $("#scroll-progress");

            window.addEventListener("scroll", updateProgress, {
                passive: true,
            });

            function updateProgress() {
                const scrollTop = window.pageYOffset;
                const docHeight =
                    document.documentElement.scrollHeight - window.innerHeight;
                const progress = (scrollTop / docHeight) * 100;
                progressBar.style.width = progress + "%";
            }

            // ===========================
            // 4. STICKY NAVBAR + SCROLL-TO-TOP
            // ===========================
            const navbar = $("#navbar");
            const scrollTopBtn = $("#scrollTopBtn");

            window.addEventListener("scroll", handleScroll, { passive: true });

            function handleScroll() {
                const scrollY = window.pageYOffset;

                // Sticky navbar
                if (scrollY > 50) {
                    navbar.classList.add("scrolled");
                } else {
                    navbar.classList.remove("scrolled");
                }

                // Scroll-to-top button
                if (scrollY > 400) {
                    scrollTopBtn.classList.add("visible");
                } else {
                    scrollTopBtn.classList.remove("visible");
                }

                // Active nav link
                updateActiveNavLink();
            }

            scrollTopBtn.addEventListener("click", () => {
                window.scrollTo({ top: 0, behavior: "smooth" });
            });

            // ===========================
            // 5. ACTIVE NAV LINK ON SCROLL
            // ===========================
            const sections = $$("section[id]");
            const navLinks = $$(".nav-links a, .mobile-menu a");

            function updateActiveNavLink() {
                const scrollPos = window.pageYOffset + 100;

                sections.forEach((section) => {
                    const top = section.offsetTop;
                    const height = section.offsetHeight;
                    const id = section.getAttribute("id");

                    if (scrollPos >= top && scrollPos < top + height) {
                        navLinks.forEach((link) => {
                            link.classList.remove("active");
                            if (link.getAttribute("href") === "#" + id) {
                                link.classList.add("active");
                            }
                        });
                    }
                });
            }

            // ===========================
            // 6. MOBILE HAMBURGER MENU
            // ===========================
            const hamburger = $("#hamburger");
            const mobileMenu = $("#mobileMenu");
            const menuOverlay = $("#menuOverlay");

            function openMobileMenu() {
                hamburger.classList.add("active");
                mobileMenu.classList.add("open");
                menuOverlay.classList.add("open");
                document.body.style.overflow = "hidden";
            }

            function closeMobileMenu() {
                hamburger.classList.remove("active");
                mobileMenu.classList.remove("open");
                menuOverlay.classList.remove("open");
                document.body.style.overflow = "";
            }

            hamburger.addEventListener("click", () => {
                if (mobileMenu.classList.contains("open")) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });

            menuOverlay.addEventListener("click", closeMobileMenu);

            // Close on mobile link click
            $$(".mobile-menu a").forEach((link) => {
                link.addEventListener("click", closeMobileMenu);
            });

            // ===========================
            // 7. COUNTER ANIMATION
            // ===========================
            let countersStarted = false;

            function startCounters() {
                if (countersStarted) return;

                const counterEls = $$("[data-count]");
                if (!counterEls.length) return;

                // Check if any counter is in viewport
                const firstCounter = counterEls[0];
                const rect = firstCounter.getBoundingClientRect();
                if (rect.top > window.innerHeight) return;

                countersStarted = true;

                counterEls.forEach((el) => {
                    const target = parseInt(el.getAttribute("data-count"));
                    const duration = 2000;
                    const start = performance.now();

                    function tick(now) {
                        const elapsed = now - start;
                        const progress = Math.min(elapsed / duration, 1);
                        // Ease-out
                        const value = Math.floor(easeOut(progress) * target);
                        el.textContent = value;
                        if (progress < 1) {
                            requestAnimationFrame(tick);
                        } else {
                            el.textContent = target;
                        }
                    }

                    requestAnimationFrame(tick);
                });
            }

            function easeOut(t) {
                return 1 - Math.pow(1 - t, 3);
            }

            window.addEventListener("scroll", startCounters, { passive: true });

            // ===========================
            // 8. SKILL BARS ANIMATION
            // ===========================
            let skillsAnimated = false;

            function animateSkills() {
                if (skillsAnimated) return;

                const skillsSection = $("#skills");
                if (!skillsSection) return;

                const rect = skillsSection.getBoundingClientRect();
                if (rect.top > window.innerHeight) return;

                skillsAnimated = true;

                $$(".skill-fill").forEach((fill) => {
                    const width = fill.getAttribute("data-width");
                    setTimeout(() => {
                        fill.style.width = width + "%";
                    }, 300);
                });
            }

            window.addEventListener("scroll", animateSkills, { passive: true });
            // Trigger once on page load too
            animateSkills();
            startCounters();

            // ===========================
            // 9. CONTACT FORM VALIDATION
            // ===========================
            const contactForm = $("#contactForm");

            contactForm.addEventListener("submit", function (e) {
                e.preventDefault();
                if (validateForm()) {
                    simulateSubmit();
                }
            });

            // Live validation on blur
            ["name", "email", "subject", "message"].forEach((field) => {
                const el = $("#" + field);
                el.addEventListener("blur", () => validateField(field));
                el.addEventListener("input", () => {
                    if (el.classList.contains("error")) validateField(field);
                });
            });

            function validateField(field) {
                const el = $("#" + field);
                const err = $("#" + field + "Error");
                let valid = true;

                el.classList.remove("error");
                err.classList.remove("visible");

                const val = el.value.trim();

                if (field === "name" && val.length < 2) valid = false;
                if (field === "email" && !isValidEmail(val)) valid = false;
                if (field === "subject" && val.length < 3) valid = false;
                if (field === "message" && val.length < 20) valid = false;

                if (!valid) {
                    el.classList.add("error");
                    err.classList.add("visible");
                }

                return valid;
            }

            function validateForm() {
                const fields = ["name", "email", "subject", "message"];
                return fields.every((f) => validateField(f));
            }

            function isValidEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }

            function simulateSubmit() {
                const btn = $("#submitBtn");
                const success = $("#formSuccess");
                const error = $("#formError");

                // Disable button
                btn.disabled = true;
                btn.innerHTML =
                    '<i class="bx bx-loader-alt bx-spin"></i> Sending...';

                success.classList.remove("visible");
                error.classList.remove("visible");

                // Simulate async API call
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bx bx-send"></i> Send Message';

                    // Show success (in production, check actual response)
                    success.classList.add("visible");
                    contactForm.reset();

                    // Auto-hide after 6s
                    setTimeout(() => success.classList.remove("visible"), 6000);
                }, 2000);
            }

            // ===========================
            // 10. AOS INIT
            // ===========================
            AOS.init({
                once: true, // Only animate once
                mirror: false,
                offset: 80, // Trigger distance from viewport edge
                duration: 1000,
                easing: "ease-out-cubic",
            });

            // Re-trigger skill animations when AOS fires on skills section
            document.addEventListener("aos:in", ({ detail }) => {
                if (
                    detail.id === "skills" ||
                    (detail.closest && detail.closest("#skills"))
                ) {
                    animateSkills();
                }
            });

            // ===========================
            // 11. FOOTER YEAR
            // ===========================
            $("#currentYear").textContent = new Date().getFullYear();

            // ===========================
            // 12. SMOOTH SCROLL FOR ALL ANCHOR LINKS
            // ===========================
            $$('a[href^="#"]').forEach((anchor) => {
                anchor.addEventListener("click", function (e) {
                    const target = $(this.getAttribute("href"));
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: "smooth",
                            block: "start",
                        });
                    }
                });
            });
        </script>
    </body>
</html>

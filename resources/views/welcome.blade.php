<!DOCTYPE html>
<html>
<head>
    <title>My Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- LATO FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

    <!-- style css -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('JHL.png') }}">
</head>
<body>
    <!-- Home anchor -->
    <div id="home" class="home-anchor"></div>

    <!-- TRANSPARENT HEADER -->
    <header class="transparent-header">
        <nav class="header-nav">
            <div class="nav-left">
                <a href="#home" class="nav-link active">Home</a>
                <a href="#projects" class="nav-link">Projects</a>
                <a href="#about" class="nav-link">About</a>
            </div>
            <div class="nav-right">
                @auth
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <form method="POST" action="/logout" class="logout-form">
                        @csrf
                        <button type="submit" class="nav-link logout-btn">Logout</button>
                    </form>
                @else
                    <a href="/login" class="nav-link">Login</a>
                    <a href="/register" class="nav-link register-btn">Register</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <video autoplay muted loop playsinline class="bg-video">
            <source src="videos/flower.mp4" type="video/mp4">
        </video>

        <!-- Top Left H1 -->
        <div class="hero-top-left">
            <h1>Hi, I'm Jared Lopez</h1>
        </div>

        <!-- Bottom Right P -->
        <div class="hero-bottom-right">
            <p>BSIT Student | Aspiring Web Developer</p>
            <p>I am passionate about building responsive and user-friendly systems.</p>
            <p>Email: jaredlopez3000@gmail.com | Mobile: 09762711362</p>
        </div>
    </section>

    <!-- PROJECTS SECTION -->
    <h2 id="projects" class="my-project autoShow">My Projects</h2>
    <div class="container">
        <!-- DYNAMIC PROJECTS FROM DATABASE -->
        @forelse($projects as $project)
        <div class="project-content autoShow">
            <h4><strong>{{ $project->title }}</strong></h4>

            @if($project->video_url)
            <!-- Google Drive Embed -->
            <div class="video-container">
                <iframe
                    src="{{ $project->video_url }}"
                    width="100%"
                    height="400"
                    allow="autoplay"
                    allowfullscreen>
                </iframe>
            </div>
            @endif

            <p><strong>My Contributions:</strong></p>
            <ul>
                @foreach(explode("\n", $project->contributions) as $contribution)
                    @if(trim($contribution))
                        <li>{{ trim($contribution) }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
        @empty
        <!-- Fallback if no projects in database -->
        <div class="project-content autoShow">
            <h4><strong>Atletik:</strong> Sports Promotion Mobile Application for Taytay LGU</h4>
            <div class="video-container">
                <iframe
                    src="https://drive.google.com/file/d/1UnVwKmWh9k220IJWn0cO4xajEDzhWpDT/preview"
                    width="100%"
                    height="400"
                    allow="autoplay"
                    allowfullscreen>
                </iframe>
            </div>
            <p><strong>My Contributions:</strong></p>
            <ul>
                <li>Led and assisted in project documentation and system reports</li>
                <li>Supported development and maintenance of the Admin Panel</li>
                <li>Handled club approval, reporting, and organizational management features</li>
                <li>Coordinated administrative workflows with system implementation</li>
            </ul>
        </div>

        <div class="project-content autoShow">
            <h4><strong>AngatTaytay:</strong> Web-Based Community Information System</h4>
            <p><strong>My Contributions:</strong></p>
            <ul>
                <li>Prepared system documentation and project requirements</li>
                <li>Assisted in developing the administrative dashboard</li>
                <li>Supported management of community records and local programs</li>
                <li>Ensured proper organization and presentation of system data</li>
            </ul>
        </div>
        @endforelse
    </div>

    <!-- ABOUT ME SECTION -->
    <div id="about" class="about-me autoShow">
        <h2>About Me</h2>
        <p>I am a BSIT student with a passion for web development. I have experience working on projects that involve system documentation, administrative dashboard development, and community information management. I am eager to apply my skills and contribute to impactful projects in the field of technology.</p>
        <p>In my free time, I enjoy learning new programming languages, exploring web development trends, and working on personal projects to enhance my skills. I am committed to continuous learning and growth in the field of information technology.</p>
        <p>Feel free to reach out to me for any opportunities or collaborations. I am always open to connecting with like-minded individuals and contributing to meaningful projects.</p>

        <!-- SOCIALS SECTION -->
        <p class="socials-title">Socials:</p>
        <div class="social-links">
            <a href="https://www.facebook.com/Jaredlopez029" target="_blank" class="social-item">
                <img src="{{ asset('images/facebook.png') }}" alt="Facebook" width="300" height="300">
                <span>Facebook</span>
            </a>
            <a href="https://www.linkedin.com/in/jared-lopez-828b55361/" target="_blank" class="social-item">
                <img src="{{ asset('images/linkedin.png') }}" alt="LinkedIn" width="300" height="300">
                <span>LinkedIn</span>
            </a>
            <a href="https://github.com/JaredHLopez" target="_blank" class="social-item">
                <img src="{{ asset('images/social.png') }}" alt="GitHub" width="300" height="300">
                <span>GitHub</span>
            </a>
        </div>

        <p class="contacts-title">Contacts:</p>
        <ul class="contacts-list">
            <li>Email: jaredlopez3000@gmail.com</li>
            <li>Mobile: 09762711362</li>
        </ul>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2026 Jared | Portfolio Website
    </div>

    <!-- SINGLE COMBINED SCRIPT -->
    <script>
        // Log header height on load and resize
        window.addEventListener('load', function() {
            const header = document.querySelector('.transparent-header');
            console.log('Header height:', header.offsetHeight);
            handleScroll();
            updateActiveLink();

            // Set Home as active on page load
            if (window.scrollY < 50) {
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                document.querySelector('a[href="#home"]').classList.add('active');
            }
        });

        window.addEventListener('resize', function() {
            const header = document.querySelector('.transparent-header');
            console.log('Header height on resize:', header.offsetHeight);
        });

        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.transparent-header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            updateActiveLink();
            handleScroll();
        });

        // FIXED: Smooth scrolling for navigation links - only handle anchor links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');

                // Only handle links that start with # (anchor links)
                if (href.startsWith('#')) {
                    e.preventDefault();

                    const targetId = href;
                    const header = document.querySelector('.transparent-header');
                    const headerHeight = header.offsetHeight;

                    if (targetId === '#home') {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    } else {
                        const targetSection = document.querySelector(targetId);
                        if (targetSection) {
                            const hasAutoShow = targetSection.classList.contains('autoShow') ||
                                                targetSection.querySelector('.autoShow') !== null;

                            let targetElement = targetSection;
                            if (targetId === '#projects') {
                                targetElement = document.querySelector('.my-project');
                            }

                            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                            let animationOffset = hasAutoShow ? 100 : 60;

                            if (targetId === '#about') {
                                animationOffset = 120;
                            }

                            const offsetPosition = targetPosition - headerHeight - animationOffset;

                            window.scrollTo({
                                top: offsetPosition,
                                behavior: 'smooth'
                            });
                        }
                    }
                }
                // If it doesn't start with # (like /login, /register), let the browser handle normally
            });
        });

        // Update active link based on scroll position
        function updateActiveLink() {
            const sections = document.querySelectorAll('#home, #projects, #about');
            const navLinks = document.querySelectorAll('.nav-link');
            const header = document.querySelector('.transparent-header');
            const headerHeight = header.offsetHeight;
            let currentSection = '';

            const scrollPosition = window.scrollY + headerHeight + 70;

            if (window.scrollY < 50) {
                currentSection = 'home';
            } else {
                sections.forEach(section => {
                    if (section.id !== 'home') {
                        const sectionTop = section.offsetTop;
                        const sectionBottom = sectionTop + section.offsetHeight;

                        if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                            currentSection = section.getAttribute('id');
                        }
                    }
                });
            }

            navLinks.forEach(link => {
                link.classList.remove('active');
                const href = link.getAttribute('href').substring(1);
                if (href === currentSection) {
                    link.classList.add('active');
                }
            });
        }

        // AutoShow animation on scroll
        const autoShows = document.querySelectorAll('.autoShow');

        function isInViewport(el) {
            const rect = el.getBoundingClientRect();
            return rect.top < window.innerHeight && rect.bottom > 0;
        }

        function handleScroll() {
            autoShows.forEach(el => {
                if (isInViewport(el)) {
                    el.classList.add('animate');
                } else {
                    el.classList.remove('animate');
                }
            });
        }
    </script>
</body>
</html>

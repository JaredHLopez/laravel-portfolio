<!DOCTYPE html>
<html>
<head>
    <title>My Portfolio</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- style css -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('JHL.png') }}">
</head>

<body>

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
    <h2 class="my-project autoShow">My Projects</h2>
    <div class="container">
        <!-- ATLETIK -->
        <div class="project-content autoShow">
            <h4><strong>Atletik:</strong> Sports Promotion Mobile Application for Taytay LGU</h4>
            <p><strong>My Contributions:</strong></p>
            <ul>
                <li >Led and assisted in project documentation and system reports</li>
                <li >Supported development and maintenance of the Admin Panel</li>
                <li >Handled club approval, reporting, and organizational management features</li>
                <li >Coordinated administrative workflows with system implementation</li>
            </ul>
        </div>

        <!-- ANGATTAYTAY -->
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
    </div>

    <div class="about-me autoShow">
        <h2>About Me</h2>
        <p>I am a BSIT student with a passion for web development. I have experience working on projects that involve system documentation, administrative dashboard development, and community information management. I am eager to apply my skills and contribute to impactful projects in the field of technology.</p>
        <p>In my free time, I enjoy learning new programming languages, exploring web development trends, and working on personal projects to enhance my skills. I am committed to continuous learning and growth in the field of information technology.</p>
        <p>Feel free to reach out to me for any opportunities or collaborations. I am always open to connecting with like-minded individuals and contributing to meaningful projects.</p>
        <p>Socials:</p>
        <ul>
            <li><a href="https://www.facebook.com/Jaredlopez029" target="_blank">Facebook</a></li>
            <li><a href="https://www.linkedin.com/in/jared-lopez-828b55361/" target="_blank">LinkedIn</a></li>
            <li><a href="https://github.com/JaredHLopez" target="_blank">GitHub</a></li>
        </ul>
        <p>Contacts:</p>
        <li>Email: jaredlopez3000@gmail.com</li>
        <li>Mobile: 09762711362</li>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2026 Jared | Portfolio Website
    </div>

</body>

<script>
  // Select all elements with class autoShow
  const autoShows = document.querySelectorAll('.autoShow');

  // Function to check if element is visible in viewport
  function isInViewport(el) {
    const rect = el.getBoundingClientRect();
    // Returns true if any part of the element is in the viewport
    return rect.top < window.innerHeight && rect.bottom > 0;
  }

  // Function to handle scroll
  function handleScroll() {
    autoShows.forEach(el => {
      if (isInViewport(el)) {
        el.classList.add('animate'); // show when visible
      } else {
        el.classList.remove('animate'); // hide when not visible
      }
    });
  }

  // Listen for scroll and page load
  window.addEventListener('scroll', handleScroll);
  window.addEventListener('load', handleScroll);
</script>

<script>
  // Select all elements with class autoShow
  const autoShows = document.querySelectorAll('.autoShow');

  // Function to check if element is visible in viewport
  function isInViewport(el) {
    const rect = el.getBoundingClientRect();
    return rect.top < window.innerHeight && rect.bottom > 0;
  }

  // Function to handle scroll and add class
  function handleScroll() {
    autoShows.forEach(el => {
      if (isInViewport(el)) {
        el.classList.add('animate');
      }
    });
  }

  // Listen for scroll and page load
  window.addEventListener('scroll', handleScroll);
  window.addEventListener('load', handleScroll);
</script>

</html>

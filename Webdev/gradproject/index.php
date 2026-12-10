<?php


?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="nav.css">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" type="image/x-icon" href="media/favicon.ico">
    <title>Home</title>
    <!--
        Name:Elyza Chhoeung
        Date:12/2/2026
        Course:IS_LT 7355
        Description:Web Design and Development Project
        -->
    <!-- Insert Logo and Rest of Navigation
         -->
</head>

<body>
    <header>
        <div class="logo">
            <img src="media/logo.png" alt="Elyza's Site Logo">
        </div>

        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="hamburger">☰</label>

        <nav class="mobile-menu">
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>

                <li class="dropdown">
                    <a href="portfolio.html">Projects</a>

                    <input type="checkbox" id="projects-toggle">
                    <label for="projects-toggle" class="projects-label">▼</label>

                    <ul class="dropdown-menu">
                        <li><a href="portfolio.html#english-teacher">English Teacher</a></li>
                        <li><a href="portfolio.html#fukushima">Fukushima</a></li>
                        <li><a href="portfolio.html#site-facilitator">Site Facilitator</a></li>
                    </ul>
                </li>

                <li><a href="reflection.html">Philosophy</a></li>
                <li><a href="contact.html">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section id="hero">
            <div class="container">
                <h1> Hello, I'm Elyza Chhoeung! I am a teacher in Missouri focused on bringing education to all.</h1>
                <p>
                    I am dedicated to making education accessible to all. With the world evolving and using technology
                    in
                    more ways, I want to provide more learners with blended experiences. Whether it’s bringing in new
                    technology to a physical space or allowing people to learn online, my goal is to knock down
                    barriers to learning. Everyone deserves the right to education, and I want to make sure that is
                    possible for all learners that come into my classroom.
                </p>
                <button>Learn More About Elyza</button>

            </div>
        </section>


        <div class="quote">
            <blockquote>"It is time for parents to teach young people early on that in diversity there is beauty and
                there is strength." - Maya Angelou</blockquote>

        </div>
    </main>

    <footer class=site-footer>
        <h2>Elyza Chhoeung <br>
            <img src="media/email.png" alt="Email Icon" class="footer-icon"> evc8bw@missouri.edu
            <br>

            <img src="media/phone.png" alt="Phone Icon" class="footer-icon"> (573) 890-4295
            <br>
            December 2nd, 2026

        </h2>

    </footer>
</body>

</html>
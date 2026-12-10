<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="nav.css">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" type="image/x-icon" href="media/favicon.ico">
    <title>Contact Me</title>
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
          <h1> Contact Me! Let's chat. </h1>
        <form class="contact-form">
            <fieldset>
                <legend>Contact Information</legend>
                <!-- Title Dropdown -->
                <div class="form-group">
                    <label for="title">Title:</label>
                    <select id="title" name="title" required>
                        <option value="" disabled selected>Select your title</option>
                        <option value="mr">Mr.</option>
                        <option value="mrs">Mrs.</option>
                        <option value="ms">Ms.</option>
                        <option value="mx">Mx. </option>
                        <option value="dr">Dr.</option>
                    </select>
                </div>
                <!--Full name-->
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" name="name" id="name" placeholder="First and Last Name" required>

                </div>
                <!--Email-->
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" placeholder="Email Address" required>
                </div>
                <!--Message-->
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea name="message" id="message" placeholder="Your Message" required></textarea>
                </div>
                <br>
                <!--Select button-->
                <fieldset class="contact-method">
                    <legend>Contact Method:</legend>
                    <input type="radio" name="Contact Method" id="business" value="Business" required>
                    <label for="business">Business</label>

                    <input type="radio" name="Contact Method" id="collaboration" value="Collaboration">
                    <label for="collaboration">Collaboration</label>

                    <input type="radio" name="Contact Method" id="more-info" value="More Information">
                    <label for="more-info">General Inquiry</label>
                    <input type="radio" name="Contact Method" id="other" value="Other">
                    <label for="other">Other</label>

                </fieldset>

                <br>

                <!--Submit Button-->
                <input type="submit" name="submit" id="submit" class="submit-button" value="Submit">
            </fieldset>
        </form>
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
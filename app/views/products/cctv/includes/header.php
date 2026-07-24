<style>
    :root {
        --nav-secondary-color: #4367F6;
        /* Coral Red */
        --text-color: #333;
        --bg-color: #f0f4f8;
        /* Light Blue-Gray */
        --card-bg: #ffffff;
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Navbar Container */
    .cool-navbar {
        position: fixed;
        background: #000000b3;
        height: 70px;
        width: 100vw;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 5%;
        /* box-shadow: var(--shadow); */
        top: 0;
        z-index: 1000;
        transition: transform 0.3s ease-in-out;
        backdrop-filter: blur(40px);
    }

    /* Logo */
    .navbar-logo img {
        width: 160px;
    }

    /* Navigation Links */
    .navbar-links {
        list-style: none;
        display: flex;
        padding: 0;
        margin: 0;
        gap: 2.5rem;
    }

    .navbar-links li a {
        text-decoration: none;
        color: white;
        font-weight: 400;
        font-size: 1rem;
        transition: all 0.3s ease-in-out;
        position: relative;
        display: flex;
        align-items: center;
    }

    .navbar-links li a .icon {
        margin-right: 8px;
        /* Space between icon and text */
        transition: transform 0.2s ease-in-out;
    }

    /* .navbar-links li a:hover {
        color: var(--primary-color);
    } */

    .navbar-links li a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -7px;
        left: 50%;
        transform: translateX(-50%);
        background-color: white;
        border-radius: 5px;
        transition: width 0.3s ease-in-out;
    }

    .navbar-links li a:hover::after {
        width: 100%;
    }

    /* Cool CTA Button */
    .navbar-cta .cta-btn {
        background-color: var(--nav-secondary-color);
        color: white;
        padding: 0.8rem 2rem;
        border: none;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        /* box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4); */
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        position: relative;
        overflow: hidden;
    }

    .navbar-cta .cta-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(107, 176, 255, 0.6);
    }

    .navbar-cta .cta-btn:hover::before {
        left: 100%;
    }

    /* Mobile Menu Toggle */
    .menu-toggle {
        display: none;
        flex-direction: column;
        cursor: pointer;
        gap: 6px;
        position: relative;
        z-index: 1001;
    }

    .menu-toggle .bar {
        width: 30px;
        height: 3px;
        background-color: white;
        transition: all 0.3s ease-in-out;
        border-radius: 2px;
    }

    .menu-toggle.active .bar:nth-child(2) {
        opacity: 0;
        background-color: black;
    }

    .menu-toggle.active .bar:nth-child(1) {
        transform: translateY(9px) rotate(45deg);
        background-color: black;
    }

    .menu-toggle.active .bar:nth-child(3) {
        transform: translateY(-9px) rotate(-45deg);
        background-color: black;
    }

    /* Responsive Design for Mobile */
    @media (max-width: 768px) {
        .navbar-links {
            position: fixed;
            top: 0;
            right: -100%;
            height: 100vh;
            width: 70%;
            background-color: var(--card-bg);
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: right 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: var(--shadow);
            gap: 3rem;
        }

        .navbar-links.active {
            right: 0;
        }

        .navbar-links li a {
            font-size: 1.5rem;
            color: var(--primary-color);
        }

        .navbar-links li a::after {
            display: none;
        }

        .navbar-cta {
            display: none;
            /* Hide button on mobile */
        }

        .menu-toggle {
            display: flex;
        }
    }
</style>

<nav class="cool-navbar">
    <div class="navbar-logo">
        <a href="./"><img src="./assets/images/logo.png" alt="Sinvictus"></a>
    </div>
    <ul class="navbar-links">
        <li>
            <a href="./">
                <i class="fas fa-home icon"></i>
                Home
            </a>
        </li>
        <li><a href="#components">Features</a></li>
        <li><a href="#capabilities">About</a></li>
        <li><a href="#hww">Solutions</a></li>
    </ul>
    <div class="navbar-cta">
        <a href="#contact" class="cta-btn">Request Demo</a>
    </div>
    <div class="menu-toggle">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.navbar-links');
        const body = document.querySelector('body');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            menuToggle.classList.toggle('active');
            // Optional: Disable body scroll when menu is open
            if (navLinks.classList.contains('active')) {
                body.style.overflow = 'hidden';
            } else {
                body.style.overflow = 'auto';
            }
        });

        // Close menu when a link is clicked
        const navLinksList = document.querySelectorAll('.navbar-links a');
        navLinksList.forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                menuToggle.classList.remove('active');
                body.style.overflow = 'auto';
            });
        });
    });
</script>

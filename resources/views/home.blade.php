
@extends('layouts.app')

@section('title', 'VUN DARA | IT Portfolio')

@section('content')
<link rel="stylesheet"
      href="{{ asset('css/style.css') }}">
<!-- =====================================================
     NAVBAR
===================================================== -->

<header>

    <a href="#home" class="logo">
        VUN <span>DARA</span>
    </a>

    <nav id="navbar">

        <a href="#home" class="active">
            Home
        </a>

        <a href="#about">
            About
        </a>

        <a href="#education">
            Education
        </a>

        <a href="#skills">
            Skills
        </a>

        <a href="#contact">
            Contact
        </a>

    </nav>

    <button
        class="menu-btn"
        id="menuBtn">

        <i class="fa-solid fa-bars"></i>

    </button>

</header>


<!-- =====================================================
     HERO
===================================================== -->

<section class="hero" id="home">

    <div class="hero-content">

        <div class="available">

            <span></span>

            Available for IT Opportunities

        </div>

        <p class="hello">
            Hello, I'm
        </p>

        <h1>
            VUN <span>DARA</span>
        </h1>

        <h2>

            IT Student

            <span class="typing"></span>

        </h2>

        <p class="hero-description">

            I am an Information Technology student at
            BELTEI International University with an interest
            in software engineering, content creation and
            technology.

        </p>


        <div class="hero-buttons">

            <a href="#about"
               class="btn primary">

                About Me

                <i class="fa-solid fa-arrow-right"></i>

            </a>

            <a href="{{ asset('Pdf/cv.pdf') }}"
               class="btn outline"
               target="_blank"
               rel="noopener noreferrer">

                View CV

            </a>

            <a href="#contact"
               class="btn outline">

                Contact Me

            </a>

        </div>


        <div class="social">

    <!-- Facebook -->
    <a href="https://www.facebook.com/vundara85"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Facebook">

        <i class="fa-brands fa-facebook-f"></i>

    </a>

    <!-- GitHub -->
    <a href="https://github.com/Rafit1601"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="GitHub">

        <i class="fa-brands fa-github"></i>

    </a>

    <!-- Telegram -->
    <a href="https://t.me/Ra_fit0"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Telegram">

        <i class="fa-brands fa-telegram"></i>

    </a>

</div>

    </div>


    <!-- HERO IMAGE -->

    <div class="hero-image">

        <div class="image-glow"></div>

        <img
            src="{{ asset('images/pro.jpg') }}"
            alt="VUN DARA">

        <div class="floating-card card-one">

            <i class="fa-solid fa-code"></i>

            <div>

                <strong>IT</strong>

                <small>Student</small>

            </div>

        </div>


        <div class="floating-card card-two">

            <i class="fa-solid fa-graduation-cap"></i>

            <div>

                <strong>2024</strong>

                <small>University</small>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     ABOUT
===================================================== -->

<section class="section about"
         id="about">

    <div class="section-title">

        <span>WHO I AM</span>

        <h2>
            About <b>Me</b>
        </h2>

    </div>


    <div class="about-container">

        <div class="about-image">

            <img
                src="{{ asset('images/pro.jpg') }}"
                alt="VUN DARA">

        </div>


        <div class="about-content">

            <h3>
                Information Technology Student
            </h3>

            <p>

                My name is VUN DARA. I am an IT student
                currently studying at BELTEI International
                University.

            </p>

            <p>

                I have interests in software engineering,
                content creation, mobile development and technology. I am also
                interested in improving my communication,
                technical and creative skills.

            </p>


            <div class="info-grid">

                <div class="info-box">

                    <i class="fa-solid fa-user"></i>

                    <div>

                        <span>Name</span>

                        <strong>
                            VUN DARA
                        </strong>

                    </div>

                </div>


                <div class="info-box">

                    <i class="fa-solid fa-briefcase"></i>

                    <div>

                        <span>Applied For</span>

                        <strong>
                            IT
                        </strong>

                    </div>

                </div>


                <div class="info-box">

                    <i class="fa-solid fa-location-dot"></i>

                    <div>

                        <span>Location</span>

                        <strong>
                            Phnom Penh
                        </strong>

                    </div>

                </div>


                <div class="info-box">

                    <i class="fa-solid fa-language"></i>

                    <div>

                        <span>English</span>

                        <strong>
                            Intermediate
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     EDUCATION
===================================================== -->

<section class="section education"
         id="education">

    <div class="section-title">

        <span>MY JOURNEY</span>

        <h2>
            Education
        </h2>

    </div>


    <div class="timeline">

        <div class="timeline-item">

            <div class="timeline-dot">

                <i class="fa-solid fa-building-columns"></i>

            </div>

            <div class="timeline-content">

                <span class="date">
                    2024 – Present
                </span>

                <h3>
                    BELTEI International University
                </h3>

                <p>

                    Currently studying Information Technology(software engineering)
                    at BELTEI International University.

                </p>

            </div>

        </div>


        <div class="timeline-item">

            <div class="timeline-dot">

                <i class="fa-solid fa-book"></i>

            </div>

            <div class="timeline-content">

                <span class="date">
                    2024 – 2025
                </span>

                <h3>
                    Certificate of Foundation Course
                </h3>

                <p>
                    Succesfully completed Foundation Year Course in academic year 2024-2025.
                </p>

            </div>

        </div>


        <div class="timeline-item">

            <div class="timeline-dot">

                <i class="fa-solid fa-school"></i>

            </div>

            <div class="timeline-content">

                <span class="date">
                    2023 - 2024
                </span>

                <h3>
                    Russey Keo High School
                </h3>

                <p>

                    Diploma of National Baccalaureate
                    (BAC II).

                </p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     SKILLS
===================================================== -->

<section class="section skills"
         id="skills">

    <div class="section-title">

        <span>WHAT I KNOW</span>

        <h2>
            My <b>Skills</b>
        </h2>

    </div>

    <div class="skills-container">
        <!-- Software Skill -->
        <div class="skills-card">
            <div class="skill-icon">
                <i class="fa-solid fa-laptop-code"></i>
            </div>

            <h3>
                Software Skills
            </h3>

            <p>
                Software and computer skills.
            </p>
            @php

                $SoftwareSkills = [

                    [
                        'name' => 'HTML & CSS',
                        'percent' => 80
                    ],

                    [
                        'name' => 'C#',
                        'percent' => 85
                    ],

                    [
                        'name' => 'Laravel PHP',
                        'percent' => 75
                    ],

                    [
                        'name' => 'Adobe Photoshop',
                        'percent' => 50
                    ],
                    [
                        'name' => 'System Analysis and UI Design',
                        'percent' => 50
                    ],
                    [
                        'name' => 'React JS',
                        'percent' => 65
                    ],

                ];

            @endphp


            @foreach($SoftwareSkills as $skill)

                <div class="skill">

                    <div class="skill-info">

                        <span>
                            {{ $skill['name'] }}
                        </span>

                        <span>
                            {{ $skill['percent'] }}%
                        </span>

                    </div>

                    <div class="bar">

                         <span
                            style="width: {{ $skill['percent'] }}%">
                        </span> 

                    </div>

                </div>

            @endforeach

        </div>
<!-- =====================================================
     COMPUTER SKILLS
    <div class="skills-container">
        <!-- COMPUTER -->
        <div class="skills-card">
            <div class="skill-icon">
                <i class="fa-solid fa-computer"></i>
            </div>

            <h3>
                Computer Skills
            </h3>

            <p>
                Software and computer skills.
            </p>
            @php

                $computerSkills = [

                    [
                        'name' => 'Microsoft Word',
                        'percent' => 90
                    ],

                    [
                        'name' => 'PowerPoint',
                        'percent' => 85
                    ],

                    [
                        'name' => 'Microsoft Excel',
                        'percent' => 85
                    ],

                    [
                        'name' => 'Internet & E-mail',
                        'percent' => 90
                    ],

                ];

            @endphp


            @foreach($computerSkills as $skill)

                <div class="skill">

                    <div class="skill-info">

                        <span>
                            {{ $skill['name'] }}
                        </span>

                        <span>
                            {{ $skill['percent'] }}%
                        </span>

                    </div>

                    <div class="bar">

                         <span
                            style="width: {{ $skill['percent'] }}%">
                        </span>

                    </div>

                </div>

            @endforeach

        </div>
        


        <!-- KEY SKILLS -->

        <div class="skills-card">

            <div class="skill-icon">

                <i class="fa-solid fa-lightbulb"></i>

            </div>

            <h3>
                Key Skills
            </h3>

            <p>
                Personal and professional skills.
            </p>


            @php

                $skills = [

                    [
                        'icon' => 'fa-comments',
                        'name' => 'Communication'
                    ],

                    [
                        'icon' => 'fa-pen-nib',
                        'name' => 'Content Creation'
                    ],

                    [
                        'icon' => 'fa-code',
                        'name' => 'Software Engineering'
                    ],

                    [
                        'icon' => 'fa-shop',
                        'name' => 'Sale Outdoor'
                    ],

                    [
                        'icon' => 'fa-heart',
                        'name' => 'Friendly'
                    ],

                    [
                        'icon' => 'fa-clock',
                        'name' => 'Patient'
                    ],

                    [
                        'icon' => 'fa-check',
                        'name' => 'Responsible'
                    ],

                ];

            @endphp


            <div class="tag-list">

                @foreach($skills as $skill)

                    <span>

                        <i class="fa-solid {{ $skill['icon'] }}"></i>

                        {{ $skill['name'] }}

                    </span>

                @endforeach

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     LANGUAGES
===================================================== -->

<section class="section languages">

    <div class="section-title">

        <span>LANGUAGE</span>

        <h2>
            Languages
        </h2>

    </div>


    <div class="language-container">

        <div class="language-card">

            <div class="language-icon">
                🇰🇭
            </div>

            <h3>
                Khmer
            </h3>

            <p>
                Native
            </p>

            <div class="language-bar">

                <span style="width:100%"></span>

            </div>

        </div>


        <div class="language-card">

            <div class="language-icon">
                🇬🇧
            </div>

            <h3>
                English
            </h3>

            <p>
                Intermediate
            </p>

            <div class="language-bar">

                <span style="width:65%"></span>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     CONTACT
===================================================== -->

<section class="section contact"
         id="contact">

    <div class="section-title">

        <span>GET IN TOUCH</span>

        <h2>
            Contact <b>Me</b>
        </h2>

    </div>


    <div class="contact-container">


        <div class="contact-info">

            <h3>
                Let's work together
            </h3>

            <p>

                If you would like to contact me regarding
                IT opportunities, internship opportunities,
                collaboration or other professional matters,
                feel free to contact me.

            </p>


            <div class="contact-item">

                <div class="contact-icon">

                    <i class="fa-solid fa-phone"></i>

                </div>

                <div>

                    <span>Phone</span>

                    <strong>
                        010 856 409
                    </strong>

                </div>

            </div>


            <div class="contact-item">

                <div class="contact-icon">

                    <i class="fa-solid fa-envelope"></i>

                </div>

                <div>

                    <span>Email</span>

                    <strong>
                        vundara4@gmail.com <br> vundara.biu@gmail.com
                    </strong>

                </div>

            </div>


            <div class="contact-item">

                <div class="contact-icon">

                    <i class="fa-solid fa-location-dot"></i>

                </div>

                <div>

                    <span>Location</span>

                    <strong>
                        Phnom Penh, Cambodia
                    </strong>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     SUCCESS MESSAGE
===================================================== -->

@if(session('success'))

    <div class="toast">

        <i class="fa-solid fa-circle-check"></i>

        {{ session('success') }}

    </div>

@endif


<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <div class="footer-logo">

        VUN <span>DARA</span>

    </div>

    <p>

        © {{ date('Y') }}
        VUN DARA.
        All Rights Reserved.

    </p>


    <a href="#home"
       class="back-top">

        <i class="fa-solid fa-arrow-up"></i>

    </a>

</footer>

@endsection
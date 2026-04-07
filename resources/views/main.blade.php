<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title>Bus Travel</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>
    <nav>
        <div class="nav__header">
            <div class="nav__logo">
                <a href="#" class="logo">BusTraveller </a>
            </div>
        </div>

        <ul class="nav__links">
            <li><a href="#home">HOME</a></li>
            <li><a href="#about">ABOUT</a></li>
            <li><a href="#tour">TOUR</a></li>
            <li><a href="#package">PACKAGE</a></li>
            <li><a href="#contact">CONTACT</a></li>
        </ul>

        <div class="nav__btns">
            <a href="{{ route('login') }}" class="nav-item nav-link"
                style="background-color: rgb(28, 25, 193); padding: 15px; border-radius:25px; color:white;">
                Admin Login
            </a>
        </div>
    </nav>

    <header id="home">
        <div class="header__container">

            @foreach ($homes as $item)
                <div class="header__content">
                    <h1>{{ $item->title }}</h1>
                    <p>{{ $item->description }}</p>
                </div>

                <div class="header__image">
                    <img src="{{ asset('img/' . $item->photo) }}" alt="">
                </div>
            @endforeach

        </div>
    </header>

    <section class="section__container destination__container" id="about">
        <h2 class="section__header">Popular Destination</h2>

        <div class="destination__grid">

            @foreach ($buses as $item)
                <div class="destination__card">
                    <img src="{{ asset('img/' . $item->image) }}">
                    <h4>{{ $item->title }}</h4>
                    <p>{{ $item->location }}</p>
                    ⭐ {{ $item->rating }}
                </div>
            @endforeach


        </div>
    </section>

    <section class="section__container journey__container" id="tour">
        <h2 class="section__header">Bus Travel, the Easy Way!</h2>
        <p class="section__description">
            Effortless planning for Your Next Adventure
        </p>
        <div class="journey__grid">
            @foreach ($journeys as $item)
                <div class="journey__card">
                    <div class="journey__card__bg">
                        <span><i class="{{ $item->icon }}"></i></span>
                        <h4>{{ $item->title }}</h4>
                    </div>
                    <div class="journey__card__content">
                        <span><i class="{{ $item->icon }}"></i></span>
                        
                        <h5>{{ $item->subtitle }}</h5>
                        <p>{{ $item->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section__container showcase__container" id="package">
        @foreach ($showcases as $item)
            <div class="showcase__image">
                <img src="{{ asset('img/' . $item->photo) }}">
            </div>
            <div class="showcase__content">
                <h4>{{ $item->title }}</h4>
                <p>{{ $item->description }}</p>
                <p>{{ $item->content }}</p>
                <div class="showcase__btn">
                    <button class="btn">
                        BOOK A Bus Now
                        <span><i class="ri-arrow-right-line"></i></span>
                    </button>
                </div>
            </div>
        @endforeach
    </section>

    <section class="section__container banner__container">
        @foreach ($reytings as $item)
            <div class="banner__card">
                <h4>{{ $item->title }}</h4>
                <p>{{ $item->description }}</p>
            </div>
        @endforeach

    </section>

    <section class="section__container discover__container">
        <h2 class="section__header">
            Discover Peace, Culture, and Devotion with Our Temple Bus Travels
        </h2>
        <p class="section__description">
            Witness Stunning Landscapes from the Comfort of Your Bus Seat"
        </p>
        <div class="discover__grid">
            @foreach ($discovers as $item)
                <div class="discover__card">
                    <span><i class="{{ $item->icon }}"></i></span>
                    <h4>{{ $item->title }}</h4>
                    <p>{{ $item->description }}</p>
                </div>
            @endforeach

        </div>
    </section>

    <footer id="contact">
        <div class="section__container footer__container">
            <div class="footer__col">
                <div class="footer__logo">
                    <a href="#" class="logo">BusTraveller</a>
                </div>
                <p>
                    Explore the world with ease and excitement through our all-in-one
                    bus travel platform. Your journey begins here — where smooth
                    planning meets unforgettable road experiences.
                </p>
                <ul class="footer__socials">
                    <li>
                        <a href="#!"><i class="ri-facebook-fill"></i></a>
                    </li>
                    <li>
                        <a href="#!"><i class="ri-instagram-line"></i></a>
                    </li>
                    <li>
                        <a href="#!"><i class="ri-youtube-line"></i></a>
                    </li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>Quick Links</h4>
                <ul class="footer__links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Bus</a></li>
                    <li><a href="#">Hotels</a></li>
                    <li><a href="#">Cruise</a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>Contact Us</h4>
                <ul class="footer__links">
                    <li>
                        <a href="#">
                            <span><i class="ri-phone-fill"></i></span>+91 12345 67890
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span><i class="ri-record-mail-line"></i></span>
                            info@BusTraveller
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span><i class="ri-map-pin-2-fill"></i></span> Agra, India
                        </a>
                    </li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>Subscribe</h4>
                <form action="#!">
                    <input type="text" placeholder="Enter your email" />
                    <button class="btn">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="footer__bar">
            Copyright © 2025 Code Prashtt. All rights reserved.
            <p>
                Distributed by
                <a class="text-white" href="https://www.themewagon.com" target="_blank">ThemeWagon</a>
            </p>
        </div>
    </footer>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

</body>

</html>

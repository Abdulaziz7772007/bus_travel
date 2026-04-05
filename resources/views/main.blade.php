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
            <div class="header__content">
                <h1>Where Every Bus Ride Feels Magical!</h1>
            </div>
            <div class="header__image">
                <img src="{{ asset('img/bus.png') }}" alt="">
            </div>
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
            @foreach ($journeys as $item)
                <div class="journey__card">
                    <span><i class="{{ $item->icon }}"></i></span>
                    <h4>{{ $item->title }}</h4>
                    <h5>{{ $item->subtitle }}</h5>
                    <p>{{ $item->description }}</p>
                </div>
            @endforeach
            @foreach ($discovers as $item)
                <div class="discover__card">
                    <span><i class="{{ $item->icon }}"></i></span>
                    <h4>{{ $item->title }}</h4>
                    <p>{{ $item->description }}</p>
                </div>
            @endforeach

        </div>
    </section>

    <!-- Qolgan kod o‘zgarmadi -->
</body>

</html>

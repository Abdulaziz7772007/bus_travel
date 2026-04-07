<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
    <title>Bus Travel</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>
    <nav>
        <div class="nav__header">
            <div class="nav__logo">
                <a href="#" class="logo">BusTraveller </a>
            </div>
            <div class="nav__menu__btn" id="menu-btn">
                <i class="ri-menu-line"></i>
            </div>
        </div>
        <ul class="nav__links" id="nav-links">
            <li><a href="#home">HOME</a></li>
            <li><a href="#about">ABOUT</a></li>
            <li><a href="#tour">TOUR</a></li>
            <li><a href="#package">PACKAGE</a></li>
            <li><a href="#contact">CONTACT</a></li>
            <li><a href="#">BOOK TRIP</a></li>
        </ul>
        <div class="nav__btns">
            <a href="/" class="nav-item nav-link"
                style="background-color: rgb(28, 25, 193); padding: 15px; border-radius:25px; color:aliceblue; font-size: 16px">Chiqish</a>
        </div>
    </nav>

    <header id="home">
        <div class="header__container">

            @foreach ($homes as $item)
                <div id="view-home-{{ $item->id }}" style="display: flex; margin-left: 400px; gap: 200px; ">
                    <div class="header__content">
                        <h1>{{ $item->title }}</h1>
                        <p>{{ $item->description }}</p>

                        <button onclick="toggle('home', {{ $item->id }})" class="btn">
                            Edit
                        </button>
                    </div>

                    <div class="header__image">
                        <img src="{{ asset('img/' . $item->photo) }}" alt="">
                    </div>
                </div>


                <div id="edit-home-{{ $item->id }}" class="header__container" style="display:none;">
                    <form action="{{ route('home.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div
                            style="width: 70%; height: 600px; text-align: center; justify-content: center;align-items: center; font-size: 40px; margin-left: 700px">
                            <h3>Edit Home</h3>

                            <input style="width: 400px; height: 40px; border-radius:50px; padding: 10px; border:none"
                                type="text" name="title" value="{{ $item->title }}" placeholder="Title">

                            <textarea name="description" placeholder="Description">{{ $item->description }}</textarea>

                            <input type="file" name="photo">

                            <div class="btn-group">
                                <button type="submit" class="btn save">Save</button>
                                <button type="button" onclick="toggle('home', {{ $item->id }})"
                                    class="btn cancel">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            @endforeach

        </div>
    </header>

    <section class="section__container destination__container" id="about">
        <h2 class="section__header">Popular Destination</h2>

        <div class="destination__grid">

            @foreach ($buses as $item)
                <div>


                    <div id="view-bus-{{ $item->id }}">
                        <img src="{{ asset('img/' . $item->image) }}" width="150">
                        <h4>{{ $item->title }}</h4>
                        <p>{{ $item->location }}</p>

                        <button class="btn" style="margin-top: 25px; "
                            onclick="toggle('bus', {{ $item->id }})">Edit</button>
                    </div>


                    <div id="edit-bus-{{ $item->id }}" style="display:none;">
                        <form method="POST" enctype="multipart/form-data"
                            action="{{ route('bus.update', $item->id) }}">
                            @csrf
                            @method('PUT')
                            <div
                                style="width: 70%; height: 600px; text-align: center; justify-content: center;align-items: center; font-size: 40px; ">
                                <input style="width: 400px; height: 40px; border-radius:50px; padding: 10px;"
                                    name="title" value="{{ $item->title }}">
                                <input style="width: 400px; height: 40px; border-radius:50px; padding: 10px; "
                                    name="location" value="{{ $item->location }}">
                                <input style="width: 400px; height: 40px; border-radius:50px; padding: 10px; "
                                    name="rating" value="{{ $item->rating }}">


                                <button class="btn">Save</button>
                                <button class="btn" style="background-color:brown" type="button"
                                    onclick="toggle('bus', {{ $item->id }})">Cancel</button>
                            </div>
                        </form>
                    </div>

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
                <div class="journey__card-wrapper">


                    <div id="view-journey-{{ $item->id }}" class="journey__card">
                        <div class="journey__card__bg">
                            <span><i class="{{ $item->icon }}"></i></span>
                            <h4>{{ $item->title }}</h4>
                        </div>
                        <div class="journey__card__content">
                            <span><i class="{{ $item->icon }}"></i></span>
                            <h5>{{ $item->subtitle }}</h5>
                            <p>{{ $item->description }}</p>

                            <button style="background-color: rgb(108, 66, 11)" class="btn edit-btn"
                                onclick="toggle('journey', {{ $item->id }})">Edit</button>
                        </div>
                    </div>


                    <div id="edit-journey-{{ $item->id }}" class="journey__card edit-form"
                        style="display:none;">
                        <form method="POST" action="{{ route('journey.update', $item->id) }}">
                            @csrf
                            @method('PUT')
                            <div
                                style="width: 80%; height: 300px; text-align: center;
                                border-radius:20px; justify-content: center;align-items: center; background-color:darkgrey ">
                                <label>Icon:</label>
                                <input style="width: 300px; height: 30px; border-radius:50px; padding: 10px; "
                                    type="text" name="icon" value="{{ $item->icon }}"
                                    placeholder="Enter icon class">

                                <label>Title:</label>
                                <input style="width: 300px; height: 30px; border-radius:50px; padding: 10px; "
                                    type="text" name="title" value="{{ $item->title }}"
                                    placeholder="Enter title">
                                <label>Subtitle:</label>
                                <input style="width: 300px; height: 30px; border-radius:50px; padding: 10px; "
                                    type="text" name="subtitle" value="{{ $item->subtitle }}"
                                    placeholder="Enter subtitle">

                                <label>Description:</label>
                                <textarea style="width: 300px; height: 50px; border-radius:50px; padding: 10px; " name="description"
                                    placeholder="Enter description">{{ $item->description }}</textarea>

                                <div class="btn-group">
                                    <button type="submit" class="btn save-btn">Save</button>
                                    <button type="button" class="btn cancel-btn"
                                        onclick="toggle('journey', {{ $item->id }})">Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>
    </section>

    <section class="section__container showcase__container" id="package">
        @foreach ($showcases as $item)
            <div id="view-showcase-{{ $item->id }}">
                <div class="showcase__image">
                    <img src="{{ asset('img/' . $item->photo) }}">
                </div>
                <div class="showcase__content">
                    <h4>{{ $item->title }}</h4>
                    <p>{{ $item->description }}</p>
                    <p>{{ $item->content }}</p>
                    <div class="showcase__btn">
                        <button class="btn" onclick="toggle('showcase', {{ $item->id }})">Edit</button>
                    </div>
                </div>
            </div>

            <div id="edit-showcase-{{ $item->id }}" style="display:none;">
                <form method="POST" action="{{ route('showcase.update', $item->id) }}">
                    @csrf
                    @method('PUT')

                    <div
                        style="width: 600px; height: 300px; text-align: center;
                                border-radius:20px; justify-content: center;align-items: center; background-color:darkgrey ">
                        <label>Title: </label>
                        <input style="width: 300px; height: 50px; border-radius:50px; padding: 10px; " name="title"
                            value="{{ $item->title }}"> <br>
                        <label>Description: </label>
                        <input style="width: 300px; height: 50px; border-radius:50px; padding: 10px; "
                            name="description" value="{{ $item->description }}"> <br>
                        <label>Content: </label>
                        <input style="width: 300px; height: 50px; border-radius:50px; padding: 10px; " name="content"
                            value="{{ $item->content }}"> <br>
                        <button class="btn">Save</button>
                    </div>

                </form>
            </div>
        @endforeach
    </section>

    <section class="section__container banner__container">
        @foreach ($reytings as $item)
            <div>

                <div id="view-reyting-{{ $item->id }}">
                    <div class="banner__card">
                        <h4>{{ $item->title }}</h4>
                        <p>{{ $item->description }}</p>
                        <button style="margin-top: 20px;" class="btn "
                            onclick="toggle('reyting', {{ $item->id }})">Edit</button>
                    </div>
                </div>

                <div id="edit-reyting-{{ $item->id }}" style="display:none;">
                    <form method="POST" action="{{ route('reyting.update', $item->id) }}">
                        @csrf
                        @method('PUT')

                        <div
                            style="width: 80%; height: 200px; text-align: center;
                                border-radius:20px; justify-content: center;align-items: center; background-color:darkgrey ">
                            <input style="width: 200px; height: 50px; border-radius:50px; padding: 10px; "
                                name="title" value="{{ $item->title }}">
                            <input style="width: 200px; height: 50px; border-radius:50px; padding: 10px; "
                                name="description" value="{{ $item->description }}"> <br>
                            <button class="btn">Save</button>
                        </div>

                    </form>
                </div>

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
                <div>

                    <div id="view-discover-{{ $item->id }}">
                        <div class="discover__card">
                            <span><i class="{{ $item->icon }}"></i></span>
                            <h4>{{ $item->title }}</h4>
                            <p>{{ $item->description }}</p>
                            <button class="btn" onclick="toggle('discover', {{ $item->id }})">Edit</button>
                        </div>
                    </div>

                    <div id="edit-discover-{{ $item->id }}" style="display:none;">
                        <form method="POST" action="{{ route('discover.update', $item->id) }}">
                            @csrf
                            @method('PUT')

                            <div
                                style="width: 80%; height: 200px; text-align: center;
                                border-radius:20px; justify-content: center;align-items: center; background-color:darkgrey ">
                                <input style="width: 300px; height: 50px; border-radius:50px; padding: 10px; "
                                    name="icon" value="{{ $item->icon }}">
                                <input style="width: 300px; height: 50px; border-radius:50px; padding: 10px; "
                                    name="title" value="{{ $item->title }}">
                                <input style="width: 300px; height: 50px; border-radius:50px; padding: 10px; "
                                    name="description" value="{{ $item->description }}"> <br>

                                <button class="btn">Save</button>
                            </div>
                        </form>
                    </div>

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
    <script src="{{ asset('main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        function toggle(type, id) {
            let view = document.getElementById(`view-${type}-${id}`);
            let edit = document.getElementById(`edit-${type}-${id}`);

            if (edit.style.display === 'none' || edit.style.display === '') {
                edit.style.display = 'block';
                view.style.display = 'none';
            } else {
                edit.style.display = 'none';
                view.style.display = 'block';
            }
        }
    </script>
</body>

</html>

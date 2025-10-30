@php
    $language = App\Models\Language::all();
    $selectedLang = $language->where('code', session('lang'))->first();
    $categories = App\Models\Category::active()
        ->with([
            'subcategories' => function ($query) {
                $query->active()->with('sub2categories'); // Eager load sub2categories
            },
        ])
        ->get();
@endphp
<header class="header @if (!request()->routeIs('home')) internal-page-header @endif" id="header">
    <div class="header-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand logo me-auto order-1" href="{{ route('home') }}">
                    <img src="{{ siteLogo(null, true) }}" alt="{{ __(gs()->site_name) }}">
                </a>
                @auth
                    <div class="dropdown dropdown--profile order-2 order-lg-4 me-4 ms-lg-4 me-lg-0">
                        <div class="dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ avatar(auth()->user()->image ? getFilePath('userProfile') . '/' . auth()->user()->image : null) }}" alt="@lang('image')">
                        </div>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-link" href="{{ route('user.home') }}">
                                    <span class="icon"><i class="las la-user-circle"></i></span>
                                    <span class="text">@lang('Dashboard')</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-link" href="{{ route('user.profile.setting') }}">
                                    <span class="icon"><i class="las la-user-circle"></i></span>
                                    <span class="text">@lang('My Profile')</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-link" href="{{ route('user.change.password') }}">
                                    <span class="icon"><i class="la la-lock"></i></span>
                                    <span class="text">@lang('Password')</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-link" href="{{ route('user.twofactor') }}">
                                    <span class="icon"> <i class="la la-key"></i></span>
                                    <span class="text">@lang('2FA Security')</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-link" href="{{ route('ticket.index') }}">
                                    <span class="icon"> <i class="la la-ticket-alt"></i></span>
                                    <span class="text">@lang('Support')</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-link" href="{{ route('user.logout') }}">
                                    <span class="icon"><i class="las la-sign-out-alt"></i></span>
                                    <span class="text"> @lang('Logout')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endauth
                <button class="navbar-toggler header-button order-3" data-bs-toggle="collapse" data-bs-target="#navbarContent" type="button" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas la-bars"></i>
                </button>

                <div class="collapse navbar-collapse order-4 order-lg-2" id="navbarContent">
                    <div class="w-100 d-flex flex-column align-items-start flex-lg-row align-items-lg-center">
                        <ul class="navbar-nav nav-menu ms-auto align-items-lg-center">
                             <li class="nav-item">
                                <a class="nav-link {{ menuActive('home') }}" href="{{ route('home') }}">@lang('Home')</a>
                            </li>
            
                            @if (@$pages)
                                @foreach ($pages as $k => $data)
                                    <li class="nav-item">
                                        <a class="nav-link {{ menuActive('pages', null, $data->slug) }}" href="{{ route('pages', [$data->slug]) }}">{{ __($data->name) }}</a>
                                    </li>
                                @endforeach
                            @endif
            
                            <li class="nav-item">
                                <a class="nav-link {{ menuActive('blog') }}" href="{{ route('blog') }}">@lang('Blogs')</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ menuActive('contact') }}" href="{{ route('contact') }}">@lang('Contact')</a>
                            </li>
                            <li class="nav-item d-lg-none">
                                <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#categoriesContent" href="#" role="button">
                                    @lang('Services')
                                    <span class="nav-item__icon"><i class="las la-angle-down"></i></span>
                                </a>
                                <div class="collapse" id="categoriesContent">
                                    <ul class="vertical-menu">
                                        @foreach ($categories as $category)
                                            <li class="category-item">
                                                <a class="nav-link" href="{{ route('gig.categories', $category->id) }}">
                                                    {{ __($category->name) }}
                                                    @if ($category->subcategories->count())
                                                        <span class="nav-item__icon"><i class="las la-angle-down"></i></span>
                                                    @endif
                                                </a>
                                                @if ($category->subcategories->count())
                                                    <ul class="subcategory-list">
                                                        @foreach ($category->subcategories as $subcategory)
                                                            <li class="subcategory-item">
                                                                <a class="dropdown-item" href="{{ route('gig.subcategories', $subcategory->id) }}">
                                                                    {{ __($subcategory->name) }}
                                                                    @if ($subcategory->sub2categories->count())
                                                                        <span class="nav-item__icon"><i class="las la-angle-down"></i></span>
                                                                    @endif
                                                                </a>
                                                                @if ($subcategory->sub2categories->count())
                                                                    <ul class="sub2category-container">
                                                                        @foreach ($subcategory->sub2categories as $sub2category)
                                                                            <li class="sub2category-item">
                                                                                <a class="dropdown-item" href="{{ route('gig.sub2categories', $sub2category->id) }}">
                                                                                    {{ __($sub2category->name) }}
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        </ul>
                        <div class="navbar-action">
                            @if (gs()->multi_language)
                                <div class="dropdown-lang dropdown mt-0 d-block">
                                    <a href="#" class="language-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        <img class="flag" src="{{ getImage(getFilePath('language') . '/' . @$selectedLang->image, getFileSize('language')) }}" alt="us">
                                        <span class="language-text">{{ @$selectedLang->name }}</span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach ($language as $lang)
                                            <li><a href="{{ route('lang', $lang->code) }}"><img class="flag" src="{{ getImage(getFilePath('language') . '/' . @$lang->image, getFileSize('language')) }}" alt="@lang('image')">{{ @$lang->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @guest
                                <div class="navbar-buttons">
                                    <a class="btn pill btn--base" href="{{ route('user.login') }}">@lang('Sign In')</a>
                                    <div class="dropdown">
                                        <button class="btn pill btn-outline--base dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            @lang('Sign Up')
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{ route('user.register') }}?type=client">@lang('Client')</a>
                                            <a class="dropdown-item" href="{{ route('user.register') }}?type=provider">@lang('Provider')</a>
                                        </div>
                                    </div>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <div class="header-bottom d-none d-lg-block">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light navbar--categories">
                <button class="navbar__prev" type="button"><i class="las la-angle-left"></i></button>
                <ul class="navbar-nav nav-menu align-items-lg-center primary-nav">
                    @foreach ($categories as $category)
                        @php
                            $activeClass = '';
                            if (request()->routeIs('gig.categories') && request()->segment(3) == $category->id) {
                                $activeClass = 'active';
                            } else {
                                foreach ($category->subcategories as $subcategory) {
                                    if (request()->routeIs('gig.subcategories') && request()->segment(3) == $subcategory->id) {
                                        $activeClass = 'active';
                                        break;
                                    }
                                    // Check for sub2categories
                                    foreach ($subcategory->sub2categories as $sub2category) {
                                        if (request()->routeIs('gig.sub2categories') && request()->segment(3) == $sub2category->id) {
                                            $activeClass = 'active';
                                            break 2; // Break out of both loops
                                        }
                                    }
                                }
                            }
                        @endphp
                        <li class="nav-item dropdown {{ $activeClass }}">
                            <a class="nav-link" href="{{ route('gig.categories', $category->id) }}" aria-expanded="false">{{ __($category->name) }}</a>
                            @if ($category->subcategories->count())
                                <ul class="dropdown-menu">
                                    @foreach ($category->subcategories as $subcategory)
                                        <li class="dropdown-menu__list">
                                            <a class="dropdown-item dropdown-menu__link {{ request()->routeIs('gig.subcategories') && request()->segment(3) == $subcategory->id ? 'menuActive' : '' }}" href="{{ route('gig.subcategories', $subcategory->id) }}">
                                                {{ __($subcategory->name) }}
                                            </a>
                                            @if ($subcategory->sub2categories->count())
                                                <ul class="dropdown-menu">
                                                    @foreach ($subcategory->sub2categories as $sub2category)
                                                        <li class="dropdown-menu__list">
                                                            <a class="dropdown-item dropdown-menu__link {{ request()->routeIs('gig.sub2categories') && request()->segment(3) == $sub2category->id ? 'menuActive' : '' }}" href="{{ route('gig.sub2categories', $sub2category->id) }}">
                                                                {{ __($sub2category->name) }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <button class="navbar__next" type="button"><i class="las la-angle-right"></i></button>
            </nav>
        </div>
    </div>
</header>

@push('style')
<style>
:root {
    --primary-color: white; /* Background color */
    --text-color: red; /* Text color */
    --hover-color: #ffcccc; /* Light red for hover effect */
    --active-color: #ff9999; /* Slightly darker red for active state */
}

@media (max-width: 768px) {
    .btn.pill {
        padding: 8px 16px;
        font-size: 14px;
    }

    .dropdown-menu {
        width: 100%;
    }

    .dropdown-item {
        padding: 12px 16px;
        font-size: 14px;
    }
}

.btn.pill {
    border-radius: 50px;
    padding: 10px 20px;
    font-weight: bold;
    background-color: var(--primary-color); /* White background */
    color: var(--text-color); /* Red text */
    border: 2px solid var(--text-color); /* Red border */
}

.btn--base {
    background-color: var(--primary-color); /* White background */
    color: var(--text-color); /* Red text */
    border: 2px solid var(--text-color); /* Red border */
}

.btn-outline--base {
    background-color: var(--primary-color); /* White background */
    color: var(--text-color); /* Red text */
    border: 2px solid var(--text-color); /* Red border */
}

.dropdown-menu {
    background-color: var(--primary-color); /* White background */
    border-radius: 30px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.dropdown-item {
    padding: 10px 20px;
    color: var(--text-color); /* Red text */
    transition: background-color 0.3s ease;
}

.dropdown-item:hover {
    background-color: var(--hover-color); /* Light red background on hover */
    color: var(--text-color); /* Keep text color red on hover */
}

.dropdown-item.active {
    background-color: var(--active-color); /* Slightly darker red for active background */
    color: var(--text-color); /* Keep text color red */
}
</style>
@endpush

@push('script')
<script>
"use strict";
(function($) {
    // Function to position sub2categories based on screen width
    function positionSub2categories() {
        $('.subcategory-item').each(function() {
            var $sub2categoryContainer = $(this).find('.sub2category-container');
            if ($sub2categoryContainer.length) {
                // Check if the screen width is less than a certain threshold (e.g., 768px)
                if ($(window).width() < 768) {
                    // For mobile devices, position sub2categories below the subcategory
                    $sub2categoryContainer.css({
                        'position': 'static', // Change to static for mobile
                        'top': 'auto', // Reset top positioning
                        'left': 'auto' // Reset left positioning
                    });
                } else {
                    // For larger screens, position sub2categories to the right of the subcategory
                    $sub2categoryContainer.css({
                        'position': 'absolute', // Keep it absolute for desktop
                        'top': '0', // Align to the top of the subcategory
                        'left': '100%' // Position to the right
                    });
                }
            }
        });
    }

    // Call the function on page load
    $(document).ready(function() {
        positionSub2categories();
    });

    // Call the function on window resize
    $(window).resize(function() {
        positionSub2categories();
    });

    // Show subcategories and sub2categories on hover for desktop
    $('.nav-item, .subcategory-item').hover(
        function() {
            $(this).find('.subcategory-list, .sub2category-container').stop(true, true).slideDown(200); // Show subcategories and sub2categories
        },
        function() {
            $(this).find('.subcategory-list, .sub2category-container').stop(true, true).slideUp(200); // Hide subcategories and sub2categories
        }
    );

    // Alternatively, use click events for mobile responsiveness
    $('.nav-item > a, .subcategory-item > a').on('click', function(e) {
        e.preventDefault(); // Prevent default link behavior
        $(this).siblings('.subcategory-list, .sub2category-container').slideToggle(200); // Toggle subcategories and sub2categories
    });

    // Navbar categories navigation
    let navbarWrapper = $('.navbar--categories .navbar__wrapper');
    let navbarMenu = $('.navbar--categories .nav-menu');
    let navbarMenuItems = navbarMenu.find('.nav-item');
    let navbarMenuFirstItem = navbarMenu.find('.nav-item:first-child')[0];
    let navbarMenuLastItem = navbarMenu.find('.nav-item:last-child')[0];
    let navbarMenuPrev = $('.navbar__prev');
    let navbarMenuNext = $('.navbar__next');
    let count = 0;
    let observerOptions = {
        root: $('.navbar--categories')[0],
        rootMargin: "1px",
        threshold: 1
    }

    function moveTrack(action = '') {
        //store the length of button in track
        let totalItems = navbarMenuItems.length;

        //generate a avg width for track
        let navbarMenuAvgWidth = Math.ceil(navbarMenu[0].clientWidth / totalItems);

        //increment || decrement = next || prev
        count = action == 'next' ? count + 1 : count - 1;

        //change the css transform value
        navbarMenu.css('transform', `translateX(-${(navbarMenuAvgWidth * count)}px)`);
    }

    function setIntersectionObserver(element, ctrlBtn) {
        let observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.intersectionRatio >= 1) {
                    //disappear the prev button when the first button appears entirely
                    $(ctrlBtn).removeClass('d-block');
                } else {
                    //appear the prev button when the first button starts disappearing
                    $(ctrlBtn).addClass('d-block');
                }
            });
        }, observerOptions);

        return observer.observe(element);
    }

    setIntersectionObserver(navbarMenuFirstItem, navbarMenuPrev[0]);
    setIntersectionObserver(navbarMenuLastItem, navbarMenuNext[0]);

    $(navbarMenuPrev).on('click', function() {
        moveTrack()
    })

    $(navbarMenuNext).on('click', function() {
        moveTrack('next')
    })
})(jQuery);
</script>
<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@endpush
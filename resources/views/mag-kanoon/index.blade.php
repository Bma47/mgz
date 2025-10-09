@extends('layouts.app')


    @section('content')

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8"><script src="https://cdn.tailwindcss.com"></script>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
         body {
             margin: 0;
             padding: 0;
             overflow-x: hidden;
         }

        .scroll-container {
            height: 100vh;
            overflow-y: scroll;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
        }

        .scroll-section {
            scroll-snap-align: start;
            height: 100vh;
            position: relative;
        }

        /*.content-box {*/
        /*    background-color: rgba(0, 0, 0, 0.6);*/
        /*    backdrop-filter: blur(10px);*/
        /*    border-radius: 16px;*/
        /*    border: 1px solid rgba(255, 255, 255, 0.1);*/
        /*    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);*/
        /*    transition: all 0.5s ease;*/
        /*    max-width: 90%;*/
        /*    width: 100%;*/
        /*}*/

        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            transition: all 0.3s ease-out;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .parallax-bg {
                background-attachment: scroll; /* Better performance on mobile */
            }

            .content-box {
                padding: 1rem;
                max-width: 95%;
            }

            h2 {
                font-size: 1.5rem !important;
            }

            p {
                font-size: 1rem !important;
            }
        }

        /* Navigation dots */
        .nav-dots {
            position: fixed;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 100;
        }

        .nav-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            margin: 10px 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-dot.active {
            background-color: white;
            transform: scale(1.3);
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0) translateX(-50%);
            }
            40% {
                transform: translateY(-20px) translateX(-50%);
            }
            60% {
                transform: translateY(-10px) translateX(-50%);
            }
        }
    </style>
</head>
<body>
<!-- Main container with scroll snap -->
<div id="scrollContainer" class="scroll-container">
    <!-- القسم الأول -->
    <div id="section1" class="scroll-section flex items-center justify-center">
        <div
            class="absolute inset-0 parallax-bg z-0"
            style="background-image: url('{{url('images/sl-1.jpg')}}')"
        ></div>
{{--        <div class="content-box z-10 p-8 max-w-2xl mx-4 text-white">--}}

{{--    --}}
{{--        </div>--}}

        <!-- Scroll down indicator -->
        <div class="scroll-indicator text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </div>

    <!-- القسم الثاني -->
    <div id="section2" class="scroll-section flex items-center justify-center">
        <div
            class="absolute inset-0 parallax-bg z-0"
            style="background-image: url('{{url('images/sl-2.jpg')}}')"
        ></div>
{{--        <div class="content-box z-10 p-8 max-w-2xl mx-4 text-white">--}}

{{--        </div>--}}
    </div>
</div>

<!-- Navigation dots -->
<!--<div class="nav-dots">-->
<!--    <div class="nav-dot active" data-section="section1"></div>-->
<!--    <div class="nav-dot" data-section="section2"></div>-->
<!--</div>-->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const scrollContainer = document.getElementById('scrollContainer');
        const sections = document.querySelectorAll('.scroll-section');
        const navDots = document.querySelectorAll('.nav-dot');
        let isScrolling = false;
        let currentSection = 0;

        // Initialize navigation dots
        navDots.forEach(dot => {
            dot.addEventListener('click', function() {
                const targetSection = this.getAttribute('data-section');
                document.getElementById(targetSection).scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Update active dot based on current section
        function updateActiveDot() {
            const scrollPosition = window.scrollY;

            sections.forEach((section, index) => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;

                if (scrollPosition >= sectionTop - sectionHeight / 3 &&
                    scrollPosition < sectionTop + sectionHeight - sectionHeight / 3) {
                    navDots.forEach(dot => dot.classList.remove('active'));
                    navDots[index].classList.add('active');
                    currentSection = index;
                }
            });
        }

        // Handle scroll events
        window.addEventListener('scroll', function() {
            updateActiveDot();
        });

        // Custom scroll behavior



        // Handle keyboard navigation
        window.addEventListener('keydown', function(e) {
            if ([32, 33, 34, 38, 40].indexOf(e.keyCode) > -1) {
                e.preventDefault();

                if ((e.keyCode === 40 || e.keyCode === 34 || e.keyCode === 32) && currentSection < sections.length - 1) {
                    // Down arrow, Page Down, or Space
                    currentSection++;
                    sections[currentSection].scrollIntoView({ behavior: 'smooth' });
                } else if ((e.keyCode === 38 || e.keyCode === 33) && currentSection > 0) {
                    // Up arrow or Page Up
                    currentSection--;
                    sections[currentSection].scrollIntoView({ behavior: 'smooth' });
                }
            }
        }, { passive: false });

        // Handle touch events for mobile
        let touchStartY = 0;
        let touchEndY = 0;

        window.addEventListener('touchstart', function(e) {
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });

        window.addEventListener('touchend', function(e) {
            if (isScrolling) return;

            touchEndY = e.changedTouches[0].screenY;
            const touchDiff = touchStartY - touchEndY;

            // If the swipe is significant enough
            if (Math.abs(touchDiff) > 50) {
                isScrolling = true;

                if (touchDiff > 0 && currentSection < sections.length - 1) {
                    // Swipe up - go to next section
                    currentSection++;
                    sections[currentSection].scrollIntoView({ behavior: 'smooth' });
                } else if (touchDiff < 0 && currentSection > 0) {
                    // Swipe down - go to previous section
                    currentSection--;
                    sections[currentSection].scrollIntoView({ behavior: 'smooth' });
                }

                setTimeout(() => {
                    isScrolling = false;
                }, 1000);
            }
        }, { passive: true });

        // Initialize
        updateActiveDot();
    });
</script>





<div class="content-section">
    <!-- Latest Issues Section -->
    <section class="container mx-auto py-12 px-4">
        <h2 class="text-3xl font-bold text-center text-purple-800 mb-8">{{ __('messages.latest_issues') }}</h2>


        {{-- Latest Issues --}}

            @if(isset($latestIssues) && count($latestIssues) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 border border-gray-200 p-5 rounded shadow">
                    @foreach($latestIssues as $issue)
                        <div class="magazine-card bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl">
                            <div class="relative aspect-[3/4] overflow-hidden group">
                                @if($issue->cover_image)
                                    <img src="{{ asset('storage/' . $issue->cover_image) }}" alt="{{ $issue->title }}" class="object-cover w-full h-full" />
                                @else
                                    <img src="{{ asset('images/slider1.jpg') }}" alt="{{ $issue->title }}" class="object-cover w-full h-full" />
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                                    <div class="p-4 w-full">
                                        <div class="flex justify-between items-center">
                                            <span class="bg-[#e34c03] text-white text-xs px-2 py-1 rounded-full">{{ $issue->created_at->format('Y/m/d') }}</span>
                                            <span class="bg-[#e34c03] text-white text-xs px-2 py-1 rounded-full">{{ __('messages.issue') }} {{ $loop->iteration }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 bg-[#340086] text-white">
                                <div class="flex items-center justify-between mb-2">
                                    <p class="text-base font-medium line-clamp-1">{{ $issue->title }}</p>
                                </div>
                                <p class="text-sm text-white line-clamp-3">
                                    {{ __('messages.latest_issue_description') }}
                                </p>
                            </div>
                            <div class="p-6 pt-0 bg-[#340086] text-white">
                                <div class="flex gap-2">
                                    <a href="{{ route('pdfs.show', $issue) }}" target="_blank"
                                       class="flex-1 text-center bg-purple-100 text-[#340086] hover:bg-[#ec4d00] font-semibold py-2 px-4 rounded-lg  hover:text-white transition duration-300">
                                        <i class="fa-solid fa-book-open mr-2"></i> {{ __('messages.browse') }}
                                    </a>
                                   
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 bg-white rounded-lg shadow-md">
                    <i class="fa-solid fa-book-open text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-500">{{ __('messages.no_issues_available') }}</p>
                    <p class="text-sm text-gray-400 mt-2">{{ __('messages.new_issues_coming') }}</p>
                </div>
            @endif
            <div class="mt-8 flex justify-center">
                {{ $latestIssues->links() }}
            </div>
        </div>
    </section>








    <section class="container mx-auto py-12 px-4">
        {{-- Latest Activities --}}
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-center text-purple-800 mb-8">{{ __('messages.latest_activities') }}</h2>

            @if(isset($latestActivity) && count($latestActivity) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 border border-gray-200 p-5 rounded shadow">
                    @foreach($latestActivity as $activity)
                        <div class="magazine-card bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl">
                            <div class="relative aspect-[3/4] overflow-hidden group">
                                @if($activity->cover_image)
                                    <img src="{{ asset('storage/' . $activity->cover_image) }}" alt="{{ $activity->title }}" class="object-cover w-full h-full" />
                                @else
                                    <img src="{{ asset('images/slider1.jpg') }}" alt="{{ $activity->title }}" class="object-cover w-full h-full" />
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                                    <div class="p-4 w-full">
                                        <div class="flex justify-between items-center">
                                            <span class="bg-[#e34c03] text-white text-xs px-2 py-1 rounded-full">{{ $activity->created_at->format('Y/m/d') }}</span>
                                            <span class="bg-[#e34c03] text-white text-xs px-2 py-1 rounded-full">{{ __('messages.activity') }} {{ $loop->iteration }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                              <div class="p-6 bg-[#340086] text-white ">
                                <div class="flex items-center justify-between mb-2">
                                    <p class="text-base font-medium line-clamp-1">{{ $activity->title }}</p>
                                </div>
                                <p class="text-sm text-white  flex-md-shrink-1 line-clamp-2">
                                    {{ $activity->description ?: __('messages.no_description') }}
                                </p>
                            </div>
                            <div class="p-6 pt-0 bg-[#340086] text-white  ">
                                <div class="flex justify-between items-center gap-2">
                                    <a href="{{ route('activities.show', $activity) }}" target="_blank"
                                       class="flex-1 text-center bg-purple-100 text-[#340086] hover:bg-[#ec4d00] font-semibold py-2 px-4 rounded-lg  hover:text-white transition duration-300">
                                        <i class="fa-solid fa-book-open mr-2"></i> {{ __('messages.browse') }}
                                    </a>

                                
                                </div>
                            </div>
                        </div>
      @endforeach
            </div>
        @else
            <div class="text-center py-8 bg-white rounded-lg shadow-md">
                <i class="fa-solid fa-book-open text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-500">{{ __('messages.no_activities_available') }}</p>
                <p class="text-sm text-gray-400 mt-2">{{ __('messages.new_activities_coming') }}</p>
            </div>
        @endif
        <div class="mt-8 flex justify-center">
            {{ $latestActivity->links() }}
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bgOne = document.getElementById('bg-one');
        const bgTwo = document.getElementById('bg-two');

        // Check if elements exist
        if (!bgOne || !bgTwo) return;

        // Initial position
        let lastScrollY = window.scrollY;
        updateParallax();

        // Throttle scroll events for better performance
        let ticking = false;

        window.addEventListener('scroll', function() {
            lastScrollY = window.scrollY;

            if (!ticking) {
                window.requestAnimationFrame(function() {
                    updateParallax();
                    ticking = false;
                });

                ticking = true;
            }
        });

        // Handle resize events
        window.addEventListener('resize', updateParallax);

        // Update parallax effect
        function updateParallax() {
            // Only apply parallax effect if not on a small device
            if (window.innerWidth > 768) {
                // First background scrolls slower (30% of scroll speed)
                bgOne.style.transform = `translateY(${lastScrollY * 0.3}px)`;

                // Second background scrolls faster (60% of scroll speed)
                bgTwo.style.transform = `translateY(${lastScrollY * 0.6}px)`;
            } else {
                // Reset transforms on mobile for better performance
                bgOne.style.transform = 'none';
                bgTwo.style.transform = 'none';
            }
        }
    });
</script>
</body>
</html>

@endsection


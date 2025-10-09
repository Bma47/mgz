{{--@extends('layouts.app')--}}

{{--@section('title') الرئيسية @endsection--}}

{{--@section('content')--}}
{{--    <div class="container mx-auto">--}}
{{--        <!-- Hero Section with Improved Animation -->--}}
{{--        <section class="mb-5">--}}
{{--            <div class="image-hero relative flex items-center justify-center text-center overflow-hidden bg-gradient-to-b from-purple-600 to-purple-800 h-screen">--}}
{{--                <!-- Background Image with Parallax Effect -->--}}
{{--                <style>--}}
{{--                    @media (min-width: 340px) and (max-width: 640px) {--}}
{{--                        .image-hero {--}}
{{--                            height: 70vh;--}}
{{--                        }--}}
{{--                    }--}}
{{--                    .parallax {--}}
{{--                        transform: translateZ(0);--}}
{{--                        transition: transform 0.5s ease-out;--}}
{{--                    }--}}
{{--                    .fade-in {--}}
{{--                        animation: fadeIn 1.5s ease-in-out;--}}
{{--                    }--}}
{{--                    @keyframes fadeIn {--}}
{{--                        from { opacity: 0; transform: translateY(20px); }--}}
{{--                        to { opacity: 1; transform: translateY(0); }--}}
{{--                    }--}}
{{--                </style>--}}

{{--                <img id="sliderImage"--}}
{{--                     src="{{ asset('images/slider-orginal.jpg') }}"--}}
{{--                     alt="مجلة 8 كانون للأطفال"--}}
{{--                     class="absolute inset-0 w-full h-full object-fill opacity-80 transition-all duration-1000 parallax">--}}

{{--                <!-- Black Overlay -->--}}
{{--                <div class="absolute inset-0 bg-black opacity-40"></div>--}}

{{--                <!-- Content with Animation -->--}}
{{--                <div class="relative z-10 text-white px-6 fade-in">--}}
{{--                    <h1 class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg">مجلة 8 كانون للأطفال</h1>--}}
{{--                    <p class="text-lg md:text-2xl mb-6 drop-shadow-md">مجلة تعليمية وترفيهية للأطفال</p>--}}
{{--                    <div class="flex flex-col sm:flex-row gap-4 justify-center">--}}
{{--                        <a href="{{route('mag-kanoon.issue')}}"--}}
{{--                           class="inline-block bg-orange-700 text-white font-semibold py-3 px-6 rounded-full shadow-lg hover:bg-purple-700 hover:text-white transition duration-300 transform hover:scale-105">--}}
{{--                            تصفح الإصدارات--}}
{{--                        </a>--}}
{{--                        <a href="{{route('posts.index')}}"--}}
{{--                           class="inline-block bg-white text-purple-700 font-semibold py-3 px-6 rounded-full shadow-lg hover:bg-purple-700 hover:text-white transition duration-300 transform hover:scale-105">--}}
{{--                            استكشف النشاطات--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </section>--}}
{{--    </div>--}}

{{--    <script>--}}
{{--        // Enhanced slider with fade transitions--}}
{{--        const images = [--}}
{{--            "{{ asset('images/slider-orginal.jpg') }}",--}}
{{--            "{{ asset('images/slider-2.jpg') }}",--}}
{{--            "{{ asset('images/slider-orginal.jpg') }}"--}}
{{--        ];--}}

{{--        let current = 0;--}}
{{--        const slider = document.getElementById('sliderImage');--}}

{{--        // Parallax effect on scroll--}}
{{--        window.addEventListener('scroll', function() {--}}
{{--            const scrollPosition = window.scrollY;--}}
{{--            if (slider) {--}}
{{--                slider.style.transform = `translateY(${scrollPosition * 0.2}px)`;--}}
{{--            }--}}
{{--        });--}}

{{--        setInterval(() => {--}}
{{--            slider.classList.add('opacity-0');--}}

{{--            setTimeout(() => {--}}
{{--                current = (current + 1) % images.length;--}}
{{--                slider.src = images[current];--}}
{{--                slider.classList.remove('opacity-0');--}}
{{--            }, 500);--}}
{{--        }, 5000);--}}
{{--    </script>--}}


{{--    <section class="my-16 border shadow-md p-4 m-4 rounded-lg bg-gray-50">--}}
{{--        <div class="flex justify-between items-center mb-8 text-center mr-3">--}}
{{--            <h2 class="text-2xl font-bold p-5 m-5 bg-[#340086] text-white rounded-lg shadow-lg transform hover:scale-105 transition-transform duration-300">أحدث الإصدارات</h2>--}}
{{--            <a href="{{route('mag-kanoon.issue')}}" class="me-3 border-[#340086] text-[#340086] bg-white border font-semibold py-3 px-6 rounded-lg shadow-lg hover:bg-[#340086] hover:text-white transition duration-300">--}}
{{--                عرض الكل--}}
{{--            </a>--}}
{{--        </div>--}}

{{--        @if(isset($pdfs) && count($pdfs) > 0)--}}
{{--            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">--}}
{{--                @foreach($pdfs as $pdf)--}}
{{--                    <!-- كارت فردي محسن -->--}}
{{--                    <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col border p-1 transform  transition-all duration-300 hover:shadow-xl">--}}
{{--                        <div class="relative group">--}}
{{--                            @if($pdf->cover_image)--}}
{{--                                <img src="{{ asset('storage/' . $pdf->cover_image) }}" alt="{{ $pdf->title }}" class="w-full h-100 object-fit-md-contain rounded group-hover:opacity-90 transition-opacity duration-300">--}}
{{--                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">--}}
{{--                                    <div class="p-4 w-full">--}}
{{--                                        <p class="text-white font-bold">{{ $pdf->title }}</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @else--}}
{{--                                <img src="{{ asset('images/slider1.jpg') }}" alt="{{ $pdf->title }}" class="w-full h-100 object-cover group-hover:opacity-90 transition-opacity duration-300">--}}
{{--                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">--}}
{{--                                    <div class="p-4 w-full">--}}
{{--                                        <p class="text-white font-bold">{{ $pdf->title }}</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                        <div class="p-4 flex flex-col justify-between flex-grow">--}}
{{--                            <div>--}}
{{--                                <p class="font-bold text-xl mb-2">{{ $pdf->title }}</p>--}}
{{--                                <p class="text-gray-500 text-sm mb-2">تاريخ النشر: {{ $pdf->created_at}}</p>--}}
{{--                                <p class="text-gray-700 text-sm mb-4">استمتع بأحدث إصدار من مجلة 8 كانون للأطفال، مليء بالقصص والأنشطة الممتعة والتعليمية.</p>--}}
{{--                            </div>--}}
{{--                            <div class="mt-auto flex gap-2">--}}
{{--                                <a href="{{ route('pdfs.show', $pdf) }}" target="_blank"--}}
{{--                                   class="flex-1 text-center border border-purple-700 text-purple-700 bg-white font-semibold py-2 px-4 rounded-lg hover:bg-purple-700 hover:text-white transition duration-300">--}}
{{--                                    <i class="fa-solid fa-book-open mr-2"></i> تصفح--}}
{{--                                </a>--}}
{{--                                <a href="#" class="flex items-center justify-center w-10 h-10 border border-orange-500 text-orange-500 rounded-lg hover:bg-orange-500 hover:text-white transition duration-300">--}}
{{--                                    <i class="fa-solid fa-share-nodes"></i>--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}
        @else
            <div class="text-center py-8 bg-white rounded-lg shadow-md">
                <i class="fa-solid fa-book-open text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-500">لا توجد إصدارات متاحة حالياً</p>
                <p class="text-sm text-gray-400 mt-2">سيتم إضافة إصدارات جديدة قريباً</p>
            </div>
        @endif
{{--    </section>--}}



{{--    <!-- Latest Activities Section with Enhanced Cards -->--}}
{{--    <section class="my-16 border p-4 m-4 border shadow-md rounded-lg bg-gray-50">--}}
{{--        <div class="flex justify-between items-center mb-8 text-center mr-3">--}}
{{--            <h2 class="text-2xl font-bold p-5 m-5 text-white border rounded-lg shadow-lg bg-[#340086] transform hover:scale-105 transition-transform duration-300">أحدث النشاطات</h2>--}}
{{--            <a href="{{route('posts.index')}}" class="me-3 border-[#340086] text-[#340086] bg-white border font-semibold py-3 px-6 rounded-lg shadow-lg hover:bg-[#340086] hover:text-white transition duration-300">--}}
{{--                عرض الكل--}}
{{--            </a>--}}
{{--        </div>--}}

{{--        @if(isset($posts) && count($posts) > 0)--}}
{{--            <!-- Search and Filter (New Feature) -->--}}
{{--            <div class="mb-8 bg-white p-4 rounded-lg shadow-md">--}}

{{--            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 p-6">--}}
{{--                @foreach ($posts as $post)--}}
{{--                    <div class="bg-white rounded-lg shadow-md flex flex-col h-full overflow-hidden transform  transition-all duration-300 hover:shadow-xl">--}}
{{--                        <div class="w-full h-64 overflow-hidden relative group">--}}
{{--                            @if ($post->image_path)--}}
{{--                                <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">--}}
{{--                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">--}}
{{--                                    <div class="p-4 w-full">--}}
{{--                                        <div class="flex justify-between items-center">--}}
{{--                                            <span class="bg-orange-500 text-white text-xs px-2 py-1 rounded">نشاط</span>--}}
{{--                                            <span class="text-white text-sm">{{ $post->created_at->format('Y-m-d') }}</span>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @else--}}
{{--                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">--}}
{{--                                    <span class="text-gray-500">لا توجد صورة</span>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                        <div class="p-6 flex-1 flex flex-col">--}}
{{--                            <h5 class="text-xl font-semibold mb-2">{{ $post->title }}</h5>--}}
{{--                            <p class="text-gray-500 text-sm mb-2">تاريخ النشر: {{ $post->created_at}}</p>--}}
{{--                            <p class="text-gray-700 flex-1">{!! \Illuminate\Support\Str::limit(strip_tags($post->description), 100) !!}</p>--}}

{{--                            <!-- Activity Stats -->--}}
{{--                            <div class="flex justify-between text-sm text-gray-500 my-4">--}}
{{--                                <span class="flex items-center">--}}
{{--                                    <i class="fa-solid fa-eye mr-1"></i> 125 مشاهدة--}}
{{--                                </span>--}}
{{--                                <span class="flex items-center">--}}
{{--                                    <i class="fa-solid fa-comment mr-1"></i> {{ $post->comments->count() }} تعليق--}}
{{--                                </span>--}}
{{--                                <span class="flex items-center">--}}
{{--                                    <i class="fa-solid fa-share mr-1"></i> 8 مشاركة--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="p-6 border-t mt-auto">--}}
{{--                            <div class="flex gap-2">--}}
{{--                                <a href="{{ route('posts.show', $post) }}" class="flex-1 text-center border border-[#340086] text-[#340086] hover:bg-[#340086] hover:text-white font-semibold py-2 rounded-lg transition duration-300">--}}
{{--                                    <i class="fa-solid fa-eye mr-2"></i> عرض النشاط--}}
{{--                                </a>--}}
{{--                                <button class="flex items-center justify-center w-10 h-10 border border-orange-500 text-orange-500 rounded-lg hover:bg-orange-500 hover:text-white transition duration-300">--}}
{{--                                    <i class="fa-solid fa-share-nodes"></i>--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}
{{--        @else--}}
{{--            <div class="text-center py-8 bg-white rounded-lg shadow-md">--}}
{{--                <i class="fa-solid fa-calendar-xmark text-gray-400 text-5xl mb-4"></i>--}}
{{--                <p class="text-gray-500">لا توجد نشاطات متاحة حالياً</p>--}}
{{--                <p class="text-sm text-gray-400 mt-2">سيتم إضافة نشاطات جديدة قريباً</p>--}}
{{--            </div>--}}
{{--        @endif--}}

{{--        <!-- روابط التصفح -->--}}
{{--        <div class="mt-6">--}}
{{--            {{ $posts->links() }}--}}
{{--        </div>--}}
{{--    </section>--}}




{{--@endsection--}}

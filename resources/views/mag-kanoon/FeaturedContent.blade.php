@extends('layouts.app')

@section('title') محتويات مميزة @endsection

@section('content')
    <div style="background: var(--bg-nav)" class=" py-12 text-white text-center">
        <h2 class="text-3xl font-bold mb-2">            محتويات مميزة
        </h2>
    </div>


    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <!-- Section Title -->

            <!-- Top Three Cards - Empty Version -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Empty Card 1 -->
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="mx-auto bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i  class="fa-solid fa-lightbulb "></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-right"> تجارب علمية</h3>
                    <p class="text-gray-600 text-sm mb-4 text-right">
                        اكتشف روعة العلوم مع تجارب بسيطة ومسلية! خطوات سهلة وآمنة تثير فضول الأطفال وتساعدهم على فهم الظواهر العلمية بطريقة ممتعة ومشوقة.
                    </p>                    <div class="text-right">
                        <a href="#" class="text-purple-600 text-sm hover:underline">← اكتشف المزيد</a>
                    </div>
                </div>

                <!-- Empty Card 2 -->
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="mx-auto bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-right">أنشطة إبداعية</h3>
                    <p class="text-gray-600 text-sm mb-4 text-right">
                        أطلق العنان لمخيلتك مع أنشطة فنية وحِرفية رائعة! نصنع معًا أعمالًا يدوية مبتكرة تعزز الإبداع وتنمّي المهارات الحركية لدى الأطفال.
                    </p>
                    <div class="text-right">
                        <span class="inline-block bg-red-100 text-red-600 text-xs px-3 py-1 rounded-full">قريباً...</span>
                    </div>
                </div>

                <!-- Empty Card 3 -->
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="mx-auto bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fa-solid fa-book"></i>                    </div>
                    <h3 class="text-xl font-bold mb-2 text-right">قصص مصورة</h3>
                    <p class="text-gray-600 text-sm mb-4 text-right">
                        رحلة ممتعة بين صفحات القصص المصورة، حيث الشخصيات اللطيفة والمغامرات الشيقة التي تغذي الخيال وتزرع القيم الجميلة في قلوب الصغار.
                    </p>
                    <div class="text-right">
                        <a href="#" class="text-purple-600 text-sm hover:underline">← اكتشف المزيد</a>
                    </div>
                </div>
            </div>

            <!-- Empty Bottom Banner Card -->
            <div class="bg-white rounded-lg shadow-md p-6 overflow-hidden">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-1/3 mb-6 md:mb-0">
                        <!-- Image placeholder -->
                        <img src="{{asset('images/card-1.jpg')}}" alt="">
                        <div class="bg-gray-200 w-full h-auto rounded"></div>
                    </div>
                    <div class="md:w-2/3 md:pr-8 text-right">
                        <h3 class="text-2xl font-bold text-purple-700 mb-3">عنوان البانر</h3>
                        <p class="text-gray-600 mb-4">وصف البانر يظهر هنا</p>
                        <a href="#" class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-full transition duration-300">
                            زر الدعوة للعمل
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

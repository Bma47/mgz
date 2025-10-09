@extends('layouts.app')

@section('title') عن المجلة @endsection

@section('content')

    <!-- عنوان الصفحة -->
    <div style="background: var(--bg-nav);" class="py-12 text-white text-center  border-t-2  border-dashed border-orange-700">
        <h2 class="text-3xl font-bold mb-2">          عن المجلة
        </h2>
    </div>

    <!-- محتوى الصفحة -->
    <div class="container mx-auto py-12 px-6">

        <!-- قسم القصة -->
        <div class="bg-white rounded-3xl shadow-xl p-10 mb-14 transition-transform hover:scale-[1.02]">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b-4 pb-2 border-orange-300 inline-block">قصتنا</h2>
            <div class="flex flex-col md:flex-row items-center gap-8 mt-6">
                <img src="{{ asset('images/magazine.png') }}" alt="Children Illustration" class="w-full md:w-1/2 rounded-xl shadow-lg">
                <p class="text-gray-700 leading-relaxed text-lg md:text-xl">
                    انطلقت مجلة <strong>مجلة 8 كانون</strong> كأول مجلة للأطفال من فكرة بسيطة: توفير محتوى عربي أصيل وهادف يجمع بين المتعة والفائدة.
                    <br><br>
                    تأسست المجلة بمبادرة من معلمين وكتّاب وفنانين، بهدف غرس حب القراءة والفكر الإبداعي في عقول الأطفال.
                    <br><br>
                    رؤيتنا أن نبني جيلًا ناضجًا مبدعًا، تغذيه القصة وتحفزه الخيال، وتدعمه القيم النبيلة.
                </p>
            </div>
        </div>

        <!-- قسم الرسالة -->
        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center underline decoration-orange-400 underline-offset-4">رسالتنا</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- بطاقة -->
                <div class="bg-gradient-to-br from-orange-100 to-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                    <h3 class="text-2xl font-semibold text-orange-600 mb-3">تعليم ممتع</h3>
                    <p class="text-gray-700 text-md leading-relaxed">
                        تقديم المعرفة بأسلوب جذاب يحفّز الأطفال على التعلّم ويشعل خيالهم وابتكارهم.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-green-100 to-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                    <h3 class="text-2xl font-semibold text-green-600 mb-3">تنمية المهارات</h3>
                    <p class="text-gray-700 text-md leading-relaxed">
                        نطوّر مهارات الأطفال عبر أنشطة تفاعلية وتمارين مصمّمة خصيصًا لكل مرحلة عمرية.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-yellow-100 to-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                    <h3 class="text-2xl font-semibold text-yellow-600 mb-3">تعزيز القيم</h3>
                    <p class="text-gray-700 text-md leading-relaxed">
                        نزرع القيم النبيلة من خلال القصص والأنشطة التي تعزز الاحترام، الصدق، والتعاون.
                    </p>
                </div>

            </div>
        </div>

    </div>

@endsection

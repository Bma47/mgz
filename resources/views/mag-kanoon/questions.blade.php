@extends('layouts.app')

@section('title') عن المجلة @endsection

@section('content')

    <div style="background: var(--bg-nav);" class="py-12 text-white text-center  border-t-2  border-dashed border-orange-700">
        <h2 class="text-3xl font-bold mb-2">        اسألة شائعة
        </h2>
    </div>



        <div class="grid gap-8 md:grid-cols-2 p-5">
            <!-- نافذة 1 -->
            <div class="bg-white shadow-2xl rounded-2xl p-6 hover:scale-95 transform transition duration-300">
                <h2 class="text-2xl font-semibold text-indigo-600 mb-4">لماذا سُمِّيت مجلة 8 كانون؟</h2>
                <p class="text-gray-700 leading-relaxed">
                    اختارت المجلة اسم "8 كانون" تخليدًا لليوم الذي نُسجت فيه أولى خيوط التغيير،
                    عندما بدأت الحكاية الحقيقية لأحلامٍ تنتفض من رماد الألم.
                    "8 كانون" هو الرمز، هو البداية التي ستبقى تنبض بالحياة.
                </p>
            </div>

            

            <!-- نافذة 3 -->
            <div class="bg-white shadow-2xl rounded-2xl p-6 hover:scale-95 transform transition duration-300">
                <h2 class="text-2xl font-semibold text-indigo-600 mb-4">ما هي رؤية المجلة؟</h2>
                <p class="text-gray-700 leading-relaxed">
                    هي ذات رؤى متعددة :
                    رؤية قصيرة المدى :
                    وهي تسعى لمعالجة رواسب الاقتتال وما فعلته سنوات الحرب الطويلة في نفوس الأطفال.
                    رؤية طويلة المدى :
                    تسعى مجلة 8 كانون للأطفال أن تكون جزء أساسي في حياة الطفل ومساندة له في الكبر وخير صديق له في الذكريات السعيدة التي ستسعى أن تصنعها لها ، وذلك بالمحتوى الهادف والبناء.

                </p>
            </div>



            <!-- نافذة 4 -->
            <div class="bg-white shadow-2xl rounded-2xl p-6 hover:scale-95 transform transition duration-300">
                <h2 class="text-2xl font-semibold text-indigo-600 mb-4">لمن تُوجه مجلة 8 كانون رسالتها؟</h2>
                <p class="text-gray-700 leading-relaxed">

                    إلى صناع المستقبل وأبطال الغد الجميل، إلى أولائك الأطفال الذين سيصنعون مستقبل بلادهم بأيديهم، ويعلمون الجميع كيف استطاعوا أن يبنوا بلدهم لكي  يعيش الجميع في سلام واطمئنان.
                </p>
            </div>
        </div>
    </div>
@endsection

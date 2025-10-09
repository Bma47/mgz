@extends('layouts.app')

@section('title') تواصل معنا @endsection

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mt-4 text-center max-w-xl mx-auto" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-center min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl w-full bg-[#340086] shadow-lg rounded-xl p-8 space-y-6">
            <div class="text-center">
                <h1 class="text-4xl font-extrabold text-white">تواصل معنا</h1>
                <p class="mt-2 text-lg  text-white">يرجى تعبئة النموذج لبدء المحادثة معنا.</p>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="sr-only">الاسم الكامل</label>
                    <input type="text" name="name" id="name" placeholder="الاسم الكامل"
                           class="w-full px-4 py-3 rounded-lg  focus:ring-2 focus:ring-[#fa4d00] focus:outline-none text-dark"
                           required>
                </div>

                <div>
                    <label for="email" class="sr-only">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" placeholder="البريد الإلكتروني"
                           class="w-full px-4 py-3 rounded-lg  focus:ring-2 focus:ring-[#fa4d00] focus:outline-none text-dark"
                           required>
                </div>

                <div>
                    <label for="tel" class="sr-only">رقم الهاتف</label>
                    <input type="tel" name="tel" id="tel" placeholder="رقم الهاتف"
                           class="w-full px-4 py-3 rounded-lg  focus:ring-2 focus:ring-[#fa4d00] focus:outline-none text-dark"
                           required>
                </div>

                <div>
                    <label for="description" class="sr-only">رسالتك</label>
                    <textarea name="description" id="description" rows="4" placeholder="اكتب رسالتك هنا..."
                              class="w-full px-4 py-3 rounded-lg  focus:ring-2 focus:ring-[#fa4d00] focus:outline-none text-dark"
                              required></textarea>
                </div>

                <div>
                    <button type="submit"
                            class="w-full border  bg-[#fa4d00] text-white py-3 rounded-lg hover:bg-[#340086] transition duration-300 ease-in-out font-semibold shadow-md">
                        إرسال
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title') نشاطات @endsection




@section('content')
    <div style="background: var(--bg-nav)" class=" py-12 text-white text-center">
        <h2 class="text-3xl font-bold mb-2">            إصدارات المجلة
        </h2>
    </div>








    @if (session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 3000)"
            class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 shadow-sm transition-opacity"
        >
            {{ session('success') }}
        </div>
    @endif
    @auth
        @if(auth()->user()->is_admin)
            {{-- Upload PDF Form --}}
            <div class="max-w-xl mx-auto p-4 bg-white rounded-lg shadow">
                <form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    <input type="text" name="title" placeholder="عنوان الملف" required
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring">
                    <input type="file" name="file" accept="application/pdf" required
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                        رفع الملف
                    </button>
                </form>
            </div>
        @endif
    @endauth


    {{-- PDF Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
        @foreach($activities as $activity)
            <div class="w-full bg-white rounded-lg p-6 flex flex-col justify-center items-center border m-2 shadow">
                <div class="mb-4">
                    <img class=" object-center object-cover "
                         src="{{ asset('images/test.jpg') }}" alt="PDF Icon">
                </div>
                <div class="text-center">
                    <p class="font-semibold mb-4">{{ $activity->title }}</p>
                    <div class="flex justify-center space-x-4">
                        <a href="{{ route('pdfs.show', $activity) }}" target="_blank"
                           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                            <i class="fa-regular fa-eye"></i>
                        </a>
                        @auth
                            @if(auth()->user()->is_admin)
                                <form action="{{ route('pdfs.destroy', $activity) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        @endauth

                    </div>
                </div>


            </div>
        @endforeach

    </div>


@endsection

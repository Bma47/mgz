@extends('layouts.app')

@section('title') إصدارات المجلة @endsection

@section('content')
    <div style="background: var(--bg-nav);" class="py-12 text-white text-center border-t-2 border-dashed border-orange-700">
        <h2 class="text-3xl font-bold mb-2">إصدارات المجلة</h2>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <!-- Success Message -->
        @if (session('success'))
            <div id="success-alert"
                 class="mb-8 rounded-lg bg-green-50 border-l-4 border-green-500 text-green-700 p-4 shadow-md flex justify-between items-center"
                 x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 5000)"
            >
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-green-700 hover:text-green-900">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Upload Form (Admin Only) -->
        @auth
            @if(auth()->user()->is_admin)
                <div class="bg-white rounded-xl shadow-lg mb-12 overflow-hidden transition-all duration-300 hover:shadow-xl">
                    <div class="bg-gradient-to-r from-[#340086] to-purple-700 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            إضافة إصدار جديد
                        </h2>
                    </div>

                    <div class="p-6">
                        <form id="uploadForm" action="{{ route('pdfs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">عنوان الإصدار <span class="text-red-500">*</span></label>
                                    <input
                                        type="text"
                                        id="title"
                                        name="title"
                                        placeholder="أدخل عنوان الإصدار"
                                        required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#340086] focus:border-transparent transition duration-200 outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                        وصف الإصدار <span class="text-red-500">*</span>
                                    </label>
                                    <textarea
                                        id="description"
                                        name="description"
                                        placeholder="أدخل وصف الإصدار"
                                        required
                                        rows="10"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#340086] focus:border-transparent transition duration-200 outline-none resize-none"
                                    ></textarea>
                                    <!-- In your form -->
                                    <div>
                                        <label for="youtube_link" class="block text-sm font-medium text-gray-700 mb-2">
                                            رابط يوتيوب (اختياري)
                                        </label>
                                        <input
                                            type="url"
                                            id="youtube_link"
                                            name="youtube_link"
                                            placeholder="أدخل رابط فيديو يوتيوب (اختياري)"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#340086] focus:border-transparent transition duration-200 outline-none"
                                        >
                                        <p class="mt-1 text-xs text-gray-500">مثال: https://www.youtube.com/watch?v=XXXXXXXXXXX</p>
                                    </div>

                                    <div>
                                        <label for="instagram_link" class="block text-sm font-medium text-gray-700 mb-2">
                                            رابط انستغرام (اختياري)
                                        </label>
                                        <input
                                            type="url"
                                            id="instagram_link"
                                            name="instagram_link"
                                            placeholder="أدخل رابط منشور انستغرام (اختياري)"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#340086] focus:border-transparent transition duration-200 outline-none"
                                        >
                                        <p class="mt-1 text-xs text-gray-500">مثال: https://www.instagram.com/p/XXXXXXXXXXX/</p>
                                    </div>
                                </div>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- PDF Upload -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">ملف المجلة (PDF) <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <input type="file" name="file" id="pdf-file" accept="application/pdf" required class="hidden">
                                        <label for="pdf-file" class="cursor-pointer flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-[#340086] bg-gray-50 rounded-lg hover:bg-purple-50 transition-all duration-300">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <svg class="w-10 h-10 mb-3 text-[#340086]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                                </svg>
                                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">اضغط للاختيار</span> أو اسحب وأفلت</p>
                                                <p class="text-xs text-gray-500">PDF (الحد الأقصى: 20 ميجابايت)</p>
                                            </div>
                                        </label>
                                        <div id="pdf-preview" class="hidden mt-3">
                                            <div class="flex items-center p-2 bg-purple-50 rounded-lg">
                                                <svg class="w-8 h-8 text-[#340086] mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                                </svg>
                                                <div class="flex-1 min-w-0">
                                                    <p id="pdf-name" class="text-sm font-medium text-gray-900 truncate"></p>
                                                    <p id="pdf-size" class="text-xs text-gray-500"></p>
                                                </div>
                                                <button type="button" id="remove-pdf" class="text-red-500 hover:text-red-700">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cover Image Upload -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">صورة الغلاف</label>
                                    <div class="relative">
                                        <input type="file" name="cover_image" id="cover-image" accept="image/*" class="hidden">
                                        <label for="cover-image" class="cursor-pointer flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-[#340086] bg-gray-50 rounded-lg transition-all duration-300">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <svg class="w-10 h-10 mb-3 text-[#340086]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">اضغط لاختيار صورة</span></p>
                                                <p class="text-xs text-gray-500">PNG, JPG, GIF (الحد الأقصى: 5 ميجابايت)</p>
                                            </div>
                                        </label>
                                        <div id="image-preview" class="hidden mt-3">
                                            <div class="relative">
                                                <img id="preview-image" src="#" alt="معاينة" class="w-full h-40 object-cover rounded-lg">
                                                <button type="button" id="remove-image" class="absolute top-2 right-2 bg-white rounded-full p-1 shadow-md text-red-500 hover:text-red-700">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Header Image Upload -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">صورة الهيدر</label>
                                <div class="relative">
                                    <input type="file" name="header_image" id="header-image" accept="image/*" class="hidden">
                                    <label for="header-image" class="cursor-pointer flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-[#340086] bg-gray-50 rounded-lg transition-all duration-300">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <svg class="w-10 h-10 mb-3 text-[#340086]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">اضغط لاختيار صورة الهيدر</span></p>
                                            <p class="text-xs text-gray-500">PNG, JPG, GIF (الحد الأقصى: 5 ميجابايت)</p>
                                        </div>
                                    </label>
                                    <div id="header-image-preview" class="hidden mt-3">
                                        <div class="relative">
                                            <img id="preview-header-image" src="#" alt="معاينة" class="w-full h-40 object-cover rounded-lg">
                                            <button type="button" id="remove-header-image" class="absolute top-2 right-2 bg-white rounded-full p-1 shadow-md text-red-500 hover:text-red-700">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" id="submit-button" class="inline-flex items-center px-6 py-3 text-base font-medium rounded-md shadow-sm text-white bg-[#340086] hover:bg-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#340086] transition-all duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    رفع الإصدار
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        <!-- Magazine Issues Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 border border-gray-200 p-5 rounded shadow">
            @foreach($pdfs as $pdf)
                <div class="magazine-card bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl">
                    <div class="relative aspect-[3/4] overflow-hidden group">
                        @if($pdf->cover_image)
                            <img
                                src="{{ asset('storage/' . $pdf->cover_image) }}"
                                alt="{{ $pdf->title }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-purple-100 to-purple-300 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-[#340086]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                            <div class="p-4 w-full">
                                <div class="flex justify-between items-center">
                                    <span class="text-white text-sm">{{ $pdf->created_at->format('Y/m/d') }}</span>
                                    <span class="bg-[#e34c03] text-white text-xs px-2 py-1 rounded-full">الإصدار {{ $loop->iteration }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-2 text-gray-800 line-clamp-1">{{ $pdf->title }}</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $pdf->description }}</p>

                        <div class="flex flex-wrap gap-2">
                            <a
                                href="{{ route('pdfs.show', $pdf->id) }}"
                                target="_blank"
                                class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-[#340086] text-sm font-medium rounded-md text-[#340086] bg-white hover:bg-[#340086] hover:text-white transition-colors duration-300"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>

                            <button
                                type="button"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#340086] transition-colors duration-300 share-button"
                                data-title="{{ $pdf->title }}"
                                data-url="{{ route('pdfs.show', $pdf->id) }}"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                            </button>
                            <a
                                href="{{ route('pdfs.download', $pdf) }}"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#340086] transition-colors duration-300"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </a>

                            @auth
                                @if(auth()->user()->is_admin)
                                    <a
                                        href="{{ route('pdfs.edit', $pdf) }}"
                                        class="inline-flex items-center px-3 py-2 border border-blue-300 text-sm font-medium rounded-md text-blue-700 bg-white hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-300"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <button
                                        type="button"
                                        data-modal-target="delete-modal-{{ $pdf->id }}"
                                        data-modal-toggle="delete-modal-{{ $pdf->id }}"
                                        class="inline-flex items-center px-3 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-300"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Delete Modal -->
                <div id="delete-modal-{{ $pdf->id }}" tabindex="-1" class="fixed inset-0 z-50 hidden overflow-y-auto overflow-x-hidden p-4 flex items-center justify-center">
                    <div class="relative max-w-md w-full">
                        <div class="relative bg-white rounded-lg shadow-xl">
                            <div class="flex justify-between items-center p-4 border-b">
                                <h3 class="text-xl font-semibold text-gray-900">
                                    تأكيد الحذف
                                </h3>
                                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-hide="delete-modal-{{ $pdf->id }}">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="p-6 text-center">
                                <svg class="mx-auto mb-4 text-yellow-400 w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <h3 class="mb-5 text-lg font-normal text-gray-500">
                                    هل أنت متأكد من حذف إصدار "{{ $pdf->title }}"؟
                                </h3>
                                <p class="mb-5 text-sm text-gray-500">
                                    لا يمكن التراجع عن هذا الإجراء. سيتم حذف الإصدار والملفات المرتبطة به نهائيًا.
                                </p>
                                <form id="delete-form-{{ $pdf->id }}" action="{{ route('pdfs.destroy', $pdf) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">
                                        نعم، أريد الحذف
                                    </button>
                                </form>
                                <button data-modal-hide="delete-modal-{{ $pdf->id }}" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                                    إلغاء
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if($pdfs->isEmpty())
            <div class="text-center py-16 bg-gray-50 rounded-xl border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">لا توجد إصدارات متاحة حاليًا</h3>
                <p class="text-gray-500 max-w-md mx-auto">
                    لم يتم إضافة أي إصدارات للمجلة بعد. يرجى التحقق مرة أخرى لاحقًا.
                </p>
                @auth
                    @if(auth()->user()->is_admin)
                        <div class="mt-6">
                            <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-[#340086] hover:bg-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#340086]" onclick="document.getElementById('uploadForm').scrollIntoView({behavior: 'smooth'})">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                إضافة إصدار جديد
                            </button>
                        </div>
                    @endif
                @endauth
            </div>
        @endif

        <!-- Pagination -->
        <div class="mt-10">
            {{ $pdfs->links() }}
        </div>
    </div>

    <!-- Share Modal -->
    <div id="share-modal" class="fixed inset-0 z-50 hidden overflow-y-auto overflow-x-hidden p-4 flex items-center justify-center">
        <div class="relative max-w-md w-full">
            <div class="relative bg-white rounded-lg shadow-xl">
                <div class="flex justify-between items-center p-4 border-b">
                    <h3 class="text-xl font-semibold text-gray-900">
                        مشاركة الإصدار
                    </h3>
                    <button type="button" id="close-share-modal" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
                <div class="p-6">
                    <p class="mb-4 text-gray-500" id="share-title"></p>
                    <div class="mb-4">
                        <label for="share-url" class="block text-sm font-medium text-gray-700 mb-1">رابط المشاركة</label>
                        <div class="mt-1 flex rounded-md shadow-sm">
                            <input type="text" id="share-url" class="focus:ring-[#340086] focus:border-[#340086] flex-1 block w-full rounded-md sm:text-sm border-gray-300 p-2 border" readonly>
                            <button type="button" id="copy-url" class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 bg-gray-50 text-gray-500 rounded-r-md hover:bg-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                        <p id="copy-message" class="mt-1 text-sm text-green-600 hidden">تم نسخ الرابط!</p>
                    </div>
                    <div class="mt-6">
                        <p class="text-sm font-medium text-gray-700 mb-3">مشاركة عبر</p>
                        <div class="flex space-x-4 rtl:space-x-reverse">
                            <a href="#" id="share-whatsapp" class="bg-green-500 text-white p-2 rounded-full hover:bg-green-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                                </svg>
                            </a>
                            <a href="#" id="share-facebook" class="bg-blue-600 text-white p-2 rounded-full hover:bg-blue-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                </svg>
                            </a>
                            <a href="#" id="share-twitter" class="bg-blue-400 text-white p-2 rounded-full hover:bg-blue-500 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"/>
                                </svg>
                            </a>
                            <a href="#" id="share-telegram" class="bg-blue-500 text-white p-2 rounded-full hover:bg-blue-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.287 5.906c-.778.324-2.334.994-4.666 2.01-.378.15-.577.298-.595.442-.03.243.275.339.69.47l.175.055c.408.133.958.288 1.243.294.26.006.549-.1.868-.32 2.179-1.471 3.304-2.214 3.374-2.23.05-.012.12-.026.166.016.047.041.042.12.037.141-.03.129-1.227 1.241-1.846 1.817-.193.18-.33.307-.358.336a8.154 8.154 0 0 1-.188.186c-.38.366-.664.64.015 1.088.327.216.589.393.85.571.284.194.568.387.936.629.093.06.183.125.27.187.331.236.63.448.997.414.214-.02.435-.22.547-.82.265-1.417.786-4.486.906-5.751a1.426 1.426 0 0 0-.013-.315.337.337 0 0 0-.114-.217.526.526 0 0 0-.31-.093c-.3.005-.763.166-2.984 1.09z"/>
                                </svg>
                            </a>
                            <a href="#" id="share-email" class="bg-gray-500 text-white p-2 rounded-full hover:bg-gray-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for file uploads and sharing -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // PDF file upload preview
            const pdfFileInput = document.getElementById('pdf-file');
            const pdfPreview = document.getElementById('pdf-preview');
            const pdfName = document.getElementById('pdf-name');
            const pdfSize = document.getElementById('pdf-size');
            const removePdf = document.getElementById('remove-pdf');

            if (pdfFileInput) {
                pdfFileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        pdfName.textContent = file.name;
                        pdfSize.textContent = formatFileSize(file.size);
                        pdfPreview.classList.remove('hidden');
                    }
                });
            }

            if (removePdf) {
                removePdf.addEventListener('click', function() {
                    pdfFileInput.value = '';
                    pdfPreview.classList.add('hidden');
                });
            }

            // Image upload preview
            const imageInput = document.getElementById('cover-image');
            const imagePreview = document.getElementById('image-preview');
            const previewImage = document.getElementById('preview-image');
            const removeImage = document.getElementById('remove-image');

            if (imageInput) {
                imageInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            previewImage.src = e.target.result;
                            imagePreview.classList.remove('hidden');
                        }

                        reader.readAsDataURL(file);
                    }
                });
            }

            if (removeImage) {
                removeImage.addEventListener('click', function() {
                    imageInput.value = '';
                    imagePreview.classList.add('hidden');
                });
            }

            // Header image upload preview
            const headerImageInput = document.getElementById('header-image');
            const headerImagePreview = document.getElementById('header-image-preview');
            const previewHeaderImage = document.getElementById('preview-header-image');
            const removeHeaderImage = document.getElementById('remove-header-image');

            if (headerImageInput) {
                headerImageInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            previewHeaderImage.src = e.target.result;
                            headerImagePreview.classList.remove('hidden');
                        }

                        reader.readAsDataURL(file);
                    }
                });
            }

            if (removeHeaderImage) {
                removeHeaderImage.addEventListener('click', function() {
                    headerImageInput.value = '';
                    headerImagePreview.classList.add('hidden');
                });
            }

            // Share functionality
            const shareButtons = document.querySelectorAll('.share-button');
            const shareModal = document.getElementById('share-modal');
            const closeShareModal = document.getElementById('close-share-modal');
            const shareTitle = document.getElementById('share-title');
            const shareUrl = document.getElementById('share-url');
            const copyUrl = document.getElementById('copy-url');
            const copyMessage = document.getElementById('copy-message');
            const shareWhatsapp = document.getElementById('share-whatsapp');
            const shareFacebook = document.getElementById('share-facebook');
            const shareTwitter = document.getElementById('share-twitter');
            const shareTelegram = document.getElementById('share-telegram');
            const shareEmail = document.getElementById('share-email');

            if (shareButtons.length > 0) {
                shareButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const title = this.dataset.title;
                        const url = this.dataset.url;

                        shareTitle.textContent = title;
                        shareUrl.value = url;

                        // Set up share links
                        shareWhatsapp.href = `https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`;
                        shareFacebook.href = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
                        shareTwitter.href = `https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}`;
                        shareTelegram.href = `https://t.me/share/url?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`;
                        shareEmail.href = `mailto:?subject=${encodeURIComponent(title)}&body=${encodeURIComponent(url)}`;

                        shareModal.classList.remove('hidden');
                    });
                });
            }

            if (closeShareModal) {
                closeShareModal.addEventListener('click', function() {
                    shareModal.classList.add('hidden');
                });
            }

            if (copyUrl) {
                copyUrl.addEventListener('click', function() {
                    shareUrl.select();
                    document.execCommand('copy');
                    copyMessage.classList.remove('hidden');

                    setTimeout(() => {
                        copyMessage.classList.add('hidden');
                    }, 2000);
                });
            }

            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === shareModal) {
                    shareModal.classList.add('hidden');
                }
            });

            // Helper function to format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';

                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));

                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
        });
    </script>
@endsection

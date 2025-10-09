@extends('layouts.app')

@section('title') تعديل إصدار: {{ $activity->title }} @endsection

@section('content')
    <div style="background: var(--bg-nav);" class="py-12 text-white text-center border-t-2 border-dashed border-orange-700">
        <h2 class="text-3xl font-bold mb-2">تعديل إصدار</h2>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg mb-12 overflow-hidden transition-all duration-300 hover:shadow-xl">
            <div class="bg-gradient-to-r from-[#340086] to-purple-700 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    تعديل إصدار: {{ $activity->title }}
                </h2>
            </div>

            <div class="p-6">
                <form action="{{ route('activities.update', $activity) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">عنوان الإصدار <span class="text-red-500">*</span></label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                placeholder="أدخل عنوان الإصدار"
                                value="{{ old('title', $activity->title) }}"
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
                            >{{ old('description', $activity->description) }}</textarea>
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
                                    value="{{ old('youtube_link', $activity->youtube_link) }}"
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
                                    value="{{ old('instagram_link', $activity->instagram_link) }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#340086] focus:border-transparent transition duration-200 outline-none"
                                >
                                <p class="mt-1 text-xs text-gray-500">مثال: https://www.instagram.com/p/XXXXXXXXXXX/</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Current PDF File -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">ملف المجلة الحالي (PDF)</label>
                            <div class="flex items-center p-2 bg-purple-50 rounded-lg">
                                <svg class="w-8 h-8 text-[#340086] mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                </svg>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ basename($activity->file) }}</p>
                                </div>
                                <a href="{{ asset('storage/' . $activity->file) }}" target="_blank" class="text-[#340086] hover:text-purple-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- PDF Upload -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">تغيير ملف المجلة (PDF)</label>
                            <div class="relative">
                                <input type="file" name="file" id="pdf-file" accept="application/pdf" class="hidden">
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
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Current Cover Image -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">صورة الغلاف الحالية</label>
                            @if($activity->cover_image)
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $activity->cover_image) }}" alt="{{ $activity->title }}" class="w-full h-40 object-cover rounded-lg">
                                </div>
                            @else
                                <div class="w-full h-40 bg-gray-100 flex items-center justify-center rounded-lg">
                                    <p class="text-gray-500">لا توجد صورة غلاف</p>
                                </div>
                            @endif
                        </div>

                        <!-- Cover Image Upload -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">تغيير صورة الغلاف</label>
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

                    <!-- Header Image -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Current Header Image -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">صورة الهيدر الحالية</label>
                            @if($activity->header_image)
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $activity->header_image) }}" alt="{{ $activity->title }}" class="w-full h-40 object-cover rounded-lg">
                                </div>
                            @else
                                <div class="w-full h-40 bg-gray-100 flex items-center justify-center rounded-lg">
                                    <p class="text-gray-500">لا توجد صورة هيدر</p>
                                </div>
                            @endif
                        </div>

                        <!-- Header Image Upload -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">تغيير صورة الهيدر</label>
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
                    </div>

                    <div class="flex justify-end space-x-4 rtl:space-x-reverse">
                        <a href="{{ route('activities.index') }}" class="inline-flex items-center px-6 py-3 text-base font-medium rounded-md text-gray-700 bg-gray-100 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            إلغاء
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-3 text-base font-medium rounded-md shadow-sm text-white bg-[#340086] hover:bg-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#340086] transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            حفظ التغييرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript for file uploads -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // PDF file upload preview
            const pdfFileInput = document.getElementById('pdf-file');
            const pdfPreview = document.getElementById('pdf-preview');
            const pdfName = document.getElementById('pdf-name');
            const activitiesize = document.getElementById('pdf-size');
            const removePdf = document.getElementById('remove-pdf');

            if (pdfFileInput) {
                pdfFileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        pdfName.textContent = file.name;
                        activitiesize.textContent = formatFileSize(file.size);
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

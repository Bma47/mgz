@extends('layouts.app')

@section('title') إدارة @endsection

@section('content')

<div class="p-4 m-4">
    <form method="POST" action="{{route('posts.store')}}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <!-- باقي الحقول -->

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">ارفع المجلة (PDF)</label>
            <input type="file" name="pdf" accept="application/pdf"
                   class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring focus:ring-blue-300 focus:outline-none">
        </div>

        <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300">Submit</button>
    </form>

</div>
    <!-- TinyMCE Script -->


@endsection

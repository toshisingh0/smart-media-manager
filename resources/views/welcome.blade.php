<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Media Manager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <!-- Header -->
    <div class="bg-blue-600 text-white p-4 text-center text-2xl font-bold shadow">
        Smart Media Manager 🚀
    </div>

    <!-- Upload Section -->
    <div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Upload Image</h2>

        <form action="{{ url('/upload-image') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <input type="file" name="image" class="w-full border p-2 rounded">

            <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">
                Upload
            </button>
        </form>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="max-w-xl mx-auto mt-4 bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Image Grid -->
    <div class="max-w-6xl mx-auto mt-10 px-4">
        <h2 class="text-xl font-semibold mb-4">Uploaded Images</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            @foreach($images as $img)
                <div class="relative group">

                    <!-- Image -->
                    <img src="{{ asset('storage/'.$img->thumbnail) }}" 
                         class="rounded shadow w-full">

                    <!-- Hover Actions -->
                    <div class="absolute inset-0 bg-black bg-opacity-50 
                                opacity-0 group-hover:opacity-100 
                                flex items-center justify-center gap-2 transition">

                        <!-- Delete -->
                        <form action="/delete/{{ $img->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded">
                                Delete
                            </button>
                        </form>

                        <!-- Crop -->
                        <form action="{{ url('/crop-image') }}" method="POST">
                            @csrf
                            <input type="hidden" name="path" value="{{ $img->original }}">
                            <button class="bg-green-500 text-white px-3 py-1 rounded">
                                Crop
                            </button>
                        </form>

                    </div>

                </div>
            @endforeach

        </div>
    </div>

</body>
</html>
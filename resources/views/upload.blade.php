@extends('layout.master')

@section("title")

    Welcome page

@endsection

@section("content")

<section class="min-h-screen flex items-center justify-center">

<form
    action="{{ route('imgs.image.upload') }}"
    method="POST"
    enctype="multipart/form-data"
    class="max-w-md mx-auto p-6 bg-white rounded-2xl shadow space-y-4"
>
    @csrf

    <label class="block">
        <span class="text-gray-700 font-medium">Upload Image</span>

        <input
            type="file"
            name="image"
            accept="image/*"
            onchange="previewImage(event)"
            class="mt-2 block w-full text-sm text-gray-500
                   file:mr-4 file:py-2 file:px-4
                   file:rounded-xl file:border-0
                   file:text-sm file:font-semibold
                   file:bg-blue-50 file:text-blue-700
                   hover:file:bg-blue-100"
        >
    </label>

    {{-- Preview --}}
    <img id="preview" class="hidden w-full h-48 object-cover rounded-xl border" />

    @error('image')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror

    <button
        type="submit"
        class="w-full bg-blue-600 text-white py-2 rounded-xl hover:bg-blue-700 transition"
    >
        Upload
    </button>
</form>
</section>

<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.classList.remove('hidden');
}
</script>
@endsection
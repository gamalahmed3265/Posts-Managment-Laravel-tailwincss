@extends('layout.master')

@section('title')
    Images Gallery
@endsection

@section('content')

<section class="min-h-screen py-10 bg-gray-50">

    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse($images as $img)
            <div class="overflow-hidden rounded-xl shadow hover:shadow-lg transition">
                <img src="{{ asset('storage/' . $img->path) }}" alt="Image" class="w-full h-48 object-cover">
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500">No images found.</p>
        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="mt-6 flex justify-center">
        {{ $images->links() }}
    </div>

</section>

@endsection

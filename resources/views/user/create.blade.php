@extends('layout.master')

@section("title")

    Welcome page

@endsection

@section("content")
    <div class="flex items-center min-h-screen text-white justify-center w-full transition-opacity opacity-100 duration-750 lg:gro">
        <main class=" max-w-[335px] w-full ">
            <form class="max-w-lg mx-auto bg-gray-900 p-6 rounded-lg shadow-lg space-y-5" action="{{ route("users.store") }}"                                 method="POST"
>
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-1">
                        Name
                    </label>
                    <input type="text" id="name" value="{{ old("name") }}" name="name" required class="w-full px-4 py-2 bg-gray-800 text-gray-100
                       border border-gray-700 rounded-md
                       placeholder-gray-400
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter user name">
                        @error('name')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">
                        email
                    </label>
                    <input id="email" name="email"  value="{{ old("email") }}" required class="w-full px-4 py-2 bg-gray-800 text-gray-100
                       border border-gray-700 rounded-md
                       placeholder-gray-400
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Write your user..."/>
                        @error('email')
                            <div class="text-red-500">{{ $message }}</div>
@enderror
                </div>
 <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">
                        password
                    </label>
                    <input type="text" id="password" value="{{ old("password") }}" name="password" required class="w-full px-4 py-2 bg-gray-800 text-gray-100
                       border border-gray-700 rounded-md
                       placeholder-gray-400
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter user password">
                        @error('password')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md
                   hover:bg-blue-700 transition duration-200
                   focus:outline-none focus:ring-2 focus:ring-blue-400">
                    Create user
                </button>
            </form>


        </main>
    </div>
@endsection
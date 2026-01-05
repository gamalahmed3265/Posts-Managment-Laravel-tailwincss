@extends('layout.master')

@section("title")

    Welcome page

@endsection

@section("content")
    <div
        class="">
        <main class="max-w-4xl mx-auto p-6">
             <div class="space-x-2">
                            <a href="{{ route("users.create") }}" class="bg-blue-600 text-white py-1 px-3 rounded-md hover:bg-blue-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                                craete
                            </a>
                            <form action="{{ route('users.destroyAll') }}"
                                method="POST"
                                class="inline"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-600 text-white py-1 px-3 rounded-md hover:bg-red-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-red-400">
                                    Delete All
                                </button>
                            </form>
                            </div>
            <ul class="my-10 space-y-6">
                <li class=" grid grid-cols-4 gap-4 items-center justify-evenly uppercase">
                        <span class="block">-</span>
                        <h2 class="text-xl font-bold text-white">Name</h2>
                        <p class="text-gray-300">Email</p>
                        <p class="text-gray-300">actions</p>
                </li>
                @foreach ($users as $index => $user)
                    <li class="border-t border-gray-50 py-4 rounded grid grid-cols-4 gap-4 items-center justify-evenly">
                        <span class="block">{{ ++$index }}</span>
                        <h2 class="text-xl font-bold text-white">{{ $user->name }}</h2>
                        <p class="text-gray-300">{{ $user->email }}</p>
                        <div class="space-x-2">
                            <a href="{{ route('users.edit', $user->id) }}" class="bg-blue-600 text-white py-1 px-3 rounded-md hover:bg-blue-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                                Edit
                            </a>
                            <form action="{{ route('users.destroy', $user->id) }}"
                                method="POST"
                                class="inline"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-600 text-white py-1 px-3 rounded-md hover:bg-red-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-red-400">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </li>
                @endforeach
            </ul>

        </main>
    </div>
@endsection
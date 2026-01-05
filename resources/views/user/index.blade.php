@extends('layout.master')

@section("title")

    Welcome page

@endsection

@section("content")
    <div
        class="">
        <main class="max-w-4xl mx-auto p-6">
            <div class="space-x-2">
    <ul class="my-10 space-y-6">
        @foreach ($users as $index => $user)
            <li class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-md flex flex-col gap-4">
                <!-- user Index -->
                <span class="text-gray-400 font-semibold">#{{ $index + 1 }}</span>

                <!-- user Title -->
                <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>

                <!-- user Body -->
                <p class="text-gray-300">{{ $user->email }}</p>
                {{ $user }}
                <!-- Comments Count -->
                <div class="text-gray-400 font-medium">
                    {{ $user->roles->count() }} Roles
                </div>

                <!-- Comments List -->
                @if($user->roles->count() > 0)
                    <div class="mt-2 space-y-1">
                        @foreach ($user->roles as $role)
                            <p class="text-gray-400 text-sm">- {{ $role->name }}</p>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic text-sm">No roles yet.</p>
                @endif
            </li>
        @endforeach
    </ul>
</div>

                        
        </main>
    </div>
@endsection
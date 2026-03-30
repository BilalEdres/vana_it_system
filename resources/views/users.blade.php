<x-layout>

    <x-slot:heading>
        User
    </x-slot:heading>

<div class="bg-[#7a4f35] rounded-xl shadow-lg overflow-hidden w-full">

    <!-- Table header -->
    <div class="grid grid-cols-5 gap-4 px-6 py-4 text-sm font-semibold text-[#563D2D] bg-[#f5f1eb] border-b border-gray-400">
        <div>User</div>
        <div>Department</div>
        <div>PC</div>
        <div>Status</div>
        <div>Action</div>
    </div>

    <!-- Table rows -->
    @foreach ($employee as $em)
    <a href="/users/{{ $em['id'] }}" class="block">
        <div class="grid grid-cols-5 gap-4 px-6 py-4 items-center hover:bg-[#563D2D] transition cursor-pointer border-b border-gray-600">

            <!-- User -->
            <div class="flex items-center gap-3 overflow-hidden">
                <img class="w-10 h-10 rounded-full flex-shrink-0" src="/images/bilo.jpg" alt="">
                <span class="text-white text-sm font-medium truncate">
                    {{ $em['name'] }}
                </span>
            </div>

            <!-- Department -->
            <div class="text-gray-100 text-sm truncate">
                {{ $em['department'] }}
            </div>

            <!-- PC -->
            <div>
                <span class="bg-[#563D2D] text-white text-xs px-2 py-1 rounded">
                    {{ $em['pc'] }}
                </span>
            </div>

            <!-- Status -->
            <div>
                <span class="text-green-400 text-sm flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                    Active
                </span>
            </div>

            <!-- Action -->
            <div class="text-gray-300 text-center">
                ⋮
            </div>

        </div>
    </a>
    @endforeach

</div>

</x-layout>
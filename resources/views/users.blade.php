<x-layout>

   <x-slot:heading>
      User 
   </x-slot:heading>

   <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6 p-6">

  
      @foreach ($employee as $em)
        <!-- CARD START -->
         <a href="/users/{{ $em['id'] }}">
        <div class="relative bg-white p-5 border border-gray-200 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">

          <!-- Dropdown button -->
          <button class="absolute top-3 right-3 p-1 text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <path stroke="currentColor" stroke-linecap="round" stroke-width="3" d="M6 12h.01m6 0h.01m5.99 0h.01"/>
            </svg>
          </button>

          <!-- Card content -->
          <div class="flex flex-col items-center text-center">
            <img class="w-16 h-16 mb-3 rounded-full ring-2 ring-gray-200" src="/images/bilo.jpg" alt="profile"/>
            <h5 class="text-sm font-semibold text-gray-900">{{$em['name']}}</h5>
            <span class="text-xs text-gray-500">{{$em['department']}}</span>

            <div class="flex mt-3 items-center gap-2 text-gray-700 text-sm">
              <span class="bg-[#563D2D] font-bold text-white text-xs px-2 py-1 rounded">
                {{$em['pc']}}
              </span>
            </div>
          </div>

        </div>
        </a>
        <!-- CARD END -->
      @endforeach

     

   </div>
    
</x-layout>
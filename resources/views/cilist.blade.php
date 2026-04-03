<x-layout>

   <x-slot:heading>
    CI List Page
   </x-slot:heading>

   <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6 p-6">

      @foreach ($employee as $em)

        <!-- CARD START -->
        <a href="/users/{{ $em['id'] }}">

          <div class="relative bg-[#0f172a] p-5 border border-gray-700 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition duration-300">

        

            <!-- Card content -->
            <div class="flex flex-col items-center text-center">

              <!-- Image -->
              <img 
                class="w-16 h-16 mb-3 rounded-full ring-2 ring-[#563D2D] object-cover"
                src="{{ asset('images/' . $em['image']) }}"
               
                alt="profile"
              />

              <!-- Name -->
              <h5 class="text-sm font-semibold text-white">
                {{$em['name']}}
              </h5>

              <!-- Department -->
              <span class="text-xs text-gray-400">
                {{$em['department']}}
              </span>

              <!-- Status -->
              <span class="text-green-400 text-xs flex items-center gap-1 mt-1">
                <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                Active
              </span>

              <!-- PC Badge -->
              <div class="flex mt-3 items-center gap-2">

                <span class="flex items-center gap-2 bg-[#563D2D] font-bold text-white text-xs px-3 py-1 rounded-full">

                  <!-- PC Icon -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 4h18v12H3zM9 20h6M12 16v4" />
                  </svg>

                 PC {{$em['pc']}}

                </span>

              </div>

            </div>

          </div>

        </a>
        <!-- CARD END -->

      @endforeach

   </div>

</x-layout>
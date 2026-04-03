<x-layout>

<x-slot:heading>
    User Page
</x-slot:heading>

<div class="text-white p-6">

<!-- Profile Card -->
<div class="bg-[#0f172a] rounded-2xl shadow-lg p-6 mb-6 relative">

  <!-- Left: User Info -->
  <div class="flex items-center gap-6">
    <!-- User Image -->
    <img 
      class="w-24 h-24 rounded-full ring-4 ring-[#563D2D] object-cover"
      src="{{ asset('images/' . $user['image']) }}"
      alt="profile"
    />

    <!-- Name & PC -->
    <div>
      <h2 class="text-xl font-bold text-white">{{$user['name']}}</h2>
      <p class="text-gray-400">{{$user['department']}}</p>

      <div class="mt-3">
        <span class="bg-[#563D2D] text-white text-xs px-3 py-1 rounded-full">
          PC {{$user['pc']}}
        </span>
      </div>
    </div>
  </div>

  <!-- Bottom-right: Small Action Buttons -->
  <div class="absolute bottom-4 right-4 flex gap-2">
    
   <button class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded-md font-semibold transition">
     PC Info
    </button>
  
  <button class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded-md font-semibold transition">
      Delete
    </button>

   
  </div>

</div>
<div class="bg-[#0f172a] rounded-2xl shadow-lg overflow-hidden">

  <dl class="divide-y divide-gray-700">

    <!-- Name -->
    <div class="px-6 py-4 grid grid-cols-3 items-center">
      <dt class="text-gray-400 text-sm">Full name</dt>
      <dd class="col-span-2 text-sm flex justify-between items-center">
        {{$user['name']}}

        <!-- Edit Icon -->
        <button class="text-gray-400 hover:text-blue-400 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z" />
          </svg>
        </button>
      </dd>
    </div>

    <!-- Department -->
    <div class="px-6 py-4 grid grid-cols-3 items-center">
      <dt class="text-gray-400 text-sm">Department</dt>
      <dd class="col-span-2 text-sm flex justify-between items-center">
        {{$user['department']}}

        <button class="text-gray-400 hover:text-blue-400 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z" />
          </svg>
        </button>
      </dd>
    </div>

    <!-- Email -->
    <div class="px-6 py-4 grid grid-cols-3 items-center">
      <dt class="text-gray-400 text-sm">Email</dt>
      <dd class="col-span-2 text-sm flex justify-between items-center">
        example@company.com

        <button class="text-gray-400 hover:text-blue-400 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z" />
          </svg>
        </button>
      </dd>
    </div>

    <!-- Salary -->
    <div class="px-6 py-4 grid grid-cols-3 items-center">
      <dt class="text-gray-400 text-sm">Salary</dt>
      <dd class="col-span-2 text-sm flex justify-between items-center">
        $120,000

        <button class="text-gray-400 hover:text-blue-400 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z" />
          </svg>
        </button>
      </dd>
    </div>

    <!-- About -->
    <div class="px-6 py-4 grid grid-cols-3 items-center">
      <dt class="text-gray-400 text-sm">About</dt>
      <dd class="col-span-2 text-sm text-gray-300 flex justify-between items-center">
        Professional team member working in {{$user['department']}}.

        <button class="text-gray-400 hover:text-blue-400 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z" />
          </svg>
        </button>
      </dd>
    </div>

  </dl>

</div>

</div>

</x-layout>
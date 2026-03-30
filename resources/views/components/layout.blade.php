<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sidebar Dashboard</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="{{ asset('js/navbar.js') }}"></script>
</head>

<body class="h-full flex bg-[#563D2D]">

  <!-- Sidebar -->
  <aside id="sidebar" class="w-64 bg-white text-[#563D2D] flex flex-col transition-all duration-300">

    <!-- Logo -->
    <div class="h-24 px-4 border-b border-gray-200 flex items-center space-x-3">
      <img src="/images/logo.png" class="h-16 object-contain">
      <span class="text-xl font-bold">IT Department</span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2">
      <a href="/" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->is('/') ? 'bg-[#563D2D] text-white' : 'text-[#563D2D] hover:bg-gray-100' }}">
        Home
      </a>

      <a href="/cilist" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->is('cilist') ? 'bg-[#563D2D] text-white' : 'text-[#563D2D] hover:bg-gray-100' }}">
        CI List
      </a>

      <a href="/email" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->is('email') ? 'bg-[#563D2D] text-white' : 'text-[#563D2D] hover:bg-gray-100' }}">
        Email
      </a>

      <a href="/server" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->is('server') ? 'bg-[#563D2D] text-white' : 'text-[#563D2D] hover:bg-gray-100' }}">
        Server
      </a>

      <a href="/report" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->is('report') ? 'bg-[#563D2D] text-white' : 'text-[#563D2D] hover:bg-gray-100' }}">
        Reports
      </a>

       <a href="/users" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->is('users') ? 'bg-[#563D2D] text-white' : 'text-[#563D2D] hover:bg-gray-100' }}">
        users
      </a>

     
    </nav>

    <!-- Profile -->
    <div class="p-4 border-t border-gray-200">
      <div class="flex items-center space-x-3">
        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100"
          class="h-10 w-10 rounded-full">
        <div>
          <p class="text-sm font-medium">Bilal Edres</p>
          <p class="text-xs text-gray-500">Bilo@example.com</p>
        </div>
      </div>
    </div>

  </aside>

  <!-- Main -->
  <div class="flex-1 flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow px-6 py-4 flex items-center relative">

      <!-- Toggle Button -->
      <button onclick="toggleSidebar()" class="text-[#563D2D] text-2xl font-bold z-10">
        ☰
      </button>

      <!-- Centered Title -->
      <h1 class="absolute left-1/2 transform -translate-x-1/2 text-2xl font-bold text-gray-800">
        {{$heading}}
      </h1>

    </header>
    <!-- Content -->
    <main class="flex-1 p-6">
     
       {{$slot}}
   
    </main>

  </div>

  



</body>

</html>
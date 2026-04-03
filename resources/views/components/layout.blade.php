<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IT Dashboard</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="{{ asset('js/navbar.js') }}"></script>
</head>

<body class="h-full flex bg-[#4b2e1c]">

  <!-- Sidebar -->
  <aside id="sidebar" class="w-64 bg-[#f5f1eb] text-[#563D2D] flex flex-col h-screen transition-all duration-300 shadow-lg">

    <!-- Logo -->
    <div class="h-24 px-4 bg-white border-b border-gray-200 flex items-center space-x-3 rounded-b-xl shadow-sm">
      <img src="/images/logo.png" class="h-14 object-contain">
      <span class="text-lg font-bold">IT Department</span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2 text-sm font-medium">

      <a href="/" class="flex items-center gap-2 rounded-md px-3 py-2 transition
        {{ request()->is('/') ? 'bg-[#563D2D] text-white' : 'hover:bg-[#e0d8d0]' }}">
        🏠 Home
      </a>

      <a href="/cilist" class="flex items-center gap-2 rounded-md px-3 py-2 transition
        {{ request()->is('cilist') ? 'bg-[#563D2D] text-white' : 'hover:bg-[#e0d8d0]' }}">
        📋 CI List
      </a>

      <a href="/email" class="flex items-center gap-2 rounded-md px-3 py-2 transition
        {{ request()->is('email') ? 'bg-[#563D2D] text-white' : 'hover:bg-[#e0d8d0]' }}">
        📧 Email
      </a>

      <a href="/server" class="flex items-center gap-2 rounded-md px-3 py-2 transition
        {{ request()->is('server') ? 'bg-[#563D2D] text-white' : 'hover:bg-[#e0d8d0]' }}">
        🖥️ Server
      </a>

      <a href="/report" class="flex items-center gap-2 rounded-md px-3 py-2 transition
        {{ request()->is('report') ? 'bg-[#563D2D] text-white' : 'hover:bg-[#e0d8d0]' }}">
        📊 Reports
      </a>

      <a href="/users" class="flex items-center gap-2 rounded-md px-3 py-2 transition
        {{ request()->is('users') ? 'bg-[#563D2D] text-white' : 'hover:bg-[#e0d8d0]' }}">
        👥 Users
      </a>

    </nav>

    <!-- Profile -->
    <div class="p-4 border-t border-gray-200">
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/bilo.jpg') }}"
          class="h-10 w-10 rounded-full object-cover ring-2 ring-[#563D2D]">
        <div>
          <p class="text-sm font-semibold">Bilal Edres</p>
          <p class="text-xs text-gray-500">bilo@example.com</p>
        </div>
      </div>
    </div>

  </aside>

  <!-- Main -->
  <div class="flex-1 flex flex-col">

    <!-- Header -->
    <header class="bg-[#f5f1eb] shadow px-6 py-4 flex items-center relative">

      <!-- Toggle -->
      <button onclick="toggleSidebar()" class="text-[#563D2D] text-2xl font-bold">
        ☰
      </button>

      <!-- Title -->
      <h1 class="absolute left-1/2 transform -translate-x-1/2 text-xl font-bold text-[#563D2D]">
        {{$heading}}
      </h1>

      <!-- Right Side (optional future use) -->
      <div class="ml-auto flex items-center gap-3">
        <span class="text-sm text-gray-500 hidden sm:block">Welcome</span>
      </div>

    </header>

    <!-- Content -->
    <main class="flex-1 p-6 overflow-y-auto">

      {{$slot}}

    </main>

  </div>

</body>
</html>
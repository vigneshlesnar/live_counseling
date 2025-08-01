<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
  </style>
</head>
<body class="bg-gray-100 font-sans">

  <div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow p-4">
      <h2 class="text-xl font-bold mb-6">{{ config('app.name', 'Dashboard') }}</h2>
      <nav class="space-y-3 text-gray-700 font-medium">
        <a href="#" class="block hover:text-green-600">Dashboard</a>
        <a href="#" class="block hover:text-green-600">Tasks</a>
        <a href="#" class="block hover:text-green-600">Calendar</a>
        <a href="#" class="block hover:text-green-600">Analytics</a>
        <a href="#" class="block hover:text-green-600">Team</a>
        <hr class="my-4">
        <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="block text-gray-500 hover:text-red-600 text-left w-full">Logout</button>
</form>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-y-auto scrollbar-hide">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <div class="flex items-center space-x-4">
          <input type="text" placeholder="Search task" class="px-3 py-2 border rounded">
          <div class="relative" x-data="{ open: false }">
  <button @click="open = !open" class="focus:outline-none">
    <img src="https://i.pravatar.cc/40" class="rounded-full w-10 h-10" alt="User">
  </button>

  <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-50">
    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profile</a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
    </form>
  </div>
</div>

        </div>
      </div>

      <!-- Stats Cards -->
      <!-- <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-dashboard-card title="Total Projects" value="24" note="Increased from last month" />
        <x-dashboard-card title="Ended Projects" value="10" note="Increased from last month" />
        <x-dashboard-card title="Running Projects" value="12" note="Increased from last month" />
        <x-dashboard-card title="Pending Projects" value="2" note="On Discuss" />
      </div> -->

      <!-- Mid Row -->
      <!-- <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6"> -->
        <!-- Analytics -->
        <!-- <div class="bg-white p-4 rounded shadow col-span-2">
          <h2 class="font-semibold mb-2">Project Analytics</h2>
          <div class="flex space-x-4 items-end h-24">
            @foreach([3,5,4,6,2,3,4] as $bar)
              <div class="w-6 bg-green-500 rounded-t h-{{ $bar * 6 }}"></div>
            @endforeach
          </div>
        </div> -->

        <!-- Meeting -->
        <!-- <div class="bg-white p-4 rounded shadow">
          <h2 class="font-semibold mb-2">Reminders</h2>
          <p class="text-sm text-gray-600">Meeting with Arc Company</p>
          <p class="text-xs text-gray-500 mb-2">12:00pm - 04:00pm</p>
          <button class="bg-green-600 text-white px-4 py-2 rounded">Start Meeting</button>
        </div>
      </div> -->

      <!-- Bottom Row -->
      <!-- <div class="grid grid-cols-1 lg:grid-cols-3 gap-4"> -->
        <!-- Team -->
        <!-- <div class="bg-white p-4 rounded shadow col-span-2">
          <h2 class="font-semibold mb-4">Team Collaboration</h2>
          <ul class="space-y-3 text-sm">
            <li class="flex justify-between"><span>Alexandra Deff</span><span class="text-green-500">Complete</span></li>
            <li class="flex justify-between"><span>Edwin Adesina</span><span class="text-yellow-500">In Progress</span></li>
            <li class="flex justify-between"><span>Isaac Oluwatemiluron</span><span class="text-green-500">Complete</span></li>
            <li class="flex justify-between"><span>David Oshodi</span><span class="text-red-500">Pending</span></li>
          </ul>
        </div> -->

        <!-- Time Tracker -->
        <!-- <div class="bg-white p-4 rounded shadow">
          <h2 class="font-semibold mb-2">Time Tracker</h2>
          <p class="text-2xl font-bold text-green-700">01:24:08</p>
          <button class="bg-red-500 text-white px-4 py-2 rounded mt-4 w-full">Stop</button>
        </div>
      </div> -->
    </main>
  </div>
</body>
</html>

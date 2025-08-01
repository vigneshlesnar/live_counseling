<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Live Counseling</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="container mx-auto p-6">
        <!-- Top Bar -->
        <div class="flex justify-between items-center mb-6">
           <h2>Welcome, {{ auth()->user()->name ?? 'Guest' }}</h2>


            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</button>
            </form>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- User Card -->
            <div class="bg-white rounded-xl shadow p-4 flex items-center space-x-4">
                <img src="https://i.pravatar.cc/100" alt="User" class="w-16 h-16 rounded-full">
                <div>
                    <h2 class="font-semibold">{{ auth()->user()->name }}</h2>
                    <p class="text-sm text-gray-500">UX/UI Designer</p>
                    <div class="mt-2 text-gray-800 font-bold">$1,200</div>
                </div>
            </div>

            <!-- Stats -->
            <div class="bg-white rounded-xl shadow p-4 flex justify-between">
                <div class="text-center">
                    <h3 class="text-2xl font-bold">78</h3>
                    <p class="text-sm text-gray-500">Employees</p>
                </div>
                <div class="text-center">
                    <h3 class="text-2xl font-bold">56</h3>
                    <p class="text-sm text-gray-500">Hirings</p>
                </div>
                <div class="text-center">
                    <h3 class="text-2xl font-bold">203</h3>
                    <p class="text-sm text-gray-500">Projects</p>
                </div>
            </div>

            <!-- Time Tracker -->
            <div class="bg-white rounded-xl shadow p-4">
                <h4 class="font-semibold mb-2">Time Tracker</h4>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-3xl font-bold">02:35</p>
                        <p class="text-sm text-gray-500">Work Time</p>
                    </div>
                    <div class="flex space-x-2">
                        <button class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Pause</button>
                        <button class="bg-gray-300 px-3 py-1 rounded">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Progress -->
            <div class="bg-white rounded-xl shadow p-4">
                <h4 class="font-semibold mb-2">Weekly Progress</h4>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-2xl font-bold">6.1h</p>
                        <p class="text-sm text-gray-500">This Week</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-yellow-500">+5h 25m</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex justify-between text-sm text-gray-400">
                        @foreach(['M','T','W','T','F','S','S'] as $day)
                            <span>{{ $day }}</span>
                        @endforeach
                    </div>
                    <div class="flex justify-between mt-2">
                        @foreach([1, 2, 3, 2, 4, 5, 1] as $bar)
                            <div class="w-6 bg-yellow-400 h-{{ $bar * 4 }}"></div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Onboarding Tasks -->
            <div class="bg-white rounded-xl shadow p-4">
                <h4 class="font-semibold mb-2">Onboarding Tasks</h4>
                <p class="text-sm text-gray-500 mb-2">2/8 Completed</p>
                <ul class="list-disc pl-5 space-y-1 text-sm text-gray-700">
                    <li>Interview</li>
                    <li>Team Meeting</li>
                    <li class="line-through text-gray-400">Project Update</li>
                    <li class="line-through text-gray-400">Set Goals</li>
                    <li>HR Policy Review</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>

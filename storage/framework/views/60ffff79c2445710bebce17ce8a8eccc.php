<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Teacher:Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<!-- Sidebar -->
<div class="flex h-screen">
    <aside class="w-64 bg-white shadow-md">
        <div class="p-6 text-xl font-bold text-blue-600">MyDashboard</div>
        <nav class="mt-6">
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 hover:text-blue-600">🏠 Dashboard</a>
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 hover:text-blue-600">📊 Analytics</a>
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 hover:text-blue-600">⚙️ Settings</a>
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 hover:text-blue-600">📁 Files</a>
            <a href="<?php echo e(route('teacher.logout')); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-100 hover:text-blue-600">🔒 Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Top Navbar -->
        <!-- Inside your top navbar -->
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="text-2xl font-semibold text-gray-700">Teacher Dashboard</h1>

            <!-- Profile Dropdown -->

            <!-- Profile Dropdown -->
            <div x-data="{ open: false }" class="relative flex items-center space-x-3">
                <!-- Username -->
                <span class="text-gray-700 font-medium self-center">Hello, <?php echo e(Auth::guard('teacher')->user()->name); ?> </span>
                <!-- Profile Picture Button -->
                <button @click="open = !open" class="focus:outline-none self-center">
                    <img src="https://i.pravatar.cc/40" alt="User" class="rounded-full w-10 h-10" />
                </button>
                <!-- Dropdown Menu -->
                <div x-show="open" @click.outside="open = false"
                     x-transition
                     class="absolute right-0 mt-12 w-48 bg-white border border-gray-200 rounded shadow-lg z-50">
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">👤 Profile</a>
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">⚙️ Settings</a>
                    <a href="<?php echo e(route('teacher.logout')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">🔒 Logout</a>
                </div>
            </div>
        </header>
        <!-- Content Area -->
        <main class="p-6 overflow-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-4 rounded shadow">📈 Card 1</div>
                <div class="bg-white p-4 rounded shadow">📊 Card 2</div>
                <div class="bg-white p-4 rounded shadow">📁 Card 3</div>
            </div>
        </main>
    </div>
</div>

</body>
<!-- Add Alpine.js in the <head> -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</html>
<?php /**PATH F:\xampp\htdocs\MMP\resources\views/teacher/dashboard.blade.php ENDPATH**/ ?>
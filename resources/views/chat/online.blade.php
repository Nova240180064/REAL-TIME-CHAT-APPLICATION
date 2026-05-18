<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">

<div class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-indigo-700 text-white flex flex-col">
        <div class="p-6 text-2xl font-bold border-b border-indigo-500">Chat App</div>
        <div class="p-4">
            <div class="bg-indigo-500 rounded-lg p-4 mb-4">
                <h2 class="font-bold text-lg">Welcome</h2>
                <p>{{ auth()->user()->name }}</p>
            </div>
            <ul class="space-y-2">
                <li class="hover:bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
                    <a href="/dashboard" class="block">Dashboard</a>
                </li>
                <li class="hover:bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
    <a href="/private-chat" class="block">Private Chat</a>
</li>
                <li class="hover:bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
                    <a href="/group-chat" class="block">Group Chat</a>
                </li>
                <li class="bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
                    <a href="/online-users" class="block">Online Users</a>
                </li>
            </ul>
        </div>
        <div class="mt-auto p-4">
            <form method="POST" action="/logout">
                @csrf
                <button class="w-full bg-red-500 hover:bg-red-600 py-2 rounded-lg">Logout</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <div class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Online Users 🟢</h1>
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                <span>Online</span>
            </div>
        </div>

        <div class="flex-1 p-6">
            <div class="bg-white rounded-xl shadow p-6">

                <div class="flex items-center gap-2 mb-6">
                    <span class="text-gray-500">Total online:</span>
                    <span id="online-count"
                        class="bg-green-500 text-white text-sm font-bold px-3 py-1 rounded-full">
                        0
                    </span>
                </div>

                <div id="user-list" class="space-y-3">
                    <p class="text-gray-400 text-center">Memuat daftar user online...</p>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const myId = {{ auth()->id() }};
    let onlineUsers = {};

    function renderUsers() {
        const list = document.getElementById('user-list');
        const count = Object.keys(onlineUsers).length;

        document.getElementById('online-count').textContent = count;

        if (count === 0) {
            list.innerHTML = '<p class="text-gray-400 text-center">Tidak ada user online</p>';
            return;
        }

        list.innerHTML = Object.values(onlineUsers).map(user => `
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border">
                <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                    ${user.name.charAt(0).toUpperCase()}
                </div>
                <div>
                    <p class="font-semibold">${user.name}</p>
                    <p class="text-xs text-green-500 flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full inline-block"></span>
                        Online
                        ${user.id == myId ? '<span class="text-gray-400">(kamu)</span>' : ''}
                    </p>
                </div>
            </div>
        `).join('');
    }

    window.Echo.join('online-users')
        .here((users) => {
            users.forEach(user => {
                onlineUsers[user.id] = user;
            });
            renderUsers();
        })
        .joining((user) => {
            onlineUsers[user.id] = user;
            renderUsers();
        })
        .leaving((user) => {
            delete onlineUsers[user.id];
            renderUsers();
        })
        .error((error) => {
            console.error('Presence channel error:', error);
        });

});
</script>

</body>
</html>
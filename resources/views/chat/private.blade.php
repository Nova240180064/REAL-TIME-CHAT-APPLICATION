<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Chat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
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
                <li class="bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
                    <a href="/private-chat" class="block">Private Chat</a>
                </li>
                <li class="hover:bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
                    <a href="/group-chat" class="block">Group Chat</a>
                </li>
                <li class="hover:bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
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
            <h1 class="text-2xl font-bold">Private Chat </h1>
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                <span>Online</span>
            </div>
        </div>

        <div class="flex-1 flex overflow-hidden">

            <!-- Daftar User -->
            <div class="w-64 bg-white border-r overflow-y-auto">
                <div class="p-4 border-b">
                    <p class="text-sm text-gray-500 font-semibold">Pilih teman untuk chat</p>
                </div>
                @foreach($users as $user)
<div class="user-item flex items-center gap-3 p-4 hover:bg-indigo-50 cursor-pointer border-b"
    data-id="{{ $user->id }}"
    data-name="{{ $user->name }}">
    <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
    <div>
        <p class="font-semibold">{{ $user->name }}</p>
        <p class="text-xs flex items-center gap-1">
            <span class="status-dot w-2 h-2 rounded-full bg-gray-400 inline-block"></span>
            <span class="status-label text-gray-400">Offline</span>
        </p>
    </div>
</div>
@endforeach
            </div>

            <!-- Area Chat -->
            <div class="flex-1 flex flex-col p-6">
                <div class="bg-white rounded-xl shadow p-6 h-full flex flex-col">

                    <div id="chat-header" class="mb-4 pb-3 border-b text-gray-400 text-sm">
                        Pilih teman di sebelah kiri untuk mulai chat
                    </div>

                    <div id="chat-box" class="flex-1 overflow-y-auto space-y-3 mb-4 p-2">
                    </div>

                    <div class="flex gap-2">
                        <input type="text" id="message" placeholder="Ketik pesan..."
                            class="flex-1 border rounded-lg px-4 py-2 focus:outline-none"
                            disabled>
                        <button id="send-btn"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 rounded-lg disabled:opacity-50"
                            disabled>
                            Send
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const myId = {{ auth()->id() }};
    const myName = "{{ auth()->user()->name }}";
    let selectedReceiverId = null;
    let currentChannel = null;
    let onlineUsers = {};

    axios.defaults.headers.common['X-CSRF-TOKEN'] =
        document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Track siapa yang online via Presence Channel
    window.Echo.join('online-users')
        .here((users) => {
            users.forEach(user => onlineUsers[user.id] = user);
            updateAllStatus();
        })
        .joining((user) => {
            onlineUsers[user.id] = user;
            updateStatus(user.id, true);
        })
        .leaving((user) => {
            delete onlineUsers[user.id];
            updateStatus(user.id, false);
        });

    function updateStatus(userId, isOnline) {
        const item = document.querySelector(`.user-item[data-id="${userId}"]`);
        if (!item) return;
        const dot = item.querySelector('.status-dot');
        const label = item.querySelector('.status-label');
        if (isOnline) {
            dot.classList.remove('bg-gray-400');
            dot.classList.add('bg-green-500');
            label.textContent = 'Online';
            label.classList.remove('text-gray-400');
            label.classList.add('text-green-500');
        } else {
            dot.classList.remove('bg-green-500');
            dot.classList.add('bg-gray-400');
            label.textContent = 'Offline';
            label.classList.remove('text-green-500');
            label.classList.add('text-gray-400');
        }
    }

    function updateAllStatus() {
        document.querySelectorAll('.user-item').forEach(item => {
            const userId = item.dataset.id;
            updateStatus(userId, !!onlineUsers[userId]);
        });
    }

    // Klik user untuk mulai chat
    document.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', function () {
            document.querySelectorAll('.user-item').forEach(i => i.classList.remove('bg-indigo-100'));
            this.classList.add('bg-indigo-100');

            selectedReceiverId = this.dataset.id;
            const receiverName = this.dataset.name;

            document.getElementById('chat-header').innerHTML = `
                <span class="font-semibold text-gray-700 text-base">💬 Chat dengan ${receiverName}</span>
            `;

            document.getElementById('message').disabled = false;
            document.getElementById('send-btn').disabled = false;
            document.getElementById('message').focus();
            document.getElementById('chat-box').innerHTML = '';

            subscribeToChannel(selectedReceiverId);
        });
    });

    function getChannelName(otherId) {
        const ids = [myId, parseInt(otherId)].sort((a, b) => a - b);
        return 'private-chat.' + ids[0] + '.' + ids[1];
    }

    function subscribeToChannel(receiverId) {
        if (currentChannel) window.Echo.leave(currentChannel);
        currentChannel = getChannelName(receiverId);
        window.Echo.private(currentChannel)
        .listen('.message.sent', (e) => {
            if (e.chat.sender_id != myId) {
                addMessage(e.chat.message, 'left', e.chat.sender_name);
            }
        });
    }

    document.getElementById('send-btn').addEventListener('click', function () {
        const message = document.getElementById('message').value;
        if (!message.trim() || !selectedReceiverId) return;

        addMessage(message, 'right', myName);
        document.getElementById('message').value = '';

        axios.post('/send-message', {
            receiver_id: selectedReceiverId,
            message: message
        }).catch(err => console.error('Gagal kirim:', err));
    });

    document.getElementById('message').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') document.getElementById('send-btn').click();
    });

    function addMessage(text, side, name) {
        const box = document.getElementById('chat-box');
        const align = side === 'right' ? 'justify-end' : 'justify-start';
        const bubble = side === 'right' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-800';
        box.innerHTML += `
            <div class="flex ${align} mb-2">
                <div class="${bubble} px-4 py-2 rounded-xl max-w-sm">
                    <p class="text-xs opacity-70 mb-1">${name}</p>
                    ${text}
                </div>
            </div>
        `;
        box.scrollTop = box.scrollHeight;
    }

});
</script>
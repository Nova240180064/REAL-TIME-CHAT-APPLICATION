<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Chat</title>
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
    <li class="bg-indigo-500 rounded-lg px-4 py-3">
        <a href="/dashboard" class="block">Dashboard</a>
    </li>
    <li class="hover:bg-indigo-500 rounded-lg px-4 py-3 cursor-pointer">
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
            <h1 class="text-2xl font-bold">Group Chat 👥</h1>
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                <span>Online</span>
            </div>
        </div>

        <div class="flex-1 p-6 overflow-y-auto">
            <div class="bg-white rounded-xl shadow p-6 h-full flex flex-col">

                <!-- Pesan -->
                <div id="chat-box" class="flex-1 space-y-4 overflow-y-auto border rounded-lg p-4 mb-4 bg-gray-50">
                    @foreach($messages as $msg)
                        @if($msg->user_id === auth()->id())
                            <div class="flex justify-end mb-2">
                                <div class="bg-indigo-600 text-white px-4 py-2 rounded-xl max-w-sm">
                                    <p class="text-xs opacity-70 mb-1">{{ $msg->user->name }}</p>
                                    {{ $msg->message }}
                                </div>
                            </div>
                        @else
                            <div class="flex justify-start mb-2">
                                <div class="bg-gray-200 text-gray-800 px-4 py-2 rounded-xl max-w-sm">
                                    <p class="text-xs opacity-70 mb-1">{{ $msg->user->name }}</p>
                                    {{ $msg->message }}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Input -->
                <div class="flex gap-2">
                    <input type="text" id="message" placeholder="Ketik pesan ke group..."
                        class="flex-1 border rounded-lg px-4 py-2 focus:outline-none">
                    <button id="send-btn"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 rounded-lg">
                        Send
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const myId = {{ auth()->id() }};
    const myName = "{{ auth()->user()->name }}";
    const box = document.getElementById('chat-box');

    box.scrollTop = box.scrollHeight;

    axios.defaults.headers.common['X-CSRF-TOKEN'] =
        document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    document.getElementById('send-btn').addEventListener('click', function () {
        const message = document.getElementById('message').value;
        if (!message.trim()) return;

        addMessage(message, 'right', myName);
        document.getElementById('message').value = '';

        axios.post('/group-chat/send', { message: message })
            .catch(err => console.error('Gagal kirim:', err));
    });

    document.getElementById('message').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') document.getElementById('send-btn').click();
    });

    // Terima pesan real-time
    window.Echo.channel('group-chat')
    .listen('.group.message.sent', (e) => {
        if (e.message.user_id != myId) {
            addMessage(e.message.message, 'left', e.message.user_name);
        }
    });

    function addMessage(text, side, name) {
        const align = side === 'right' ? 'justify-end' : 'justify-start';
        const bubble = side === 'right'
            ? 'bg-indigo-600 text-white'
            : 'bg-gray-200 text-gray-800';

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

</body>
</html>
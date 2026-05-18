<!DOCTYPE html>
<html>
<head>
    <title>Realtime Chat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-5">

    <div class="bg-white p-5 rounded shadow">

        <h1 class="text-2xl font-bold mb-5">
            Realtime Chat Application
        </h1>

        <div id="chat-box" class="border h-96 overflow-y-scroll p-3 mb-3 bg-gray-50">
        </div>

        <form id="chat-form">

            <select id="receiver_id" class="border p-2 w-full mb-3">

                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->name }}
                    </option>
                @endforeach

            </select>

            <input
                type="text"
                id="message"
                class="border p-2 w-full mb-3"
                placeholder="Ketik pesan..."
            >

            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Kirim
            </button>

        </form>

    </div>

</div>

<script>

document.getElementById('chat-form')
.addEventListener('submit', function(e){

    e.preventDefault();

    axios.post('/send-message', {

        receiver_id: document.getElementById('receiver_id').value,
        message: document.getElementById('message').value

    })

    .then(response => {

        document.getElementById('message').value = '';

    });

});

window.Echo.channel('chat')
.listen('.message.sent', (e) => {

    let box = document.getElementById('chat-box');

    box.innerHTML += `
        <div class="mb-2">
            <b>User ${e.chat.sender_id}</b>:
            ${e.chat.message}
        </div>
    `;

});

</script>

</body>
</html>
Real-Time Chat Application
Aplikasi chat real-time berbasis web yang dibangun menggunakan Laravel 12 dan Laravel Reverb (WebSocket). Mendukung private chat, group chat, dan tracking status online pengguna secara real-time.

Aplikasi ini Mendukung Fitur :
- Autentikasi — Register & Login menggunakan Laravel Breeze
- Private Chat — Kirim pesan langsung ke satu pengguna tertentu secara real-time
- Group Chat — Ruang obrolan bersama untuk semua pengguna yang login
- Online Users — Menampilkan daftar pengguna yang sedang aktif secara real-time
- Real-Time — Menggunakan Laravel Reverb (WebSocket) & Laravel Echo
- Private Channel — Pesan private hanya diterima oleh pengirim dan penerima yang dituju

Teknologi yang Digunakan :
- PHP 8.2+
- Laravel 12
- Laravel Reverb
- Laravel Echo
- MySQL
- Tailwind CSS
- Alpine.js
- Axios

Persyaratan Sistem :
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL
- Port 9090 tersedia untuk Reverb WebSocket

Cara Instalasi
1. Clone Repository
bashgit clone https://github.com/username/real_time_chat_application.git
cd real_time_chat_application

2. Install Dependencies
bashcomposer install
npm install

3. Konfigurasi Environment
bashcp .env.example .env
php artisan key:generate
Edit file .env dan sesuaikan konfigurasi berikut:
envAPP_NAME=Laravel
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=realtime_chat
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_CONNECTION=reverb
QUEUE_CONNECTION=database
SESSION_DRIVER=database

REVERB_APP_ID=304737
REVERB_APP_KEY=j7hxt6excltbuw5usu42
REVERB_APP_SECRET=8osrnwzeynk20u8ktrmg
REVERB_HOST="localhost"
REVERB_PORT=9090
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"

4. Buat Database
Buat database MySQL dengan nama realtime_chat, lalu jalankan migration:
bashphp artisan migrate

5. Build Assets
bashnpm run build

Menjalankan Aplikasi
Aplikasi membutuhkan 3 terminal yang berjalan secara bersamaan :
Terminal 1 — Web Server:
bashphp artisan serve
Terminal 2 — WebSocket Server (Reverb):
bashphp artisan reverb:start --port=9090
Terminal 3 — Queue Worker:
bashphp artisan queue:work
Buka browser dan akses: http://127.0.0.1:8000

NAMA : NOVA KHAIRINA
NIM  : 240180064
<script src="https://cdn.tailwindcss.com"></script>
<body class="bg-slate-900 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-96">
        <h2 class="text-3xl font-extrabold mb-2 text-center text-slate-800">Sistem Pengaduan</h2>
        <p class="text-center text-slate-500 mb-8 text-sm">Silakan pilih akses masuk</p>

        <form action="/login-proses" method="POST">
            @csrf
            <div class="flex gap-4 mb-6">
                <label class="flex-1 text-center border p-2 rounded-xl cursor-pointer hover:bg-slate-50 transition">
                    <input type="radio" name="role" value="siswa" checked class="hidden peer">
                    <span class="peer-checked:text-blue-600 peer-checked:font-bold">Siswa</span>
                </label>
                <label class="flex-1 text-center border p-2 rounded-xl cursor-pointer hover:bg-slate-50 transition">
                    <input type="radio" name="role" value="petugas" class="hidden peer">
                    <span class="peer-checked:text-blue-600 peer-checked:font-bold">Petugas</span>
                </label>
            </div>

            <input type="text" name="username" placeholder="NIS / Username" class="w-full border p-3 rounded-xl mb-4 focus:ring-2 focus:ring-blue-500 outline-none" required>
            <input type="password" name="password" placeholder="Password" class="w-full border p-3 rounded-xl mb-6 focus:ring-2 focus:ring-blue-500 outline-none" required>
            
            <button class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition">MASUK</button>
        </form>
    </div>
</body>
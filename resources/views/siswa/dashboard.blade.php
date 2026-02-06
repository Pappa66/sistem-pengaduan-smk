<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Aspirasi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 p-2 rounded-lg text-white">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-slate-800">Sistem<span class="text-blue-600">Aspirasi</span></span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-semibold text-slate-700">{{ session('siswa')->nama }}</p>
                        <p class="text-xs text-slate-500">Siswa • {{ session('siswa')->kelas }}</p>
                    </div>
                    <a href="/logout" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-sm font-bold hover:bg-red-100 transition duration-200">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-slate-800">Halo, {{ explode(' ', session('siswa')->nama)[0] }}! 👋</h2>
            <p class="text-slate-500 mt-1">Ada keluhan atau saran untuk sarana sekolah kita hari ini?</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-4">
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 p-6 border border-slate-100 sticky top-24">
                    <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-edit text-blue-600"></i> Buat Laporan Baru
                    </h3>
                    
                    <form action="/kirim-pengaduan" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Kategori</label>
                            <select name="id_kategori" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3 focus:ring-2 focus:ring-blue-500 transition outline-none">
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Lokasi Kejadian</label>
                            <input type="text" name="lokasi" placeholder="Misal: Kantin, Lab RPL 2" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3 focus:ring-2 focus:ring-blue-500 transition outline-none" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Detail Kerusakan</label>
                            <textarea name="isi_laporan" rows="4" placeholder="Jelaskan secara detail..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3 focus:ring-2 focus:ring-blue-500 transition outline-none" required></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Foto Bukti (Evidence)</label>
                            <input type="file" name="foto" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer">
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transform hover:-translate-y-1 transition duration-200">
                            Kirim Aspirasi <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-6">
                <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-history text-blue-600"></i> Histori Laporan Anda
                </h3>

                @if($pengaduans->isEmpty())
                    <div class="bg-white rounded-3xl p-12 text-center border-2 border-dashed border-slate-200">
                        <img src="https://illustrations.popsy.co/slate/shaking-hands.svg" class="w-48 mx-auto mb-4" alt="Empty">
                        <p class="text-slate-500 font-medium">Belum ada laporan yang dikirim.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($pengaduans as $p)
                        <div class="bg-white rounded-3xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition duration-200">
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase
                                    {{ $p->status == '0' ? 'bg-red-50 text-red-600' : ($p->status == 'proses' ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600') }}">
                                    {{ $p->status == '0' ? 'Menunggu' : $p->status }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium tracking-tight italic">{{ $p->tgl_pengaduan }}</span>
                            </div>
                            
                            <h4 class="font-bold text-slate-800 mb-1">{{ $p->lokasi }}</h4>
                            <p class="text-sm text-slate-500 line-clamp-2 mb-4">{{ $p->isi_laporan }}</p>

                            @if($p->tanggapan)
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Tanggapan Petugas:</p>
                                <p class="text-xs text-slate-600 italic">"{{ $p->tanggapan->tanggapan }}"</p>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </main>

</body>
</html>
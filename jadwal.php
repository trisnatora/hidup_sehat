<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hidup Sehat - Jadwal Rutinitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="text-xl font-bold text-emerald-600 flex items-center gap-2">
                <i class="fas fa-heartbeat"></i> HidupSehat
            </a>
            <div class="flex gap-4 text-sm font-bold">
                <a href="index.php" class="text-slate-400 hover:text-slate-600">Kalkulator</a>
                <a href="jadwal.php" class="text-emerald-600 border-b-2 border-emerald-600 pb-1">Jadwal</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-10 max-w-2xl">
        <div class="bg-emerald-600 rounded-3xl p-8 text-white mb-8 shadow-xl shadow-emerald-100">
            <h2 class="text-2xl font-bold mb-2">Panduan Jadwal Harian</h2>
            <p class="opacity-80 text-sm">Ikuti jadwal ini untuk mendukung kesehatan fisik dan mental yang lebih baik.</p>
        </div>

        <div class="space-y-4">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-6">
                <div class="text-3xl text-indigo-500 w-12 text-center"><i class="fas fa-bed"></i></div>
                <div>
                    <h4 class="font-bold text-slate-800">Istirahat (22:00 - 05:00)</h4>
                    <p class="text-sm text-slate-500">Waktu tidur 7-8 jam sangat krusial untuk regenerasi sel tubuh.</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-6">
                <div class="text-3xl text-orange-500 w-12 text-center"><i class="fas fa-utensils"></i></div>
                <div>
                    <h4 class="font-bold text-slate-800">Makan Bergizi</h4>
                    <p class="text-sm text-slate-500">Sarapan (07:00), Makan Siang (12:30), Makan Malam Ringan (19:00).</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-6">
                <div class="text-3xl text-emerald-500 w-12 text-center"><i class="fas fa-running"></i></div>
                <div>
                    <h4 class="font-bold text-slate-800">Olahraga Ringan</h4>
                    <p class="text-sm text-slate-500">Lakukan minimal 15-30 menit jalan cepat atau peregangan setiap pagi.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-10 text-center text-slate-400 text-xs">
        <p>&copy; 2024 HidupSehat Tracker. PHP & MySQL Integrated.</p>
    </footer>

</body>
</html>
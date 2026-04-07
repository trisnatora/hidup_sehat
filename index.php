<?php
require_once 'config.php';

$result = null;

// 1. Logika Perhitungan & Simpan ke Database
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $weight   = (float)$_POST['weight'];
    $height   = (float)$_POST['height'];
    $age      = (int)$_POST['age'];
    $gender   = $_POST['gender'];
    $activity = (float)$_POST['activity'];

    if ($weight > 0 && $height > 0 && $age > 0) {
        // Hitung BMI
        $bmi = $weight / (($height / 100) ** 2);
        
        // Tentukan Status BMI
        if ($bmi < 18.5) $status = "Kekurangan Berat";
        elseif ($bmi < 25) $status = "Ideal";
        elseif ($bmi < 30) $status = "Kelebihan Berat";
        else $status = "Obesitas";

        // Hitung BMR (Mifflin-St Jeor)
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age);
        $bmr = ($gender === 'male') ? $bmr + 5 : $bmr - 161;
        $tdee = $bmr * $activity;

        $result = [
            'bmi' => number_format($bmi, 1),
            'status' => $status,
            'maintenance' => round($tdee)
        ];

        // Query INSERT ke Database
        $stmt = $conn->prepare("INSERT INTO histori_kesehatan (gender, berat, tinggi, usia, bmi, status_bmi, kalori_maintenance) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sddidss", $gender, $weight, $height, $age, $result['bmi'], $status, $result['maintenance']);
        $stmt->execute();
        $stmt->close();
    }
}

// 2. Ambil Riwayat dari Database
$query_history = mysqli_query($conn, "SELECT * FROM histori_kesehatan ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hidup Sehat - Kalkulator</title>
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
                <a href="index.php" class="text-emerald-600 border-b-2 border-emerald-600 pb-1">Kalkulator</a>
                <a href="jadwal.php" class="text-slate-400 hover:text-slate-600">Jadwal</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-10 max-w-2xl space-y-10">
        
        <!-- Form Kalkulator -->
        <section class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
            <h2 class="text-xl font-bold text-slate-800 mb-6">Hitung Kalori Harian</h2>
            <form method="POST" action="index.php" class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-400 mb-2">Jenis Kelamin</label>
                        <select name="gender" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-emerald-500">
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase">Berat (kg)</label>
                        <input type="number" name="weight" step="0.1" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase">Tinggi (cm)</label>
                        <input type="number" name="height" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase">Usia</label>
                        <input type="number" name="age" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase">Aktivitas</label>
                        <select name="activity" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                            <option value="1.2">Jarang Olahraga</option>
                            <option value="1.55">Aktif (3-5 hari/minggu)</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="calculate" class="w-full bg-emerald-600 text-white font-bold py-4 rounded-2xl hover:bg-emerald-700 transition">
                    Hitung & Simpan Data
                </button>
            </form>
        </section>

        <!-- Riwayat dari Database -->
        <section>
            <h3 class="text-lg font-bold text-slate-800 mb-4">Riwayat Terakhir (Database)</h3>
            <div class="space-y-3">
                <?php while($row = mysqli_fetch_assoc($query_history)): ?>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 flex justify-between items-center shadow-sm">
                        <div>
                            <p class="font-bold text-slate-700"><?php echo $row['berat']; ?> kg | BMI: <?php echo $row['bmi']; ?></p>
                            <p class="text-[10px] text-slate-400 uppercase font-bold"><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] px-3 py-1 rounded-full font-bold bg-emerald-100 text-emerald-700 uppercase">
                                <?php echo $row['status_bmi']; ?>
                            </span>
                            <p class="text-xs font-bold mt-1 text-slate-500"><?php echo $row['kalori_maintenance']; ?> kkal/hari</p>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($query_history) == 0): ?>
                    <p class="text-center text-slate-400 text-sm py-10 italic">Belum ada data di database.</p>
                <?php endif; ?>
            </div>
        </section>

    </main>
</body>
</html>
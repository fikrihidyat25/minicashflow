<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniCashFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-100 text-zinc-900 antialiased font-sans p-6">
    <div class="max-w-7xl mx-auto space-y-6">

        <header class="border-b border-zinc-300 pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-zinc-900 uppercase">Buku Kas Keuangan</h1>
                <p class="text-xs text-zinc-500">Pencatatan dan mutasi arus kas satu tabel.</p>
            </div>
            <div class="text-xs text-zinc-600 bg-white border border-zinc-300 px-3 py-1.5 rounded self-start sm:self-auto">
                Periode: 
                <span class="font-semibold text-zinc-800">
                    <?= $bulan ? $daftarNamaBulan[$bulan] : 'Semua Bulan' ?> <?= $tahun ?: 'Semua Tahun' ?>
                </span>
            </div>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border border-zinc-300 p-4">
                <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider block">Total Penerimaan (Masuk)</span>
                <p class="text-xl font-bold text-emerald-700 mt-1 tabular-nums">
                    Rp <?= number_format($totalMasuk, 0, ',', '.') ?>
                </p>
            </div>
            <div class="bg-white border border-zinc-300 p-4">
                <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider block">Total Pengeluaran (Keluar)</span>
                <p class="text-xl font-bold text-rose-700 mt-1 tabular-nums">
                    Rp <?= number_format($totalKeluar, 0, ',', '.') ?>
                </p>
            </div>
            <div class="bg-white border border-zinc-300 p-4">
                <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider block">Saldo Akhir</span>
                <p class="text-xl font-bold <?= $saldoBersih >= 0 ? 'text-zinc-900' : 'text-rose-700' ?> mt-1 tabular-nums">
                    Rp <?= number_format($saldoBersih, 0, ',', '.') ?>
                </p>
            </div>
        </section>

        <div class="bg-white border border-zinc-300 p-3 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <select name="bulan" class="px-2.5 py-1.5 text-xs border border-zinc-300 rounded bg-white focus:outline-none">
                    <option value="">Semua Bulan</option>
                    <?php foreach ($daftarNamaBulan as $idx => $namaBln): ?>
                        <option value="<?= $idx ?>" <?= ($bulan === $idx) ? 'selected' : '' ?>>
                            <?= $namaBln ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="number" name="tahun" placeholder="Tahun (YYYY)" value="<?= htmlspecialchars((string)($tahun ?? '')) ?>"
                    class="w-28 px-2.5 py-1.5 text-xs border border-zinc-300 rounded bg-white focus:outline-none">

                <button type="submit" class="bg-zinc-800 hover:bg-zinc-700 text-white text-xs px-3.5 py-1.5 rounded transition">
                    Terapkan
                </button>
                
                <?php if ($bulan !== null || $tahun !== null): ?>
                    <a href="index.php" class="text-xs text-zinc-500 hover:text-zinc-900 underline px-1">Reset</a>
                <?php endif; ?>
            </form>

            <span class="text-xs text-zinc-500">
                Total Transaksi: <strong class="text-zinc-800"><?= mysqli_num_rows($daftarTransaksi) ?></strong>
            </span>
        </div>

        <div class="bg-white border border-zinc-300 overflow-x-auto shadow-sm">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-zinc-100 border-b border-zinc-300 text-zinc-700 uppercase tracking-wider font-semibold">
                        <th class="py-3 px-3 border-r border-zinc-200 w-12 text-center">No</th>
                        <th class="py-3 px-3 border-r border-zinc-200 w-36">Tanggal</th>
                        <th class="py-3 px-3 border-r border-zinc-200">Nama Transaksi</th>
                        <th class="py-3 px-3 border-r border-zinc-200 w-36">Jenis Arus Kas</th>
                        <th class="py-3 px-3 border-r border-zinc-200 w-44 text-right">Nominal (Rp)</th>
                        <th class="py-3 px-3 w-28 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                    <tr class="bg-zinc-50/80 border-b-2 border-zinc-300">
                        <form action="tambah.php" method="POST">
                            <td class="py-2.5 px-3 border-r border-zinc-200 text-center font-bold text-zinc-400">
                                +
                            </td>
                            <td class="py-2.5 px-3 border-r border-zinc-200">
                                <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>"
                                    class="w-full px-2 py-1.5 text-xs bg-white border border-zinc-300 rounded focus:border-zinc-500 focus:outline-none">
                            </td>
                            <td class="py-2.5 px-3 border-r border-zinc-200">
                                <input type="text" name="nama_transaksi" placeholder="Masukkan nama transaksi..." required
                                    class="w-full px-2.5 py-1.5 text-xs bg-white border border-zinc-300 rounded focus:border-zinc-500 focus:outline-none">
                            </td>
                            <td class="py-2.5 px-3 border-r border-zinc-200">
                                <select name="jenis" required
                                    class="w-full px-2 py-1.5 text-xs bg-white border border-zinc-300 rounded focus:border-zinc-500 focus:outline-none font-medium">
                                    <option value="masuk">Masuk (Kredit)</option>
                                    <option value="keluar">Keluar (Debit)</option>
                                </select>
                            </td>
                            <td class="py-2.5 px-3 border-r border-zinc-200">
                                <input type="number" name="nominal" min="1" step="any" placeholder="0" required
                                    class="w-full px-2.5 py-1.5 text-xs text-right bg-white border border-zinc-300 rounded focus:border-zinc-500 focus:outline-none font-mono tabular-nums">
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <button type="submit" 
                                    class="w-full bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-semibold py-1.5 px-2 rounded transition">
                                    Simpan
                                </button>
                            </td>
                        </form>
                    </tr>

                    <?php if (mysqli_num_rows($daftarTransaksi) === 0): ?>
                        <tr>
                            <td colspan="6" class="py-10 text-center text-zinc-400">
                                Belum ada data transaksi untuk periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($daftarTransaksi)): 
                        ?>
                            <tr class="<?= $row['jenis'] === 'masuk' ? 'bg-emerald-50/40' : 'bg-rose-50/40' ?> hover:bg-zinc-100 transition-colors">
                                <td class="py-2.5 px-3 border-r border-zinc-200 text-center font-mono text-zinc-500">
                                    <?= $no++ ?>
                                </td>
                                <td class="py-2.5 px-3 border-r border-zinc-200 font-mono text-zinc-700 whitespace-nowrap">
                                    <?= date('d/m/Y', strtotime($row['tanggal'])) ?>
                                </td>
                                <td class="py-2.5 px-3 border-r border-zinc-200 text-zinc-900 font-medium">
                                    <?= htmlspecialchars($row['nama_transaksi']) ?>
                                </td>
                                <td class="py-2.5 px-3 border-r border-zinc-200 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider <?= $row['jenis'] === 'masuk' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-rose-100 text-rose-800 border border-rose-300' ?>">
                                        <?= $row['jenis'] ?>
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 border-r border-zinc-200 text-right font-mono tabular-nums font-semibold <?= $row['jenis'] === 'masuk' ? 'text-emerald-700' : 'text-rose-700' ?>">
                                    <?= $row['jenis'] === 'masuk' ? '+' : '-' ?> Rp <?= number_format((float)$row['nominal'], 0, ',', '.') ?>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <button type="button"
                                        onclick="konfirmasiHapus(<?= (int)$row['id'] ?>)" 
                                        class="text-rose-700 hover:text-rose-900 hover:underline text-[11px] font-semibold">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function konfirmasiHapus(id) {
            if (confirm('Konfirmasi: Hapus data transaksi ini secara permanen?')) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }
    </script>
</body>
</html>
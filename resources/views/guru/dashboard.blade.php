<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Guru - TBSM Electrical Trainer</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="min-h-dvh bg-slate-50 text-slate-900 p-6">
  <div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold">Portal Guru Produktif TBSM</h1>
        <p class="text-sm text-slate-600">Bank {{ $scenarios->count() }} Skenario (Perakitan &amp; Troubleshooting) dan Rekap Nilai Siswa</p>
      </div>
      <div class="flex gap-2">
        <a href="{{ route('simulator.index') }}" class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold">Buka Simulator 3D</a>
        <a href="{{ route('guru.reports.export') }}" class="px-3.5 py-2 rounded-lg bg-white border border-slate-300 text-xs font-semibold">Ekspor CSV</a>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
      <table class="w-full text-left text-xs">
        <thead class="bg-slate-100 border-b">
          <tr><th class="p-3">Kode</th><th class="p-3">Judul</th><th class="p-3">Subsistem</th><th class="p-3">Mode</th><th class="p-3">Rerata Skor</th></tr>
        </thead>
        <tbody class="divide-y">
          @foreach($scenarios as $sc)
          <tr>
            <td class="p-3 font-mono font-bold">{{ $sc->code }}</td>
            <td class="p-3">{{ $sc->title }}</td>
            <td class="p-3">{{ $sc->subsystem->name }}</td>
            <td class="p-3 uppercase">{{ $sc->mode }}</td>
            <td class="p-3 font-mono">{{ number_format($sc->attempts_avg_score ?? 0, 1) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Admin - TBSM Electrical Trainer</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="min-h-dvh bg-slate-50 text-slate-900 p-6">
  <div class="max-w-6xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold">Portal Admin SMK Semesta</h1>
    <div class="grid md:grid-cols-2 gap-6">
      <div class="bg-white rounded-xl border p-4">
        <h2 class="font-bold mb-3">Pengguna Terdaftar ({{ $users->count() }})</h2>
        <ul class="divide-y text-xs">
          @foreach($users as $u)
          <li class="py-2 flex justify-between"><span><strong>{{ $u->nis_nip }}</strong> - {{ $u->name }}</span><span class="uppercase font-mono">{{ $u->role }}</span></li>
          @endforeach
        </ul>
      </div>
      <div class="bg-white rounded-xl border p-4">
        <h2 class="font-bold mb-3">Aturan Hazard Engine (L1-L5)</h2>
        <ul class="space-y-2 text-xs">
          @foreach($hazards as $h)
          <li class="p-2 rounded bg-slate-50 border"><strong>{{ $h->severity }}</strong>: {{ $h->warning_message }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</body>
</html>

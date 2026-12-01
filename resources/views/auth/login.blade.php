<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - TBSM Electrical Trainer 3D SMK Semesta</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="min-h-dvh bg-slate-950 flex items-center justify-center p-4 text-slate-100">
  <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-7 shadow-2xl">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 rounded-xl bg-[#c8102e] flex items-center justify-center font-bold">3D</div>
      <div>
        <h1 class="font-bold text-lg">TBSM Electrical Lab 3D</h1>
        <p class="text-xs text-slate-400">SMK Semesta Cisauk Tangerang</p>
      </div>
    </div>
    @if($errors->any())
      <div class="mb-4 p-3 rounded-lg bg-red-950 border border-red-700 text-xs text-red-200">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ url('/login') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">NIS / NIP</label>
        <input name="nis_nip" value="{{ old('nis_nip') }}" required class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">Kata Sandi</label>
        <input name="password" type="password" required class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm">
      </div>
      <button type="submit" class="w-full py-2.5 rounded-lg bg-[#c8102e] hover:bg-[#a60d25] font-semibold text-sm">Masuk</button>
    </form>
  </div>
</body>
</html>

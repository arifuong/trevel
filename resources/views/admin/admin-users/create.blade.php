<x-layouts.admin title="Buat Akun Baru">
    <div class="max-w-xl mx-auto space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.admin-users.index') }}" class="p-2 border border-[#E0E7DC] rounded-xl text-[#1B3B2B] bg-white">&larr;</a>
            <h1 class="text-2xl font-bold text-[#12271E]">Buat Akun Baru</h1>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 text-red-800">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.admin-users.store') }}" method="POST" class="bg-white rounded-2xl border border-[#E0E7DC] p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Email *</label>
                <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">No. Telepon / WhatsApp *</label>
                <input type="text" name="phone" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Role Akses *</label>
                <select name="role" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
                    <option value="agen">Agen (Hanya Mendaftarkan Jamaah)</option>
                    <option value="admin">Admin (Akses Penuh)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Password *</label>
                <input type="password" name="password" required minlength="8" class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full px-6 py-3 bg-[#1B3B2B] text-white font-bold rounded-xl">Buat Akun</button>
            </div>
        </form>
    </div>
</x-layouts.admin>

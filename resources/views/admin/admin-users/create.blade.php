<x-layouts.admin title="Buat Akun Baru">
    <div class="max-w-xl mx-auto space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.admin-users.index') }}" class="p-2 border border-border rounded-xl text-primary bg-white">&larr;</a>
            <h1 class="text-2xl font-bold text-ink">Buat Akun Baru</h1>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-status-danger-bg text-status-danger">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.admin-users.store') }}" method="POST" class="bg-white rounded-2xl border border-border p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-text-body uppercase mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-text-body uppercase mb-1">Email *</label>
                <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-text-body uppercase mb-1">No. Telepon / WhatsApp *</label>
                <input type="text" name="phone" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-text-body uppercase mb-1">Role Akses *</label>
                <select name="role" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                    @foreach($availableRoles as $availableRole)
                        <option value="{{ $availableRole }}">{{ $availableRole === 'agen' ? 'Agen (Mendaftarkan Jamaah)' : 'Admin Operasional' }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-text-body uppercase mb-1">Password *</label>
                <input type="password" name="password" required minlength="8" class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-text-body uppercase mb-1">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full px-6 py-3 bg-primary text-white font-bold rounded-xl">Buat Akun</button>
            </div>
        </form>
    </div>
</x-layouts.admin>

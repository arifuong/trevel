<x-layouts.admin title="Kelola Akun Admin & Agen">
    <div class="space-y-6" x-data="{
        showToggleModal: false,
        showDeleteModal: false,
        targetUser: null,
        targetAction: '',

        openToggle(userId, userName, isActive) {
            this.targetUser = { id: userId, name: userName, isActive: isActive };
            this.targetAction = isActive ? 'nonaktifkan' : 'aktifkan';
            this.showToggleModal = true;
        },
        openDelete(userId, userName) {
            this.targetUser = { id: userId, name: userName };
            this.showDeleteModal = true;
        },
        closeModals() {
            this.showToggleModal = false;
            this.showDeleteModal = false;
            this.targetUser = null;
        }
    }">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[#12271E]">Kelola Akun Admin & Agen</h1>
                <p class="text-sm text-[#526057]">Manajemen akses untuk staf internal dan agen partner.</p>
            </div>
            <a href="{{ route('admin.admin-users.create') }}" class="px-4 py-2 bg-[#1B3B2B] text-white font-bold rounded-xl text-sm">+ Tambah Akun Baru</a>
        </div>

        <div class="bg-white rounded-2xl border border-[#E0E7DC] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E0E7DC] flex flex-col md:flex-row gap-4 items-center">
                <form method="GET" action="{{ route('admin.admin-users.index') }}" class="w-full flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="w-full md:w-1/3 px-4 py-2 border border-[#E0E7DC] rounded-xl text-sm focus:border-[#1B3B2B]">
                    <select name="role" onchange="this.form.submit()" class="px-4 py-2 border border-[#E0E7DC] rounded-xl text-sm focus:border-[#1B3B2B]">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="agen" {{ request('role') == 'agen' ? 'selected' : '' }}>Agen</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-[#1B3B2B] text-white rounded-xl text-sm font-bold">Cari</button>
                </form>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#F8FAF7] text-[#12271E]">
                        <tr>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Telepon</th>
                            <th class="p-4">Role</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Booking</th>
                            <th class="p-4">Dibuat Pada</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E0E7DC]">
                        @forelse($adminUsers ?? [] as $u)
                            <tr class="hover:bg-[#F9FBF8] {{ !$u->is_active ? 'opacity-60' : '' }}">
                                <td class="p-4 font-bold text-[#12271E]">
                                    {{ $u->name }}
                                    @if(!$u->is_active)
                                        <span class="block text-[10px] font-normal text-red-500 mt-0.5">Akun Nonaktif</span>
                                    @endif
                                </td>
                                <td class="p-4">{{ $u->email }}</td>
                                <td class="p-4">{{ $u->phone }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-1 text-xs font-bold rounded-lg {{ $u->role === 'admin' ? 'bg-[#1B3B2B] text-white' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($u->role) }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    @if($u->is_active)
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-600 border border-red-200">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-[#EFF3EB] text-[#1B3B2B] border border-[#D5DFD1]">
                                        {{ $u->bookings_count ?? 0 }}
                                    </span>
                                </td>
                                <td class="p-4 text-[#526057]">{{ $u->created_at->format('d M Y') }}</td>
                                <td class="p-4 text-center">
                                    @if($u->id !== auth()->id())
                                        <div class="flex items-center justify-center gap-1.5">
                                            {{-- Tombol Toggle Aktif/Nonaktif --}}
                                            <button type="button"
                                                    @click="openToggle({{ $u->id }}, '{{ addslashes($u->name) }}', {{ $u->is_active ? 'true' : 'false' }})"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer {{ $u->is_active ? 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' }}"
                                                    title="{{ $u->is_active ? 'Nonaktifkan akun' : 'Aktifkan kembali' }}">
                                                @if($u->is_active)
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                    </svg>
                                                    Nonaktifkan
                                                @else
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                    </svg>
                                                    Aktifkan
                                                @endif
                                            </button>

                                            {{-- Tombol Hapus Permanen (hanya muncul jika belum punya booking) --}}
                                            @if(($u->bookings_count ?? 0) === 0)
                                                <button type="button"
                                                        @click="openDelete({{ $u->id }}, '{{ addslashes($u->name) }}')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition-all cursor-pointer"
                                                        title="Hapus akun permanen">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-[11px] text-[#526057] italic">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="p-8 text-center text-[#526057]">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(isset($adminUsers) && $adminUsers->hasPages())
                <div class="p-4 border-t border-[#E0E7DC] bg-[#F8FAF7]">
                    {{ $adminUsers->links() }}
                </div>
            @endif
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             MODAL: Konfirmasi Nonaktifkan / Aktifkan Akun
             ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="showToggleModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[9998] flex items-center justify-center p-4"
             style="display: none;"
             @keydown.escape.window="closeModals()">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="closeModals()"></div>

            {{-- Modal Content --}}
            <div class="relative bg-white rounded-2xl shadow-2xl border border-[#E0E7DC] max-w-md w-full p-6 z-10"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 @click.stop>
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0"
                         :class="targetAction === 'nonaktifkan' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'">
                        <template x-if="targetAction === 'nonaktifkan'">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                        </template>
                        <template x-if="targetAction === 'aktifkan'">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </template>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-[#12271E] capitalize" x-text="targetAction + ' Akun'"></h3>
                        <p class="text-sm text-[#526057] mt-1.5 leading-relaxed">
                            Apakah Anda yakin ingin <span class="font-bold" x-text="targetAction"></span> akun
                            <span class="font-bold text-[#12271E]" x-text="targetUser?.name"></span>?
                        </p>
                        <template x-if="targetAction === 'nonaktifkan'">
                            <p class="text-xs text-amber-700 mt-2 bg-amber-50 px-3 py-2 rounded-lg border border-amber-200">
                                Akun yang dinonaktifkan tidak akan bisa login ke sistem, namun seluruh riwayat booking yang pernah dibuat tetap tersimpan.
                            </p>
                        </template>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" @click="closeModals()"
                            class="px-4 py-2.5 rounded-xl text-sm font-bold text-[#526057] bg-white border border-[#E0E7DC] hover:bg-[#F8FAF7] transition-all cursor-pointer">
                        Batal
                    </button>
                    <form :action="'/admin/admin-users/' + targetUser?.id + '/toggle-active'" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl text-sm font-bold text-white transition-all cursor-pointer"
                                :class="targetAction === 'nonaktifkan' ? 'bg-amber-600 hover:bg-amber-700' : 'bg-emerald-600 hover:bg-emerald-700'">
                            <span x-text="targetAction === 'nonaktifkan' ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan Kembali'"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             MODAL: Konfirmasi Hapus Permanen Akun
             ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[9998] flex items-center justify-center p-4"
             style="display: none;"
             @keydown.escape.window="closeModals()">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="closeModals()"></div>

            {{-- Modal Content --}}
            <div class="relative bg-white rounded-2xl shadow-2xl border border-[#E0E7DC] max-w-md w-full p-6 z-10"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 @click.stop>
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-[#12271E]">Hapus Akun Permanen</h3>
                        <p class="text-sm text-[#526057] mt-1.5 leading-relaxed">
                            Apakah Anda yakin ingin <span class="font-bold text-red-600">menghapus permanen</span> akun
                            <span class="font-bold text-[#12271E]" x-text="targetUser?.name"></span>?
                        </p>
                        <p class="text-xs text-red-700 mt-2 bg-red-50 px-3 py-2 rounded-lg border border-red-200">
                            <strong>Peringatan:</strong> Aksi ini tidak dapat dibatalkan. Akun akan dihapus secara permanen dari sistem.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" @click="closeModals()"
                            class="px-4 py-2.5 rounded-xl text-sm font-bold text-[#526057] bg-white border border-[#E0E7DC] hover:bg-[#F8FAF7] transition-all cursor-pointer">
                        Batal
                    </button>
                    <form :action="'/admin/admin-users/' + targetUser?.id" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-red-600 hover:bg-red-700 transition-all cursor-pointer">
                            Ya, Hapus Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>

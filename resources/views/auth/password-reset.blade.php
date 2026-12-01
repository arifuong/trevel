<x-layouts.main :title="'Buat Password Baru — PT. Zein Internasional'">
    <section class="section bg-canvas">
        <div class="container-page">
            <div class="mx-auto w-full max-w-[26rem]">
                <p class="eyebrow">Keamanan Akun</p>
                <h1 class="display-3 mt-3">Buat password baru</h1>
                <p class="mt-3 text-sm leading-relaxed text-text-body">
                    Gunakan minimal 8 karakter dan jangan pakai ulang password dari layanan lain.
                </p>

                @if($errors->any())
                    <p class="mt-5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs font-medium text-status-danger">{{ $errors->first() }}</p>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-5">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="field">
                        <label for="email" class="field-label">Email akun</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email"
                               class="w-full px-3.5 py-2.5 text-sm">
                    </div>

                    <div class="field">
                        <label for="password" class="field-label">Password baru</label>
                        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                               class="w-full px-3.5 py-2.5 text-sm" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="field">
                        <label for="password_confirmation" class="field-label">Ulangi password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                               class="w-full px-3.5 py-2.5 text-sm">
                    </div>

                    <button class="btn btn-primary btn-lg w-full">Simpan password</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.main>

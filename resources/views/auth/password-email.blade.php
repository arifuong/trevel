<x-layouts.main :title="'Atur Ulang Password — PT. Zein Internasional'">
    <section class="section bg-canvas">
        <div class="container-page">
            <div class="mx-auto w-full max-w-[26rem]">
                <p class="eyebrow">Akun Jamaah</p>
                <h1 class="display-3 mt-3">Lupa password?</h1>
                <p class="mt-3 text-sm leading-relaxed text-text-body">
                    Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.
                </p>

                @if(session('status'))
                    <p class="mt-5 rounded-lg border border-status-success-border bg-status-success-bg px-3.5 py-3 text-xs font-medium text-status-success">{{ session('status') }}</p>
                @endif
                @if(session('error'))
                    <p class="mt-5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs font-medium text-status-danger">{{ session('error') }}</p>
                @endif
                @if($errors->any())
                    <p class="mt-5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs font-medium text-status-danger">{{ $errors->first() }}</p>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
                    @csrf
                    <div class="field">
                        <label for="email" class="field-label">Email akun</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               class="w-full px-3.5 py-2.5 text-sm" placeholder="nama@email.com">
                    </div>
                    <button class="btn btn-primary btn-lg w-full">Kirim tautan reset</button>
                </form>

                <div class="mt-7 flex items-center justify-between border-t border-border pt-5 text-xs">
                    <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Login jamaah</a>
                    <a href="{{ route('login') }}" class="font-medium text-text-muted hover:text-primary">Kembali ke portal login</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.main>

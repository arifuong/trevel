<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Umrah - {{ $member->name }} - PT. Zein Internasional</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page {
            size: 210mm 330mm;
            margin: 0;
        }
        .form-preview-frame {
            width: 100%;
            height: calc(100vh - 150px);
            min-height: 720px;
            border: 0;
            background: #ffffff;
        }
    </style>
</head>
<body class="bg-sage text-text-main py-4 sm:py-8 antialiased">

    {{-- Top Action Bar --}}
    <div class="no-print max-w-5xl mx-auto px-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ url()->previous() ?: route('admin.registrations.show', $registration) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-text-body bg-white hover:bg-paper border border-border-strong shadow-xs transition-all">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            <span>Kembali</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ $downloadUrl }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover shadow-xs transition-all">
                <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                <span>Unduh PDF</span>
            </a>
        </div>
    </div>

    {{-- Preview Canvas --}}
    <div class="max-w-5xl mx-auto px-4">
        <div class="bg-white border border-border shadow-xl rounded-2xl overflow-hidden">
            <iframe src="{{ $streamUrl }}#view=FitH"
                    class="form-preview-frame"
                    title="Preview Formulir Pendaftaran Umrah - {{ $member->name }}">
                <p class="p-6 text-sm text-text-body">
                    Browser Anda tidak mendukung tampilan PDF.
                    <a href="{{ $downloadUrl }}" class="text-primary font-bold underline">Unduh PDF Formulir</a>.
                </p>
            </iframe>
        </div>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Halaman Tidak Ditemukan') — PT. Zein Internasional</title>
    <link rel="icon" href="{{ asset('images/logo-zein.png') }}" type="image/png">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; min-height: 100%; }
        body {
            min-height: 100vh;
            background: #ffffff;
            color: #0b1f17;
            font-family: 'Plus Jakarta Sans', 'Instrument Sans', 'Segoe UI', Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .err-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            min-height: 100vh;
        }
        .err-art {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            background: #bfe8f5;
            min-height: 100vh;
        }
        .err-logo {
            position: absolute;
            top: 28px;
            left: 32px;
            z-index: 3;
            display: inline-flex;
            text-decoration: none;
        }
        .err-logo img {
            height: 46px;
            width: auto;
            object-fit: contain;
        }
        .err-illustration {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 100vh;
            max-height: 100vh;
        }
        .err-main {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding: 28px clamp(24px, 5vw, 72px) 48px;
        }
        .err-nav {
            display: flex;
            justify-content: center;
            gap: clamp(24px, 4vw, 56px);
            font-size: 14px;
            font-weight: 600;
        }
        .err-nav a {
            color: #16241d;
            text-decoration: none;
            transition: color .2s ease;
        }
        .err-nav a:hover { color: #14523c; }
        .err-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 32px 0;
        }
        .err-code {
            font-size: clamp(84px, 13vw, 168px);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -.04em;
            color: #0b1f17;
        }
        .err-oops {
            margin-top: 14px;
            font-size: clamp(17px, 2vw, 22px);
            font-weight: 700;
            color: #0b1f17;
        }
        .err-message {
            max-width: 420px;
            margin: 12px 0 0;
            color: #4c5b53;
            font-size: 14px;
            line-height: 1.65;
        }
        .err-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 30px;
            min-height: 48px;
            padding: 0 28px;
            border: 0;
            border-radius: 4px;
            background: #0b1f17;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(8, 36, 26, .16);
            transition: background .2s ease, transform .2s ease;
        }
        .err-btn:hover { background: #14523c; transform: translateY(-1px); }
        .err-btn svg { width: 16px; height: 16px; }
        .err-share {
            position: absolute;
            left: clamp(24px, 5vw, 72px);
            bottom: 28px;
            color: #16241d;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            opacity: .75;
            transition: opacity .2s ease;
        }
        .err-share:hover { opacity: 1; }
        @media (max-width: 860px) {
            .err-shell { grid-template-columns: 1fr; }
            .err-art { min-height: 300px; max-height: 42vh; align-items: flex-end; }
            .err-illustration { min-height: 300px; max-height: 42vh; }
            .err-logo { top: 18px; left: 20px; }
            .err-logo img { height: 34px; }
            .err-main { min-height: 0; padding: 24px 20px 40px; }
            .err-nav { gap: 22px; font-size: 13px; }
            .err-code { font-size: clamp(80px, 24vw, 120px); }
            .err-share { display: none; }
        }
    </style>
</head>
<body>
    <div class="err-shell">
        <aside class="err-art" aria-hidden="true">
            <a href="{{ url('/') }}" class="err-logo" aria-label="PT. Zein Internasional">
                <img src="{{ asset('images/logo-zein.png') }}" alt="Zein Tour">
            </a>
            <svg class="err-illustration" viewBox="0 0 600 760" preserveAspectRatio="xMidYMax slice" role="img" aria-label="Ilustrasi halaman error">
                <rect width="600" height="760" fill="#bfe8f5"/>
                <!-- abstract pastel blobs -->
                <circle cx="70" cy="60" r="120" fill="#f45b8a" stroke="#111" stroke-width="4"/>
                <circle cx="270" cy="30" r="110" fill="#f6c667" stroke="#111" stroke-width="4"/>
                <circle cx="470" cy="70" r="105" fill="#ff7d6e" stroke="#111" stroke-width="4"/>
                <circle cx="370" cy="210" r="95" fill="#ff7d6e" stroke="#111" stroke-width="4"/>
                <circle cx="150" cy="210" r="55" fill="#22d3c5" stroke="#111" stroke-width="4"/>
                <circle cx="510" cy="280" r="50" fill="#22d3c5" stroke="#111" stroke-width="4"/>
                <circle cx="230" cy="285" r="72" fill="#f6c667" stroke="#111" stroke-width="4"/>
                <path d="M0 210c60-28 110-12 140 26 26 34 76 42 108 10 34-34 22-86-20-92-42-6-58 26-38 52 22 28 74 34 116 4 34-24 50-66 34-102-14-32-52-44-86-28-42 20-44 70-10 98 42 34 104 26 138-18 26-34 16-82-16-104" fill="none" stroke="#111" stroke-width="4"/>
                <path d="M0 320c50 10 92-4 126-32 26-22 62-20 82 6 18 24 6 58-22 62-26 4-42-16-30-34 14-22 52-24 82 0 26 20 32 54 16 80" fill="none" stroke="#111" stroke-width="4"/>
                <!-- character body/shirt -->
                <path d="M170 760c8-96 40-144 130-144s122 48 130 144H170Z" fill="#f45b8a" stroke="#111" stroke-width="4"/>
                <path d="M268 640c8 26 24 38 32 38s24-12 32-38" fill="#f4b79f" stroke="#111" stroke-width="4"/>
                <!-- hair back -->
                <path d="M138 470c-22-96 28-188 128-202 84-12 166 26 190 112 10 38 8 74-4 100-16-24-42-40-68-44 6-44-22-86-70-98-52-12-108 6-136 54-14 24-16 52-12 78-10 2-20 2-28 0Z" fill="#8d5a48" stroke="#111" stroke-width="4"/>
                <!-- face -->
                <ellipse cx="300" cy="478" rx="138" ry="156" fill="#f7c5ae" stroke="#111" stroke-width="4"/>
                <!-- hair top -->
                <path d="M178 392c26-72 92-108 166-96 52 8 92 42 106 92-38-16-74-16-104-2-38-42-104-46-168 6Z" fill="#8d5a48" stroke="#111" stroke-width="4"/>
                <!-- ears -->
                <ellipse cx="162" cy="492" rx="22" ry="34" fill="#f7c5ae" stroke="#111" stroke-width="4"/>
                <ellipse cx="438" cy="492" rx="22" ry="34" fill="#f7c5ae" stroke="#111" stroke-width="4"/>
                <!-- eyebrows -->
                <path d="M214 418c22-10 44-10 62-2" fill="none" stroke="#111" stroke-width="5" stroke-linecap="round"/>
                <path d="M324 416c18-8 40-8 62 2" fill="none" stroke="#111" stroke-width="5" stroke-linecap="round"/>
                <!-- x eyes -->
                <path d="M226 440l42 42M268 440l-42 42" fill="none" stroke="#111" stroke-width="9" stroke-linecap="round"/>
                <path d="M332 440l42 42M374 440l-42 42" fill="none" stroke="#111" stroke-width="9" stroke-linecap="round"/>
                <!-- nose -->
                <path d="M300 470c-6 20-8 34-2 44 5 8 14 8 20 2" fill="none" stroke="#f45b8a" stroke-width="6" stroke-linecap="round"/>
                <!-- mouth -->
                <ellipse cx="300" cy="570" rx="26" ry="18" fill="#111"/>
                <path d="M278 566c14-8 30-8 44 0" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
                <!-- cheeks -->
                <path d="M196 520c10-4 20-4 28 0" fill="none" stroke="#f45b8a" stroke-width="5" stroke-linecap="round"/>
                <path d="M376 520c8-4 18-4 28 0" fill="none" stroke="#f45b8a" stroke-width="5" stroke-linecap="round"/>
            </svg>
        </aside>
        <main class="err-main">
            <nav class="err-nav" aria-label="Navigasi utama">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/profil') }}">About Us</a>
                <a href="{{ url('/#kontak') }}">Contact</a>
            </nav>
            <div class="err-content">
                <div class="err-code">@yield('code', '404').</div>
                <div class="err-oops">@yield('oops', 'Ooooops!')</div>
                <p class="err-message">@yield('message', 'Halaman yang Anda cari tidak ditemukan atau sudah dipindahkan.')</p>
                <a href="{{ url('/') }}" class="err-btn">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
            <a class="err-share" href="https://wa.me/?text={{ urlencode(url()->current()) }}" target="_blank" rel="noopener">Share</a>
        </main>
    </div>
</body>
</html>

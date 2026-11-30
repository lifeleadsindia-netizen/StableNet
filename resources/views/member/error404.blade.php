<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>404 — Page Not Found | KnoxBit</title>

    <!-- Favicon Icons -->
    <link rel="icon" type="image/png" href="{{ asset('logo/favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('logo/favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('logo/favicon/site.webmanifest') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #04091c;
            --bg-2: #071233;
            --panel: rgba(10, 23, 64, 0.72);
            --panel-border: rgba(102, 140, 220, 0.24);
            --blue: #1e5fe6;
            --blue-br: #4f9bff;
            --gold: #f5b301;
            --gold-lt: #ffd24a;
            --gold-deep: #d98f00;
            --fg: #eaf1ff;
            --muted: #9ab0dc;
            --disp: 'Montserrat', system-ui, sans-serif;
            --body: 'Inter', system-ui, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
        }

        body {
            background: var(--bg);
            color: var(--fg);
            font-family: var(--body);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px 16px;
            position: relative;
        }

        /* Ambient KnoxBit background glows & subtle grid */
        .bg-effects {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
            background:
                radial-gradient(60% 55% at 85% 10%, rgba(30, 95, 230, 0.22), transparent 60%),
                radial-gradient(50% 50% at 10% 90%, rgba(245, 179, 1, 0.14), transparent 60%),
                linear-gradient(180deg, var(--bg) 0%, var(--bg-2) 100%);
        }

        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(102, 140, 220, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(102, 140, 220, 0.06) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, #000 40%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, #000 40%, transparent 100%);
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.45;
            animation: floatOrb 9s ease-in-out infinite alternate;
        }

        .orb-blue {
            width: 340px;
            height: 340px;
            background: var(--blue);
            top: -90px;
            right: -80px;
        }

        .orb-gold {
            width: 280px;
            height: 280px;
            background: var(--gold);
            bottom: -90px;
            left: -70px;
            animation-delay: -4s;
        }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(20px, -24px) scale(1.08); }
        }

        .error-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 600px;
        }

        .error-card {
            background: var(--panel);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 48px 36px;
            text-align: center;
            box-shadow:
                0 24px 60px rgba(2, 6, 20, 0.7),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            position: relative;
            overflow: hidden;
        }

        .error-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 15%;
            right: 15%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--blue-br), transparent);
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .brand-logo img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(245, 179, 1, 0.12);
            border: 1px solid rgba(245, 179, 1, 0.35);
            color: var(--gold-lt);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 10px var(--gold);
        }

        .code-404 {
            font-family: var(--disp);
            font-size: clamp(84px, 18vw, 136px);
            font-weight: 900;
            line-height: 0.95;
            letter-spacing: -0.04em;
            margin-bottom: 14px;
            background: linear-gradient(135deg, #ffffff 10%, var(--gold-lt) 50%, var(--gold) 85%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            filter: drop-shadow(0 10px 28px rgba(245, 179, 1, 0.22));
            user-select: none;
        }

        .error-title {
            font-family: var(--disp);
            font-size: clamp(22px, 4vw, 28px);
            font-weight: 800;
            color: var(--fg);
            margin-bottom: 12px;
        }

        .error-desc {
            color: var(--muted);
            font-size: 15px;
            max-width: 440px;
            margin: 0 auto 32px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 26px;
            border-radius: 12px;
            font-family: var(--body);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
            border: 1px solid transparent;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold-lt), var(--gold) 60%, var(--gold-deep));
            color: #091024;
            box-shadow: 0 10px 25px rgba(245, 179, 1, 0.28);
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(245, 179, 1, 0.42);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.04);
            color: var(--fg);
            border-color: var(--panel-border);
        }

        .btn-outline:hover {
            background: rgba(79, 155, 255, 0.12);
            border-color: rgba(79, 155, 255, 0.5);
            transform: translateY(-2px);
        }

        .btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        @media (max-width: 480px) {
            .error-card {
                padding: 36px 22px;
                border-radius: 18px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="bg-effects" aria-hidden="true">
        <div class="bg-grid"></div>
        <div class="orb orb-blue"></div>
        <div class="orb orb-gold"></div>
    </div>

    <main class="error-wrapper">
        <div class="error-card">
            <a href="{{ url('/') }}" class="brand-logo" aria-label="KnoxBit Home">
                <img src="{{ asset('logo/logo.png') }}" alt="KnoxBit">
            </a>

            <div>
                <span class="status-pill">
                    <span class="status-dot"></span>
                    Error 404
                </span>
            </div>

            <div class="code-404">404</div>

            <h1 class="error-title">Page Not Found</h1>
            <p class="error-desc">
                The page you are looking for doesn't exist, may have been moved, or the link was mistyped.
            </p>

            <div class="actions">
                <a href="{{ url('/') }}" class="btn btn-gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1V9.5z" />
                    </svg>
                    Back to Homepage
                </a>

                <button type="button" onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}'" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5" />
                        <path d="M12 19l-7-7 7-7" />
                    </svg>
                    Go Back
                </button>
            </div>
        </div>
    </main>
</body>

</html>

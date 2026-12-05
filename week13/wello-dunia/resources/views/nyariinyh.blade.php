<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            color: #f8fafc;
            background: linear-gradient(135deg, #0f172a, #312e81, #0f172a);
            background-size: 200% 200%;
            animation: geser 10s ease infinite;
        }

        .kartu {
            max-width: 520px;
            width: 100%;
            padding: 48px 32px;
            text-align: center;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(12px);
            animation: muncul 0.8s ease both;
        }

        h1 {
            font-size: clamp(2.5rem, 9vw, 4rem);
            line-height: 1.1;
            background: linear-gradient(90deg, #38bdf8, #a78bfa, #f472b6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        p {
            margin-top: 16px;
            font-size: 1.1rem;
            line-height: 1.6;
            color: #cbd5e1;
        }

        @keyframes geser {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes muncul {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            body, .kartu { animation: none; }
        }
    </style>
</head>
<body>
    <main class="kartu">
        <h1>Hello World</h1>
        <p>Hallo bro, {{ $namamu ?? 'kawan' }}. Lagi belajar Laravel ya? Ga rumit kok.</p>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Report</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --card: #ffffff;
            --fg: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --accent: #164790;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #1b2232;
                --card: #232a3b;
                --fg: #f6f7f8;
                --muted: #a0aec0;
                --border: #3b4560;
                --accent: #7aa7f0;
            }
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: var(--bg);
            color: var(--fg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .card {
            max-width: 460px;
            width: 100%;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px 24px;
            text-align: center;
        }

        .card h1 { font-size: 18px; margin: 0 0 8px; }
        .card p { margin: 0 0 20px; color: var(--muted); line-height: 1.5; }

        .card a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 20px;
            border-radius: 8px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        @media (prefers-color-scheme: dark) {
            .card a { color: #0f172a; }
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Salary Report</h1>
        <p>{{ $message }}</p>
        <a href="{{ $backUrl }}">Back to Salary Reports</a>
    </div>
</body>

</html>

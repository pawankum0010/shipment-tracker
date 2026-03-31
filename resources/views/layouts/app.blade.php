<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shipment Tracker</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f4f0;
            --panel: #ffffff;
            --ink: #1f2933;
            --muted: #5f6c72;
            --accent: #d97706;
            --accent-dark: #b45309;
            --border: #e5e2dc;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Source Serif Pro", "Times New Roman", serif;
            background: radial-gradient(circle at top, #fff 0%, var(--bg) 50%, #efe8df 100%);
            color: var(--ink);
        }
        header {
            padding: 32px 24px 12px;
            text-align: center;
        }
        header h1 {
            margin: 0;
            letter-spacing: 1px;
            font-size: clamp(26px, 4vw, 38px);
        }
        header p {
            margin: 8px 0 0;
            color: var(--muted);
        }
        main {
            max-width: 1100px;
            margin: 0 auto 48px;
            padding: 0 24px;
        }
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(31, 41, 51, 0.08);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            text-align: left;
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }
        th {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }
        a {
            color: var(--accent-dark);
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #fef3c7;
            color: #92400e;
        }
        .page-actions {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 12px;
        }
        .page-actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #fffaf2;
            color: var(--accent-dark);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .page-actions a:hover {
            background: #fef3c7;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
        }
        .search {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        input[type="search"] {
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            min-width: 220px;
            font-size: 14px;
        }
        button {
            border: none;
            background: var(--accent);
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: var(--accent-dark); }
        .meta {
            color: var(--muted);
            font-size: 13px;
        }
        .timeline {
            margin-top: 16px;
            display: grid;
            gap: 12px;
        }
        .timeline-item {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #fffaf2;
        }
        .pagination {
            margin-top: 16px;
        }
        .pager {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 12px;
        }
        .pager-slot {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .pager-prev {
            justify-content: flex-start;
        }
        .pager-next {
            justify-content: flex-start;
        }
        .pager-pages {
            justify-content: center;
            flex-wrap: wrap;
        }
        .pager-btn,
        .pager-page {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #fffaf2;
            color: var(--accent-dark);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .pager-page.is-current {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }
        .pager-ellipsis {
            padding: 0 6px;
            color: var(--muted);
            font-size: 13px;
        }
        .pager-btn:hover,
        .pager-page:hover {
            background: #fef3c7;
        }
        .pager-btn.is-disabled {
            opacity: 0.5;
            cursor: default;
        }
        @media (max-width: 720px) {
            .pager {
                grid-template-columns: 1fr;
            }
            .pager-prev,
            .pager-next {
                justify-content: center;
            }
        }
        @media (max-width: 720px) {
            th, td { font-size: 13px; }
            header { padding: 24px 16px 8px; }
            main { padding: 0 16px; }
        }
    </style>
</head>
<body>
    <header>
        <h1>Shipment Tracker</h1>
        <p>Monitor every delivery from origin to destination.</p>
    </header>
    <main>
        <div class="card">
            @yield('content')
        </div>
    </main>
</body>
</html>

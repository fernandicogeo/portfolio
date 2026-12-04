<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV Preview — {{ $profile['name'] }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #070b14;
            color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.9rem 1.25rem;
            background: #0d1424;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
        }
        .title {
            font-size: 0.94rem;
            font-weight: 700;
            color: #e2e8f0;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 0.95rem;
            border-radius: 9px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: #0f172a;
            color: #f1f5f9;
        }
        .btn-primary {
            background: #14b8a6;
            border-color: #14b8a6;
            color: #042f2e;
        }
        .viewer-wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 1rem;
        }
        .pdf-frame {
            width: min(100%, 960px);
            flex: 1;
            min-height: calc(100vh - 96px);
            margin-inline: auto;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 12px;
            background: #ffffff;
        }
    </style>
</head>
<body>
    <header class="toolbar">
        <a href="{{ route('portfolio.index') }}" class="btn">&larr; Back to Portfolio</a>
        <span class="title">{{ $profile['cv_filename'] }}</span>
        <div class="actions">
            <a href="{{ route('portfolio.cv.file', ['v' => $cvVersion]) }}" target="_blank" rel="noopener noreferrer" class="btn">Open PDF Tab</a>
            <a href="{{ route('portfolio.cv.download', ['v' => $cvVersion]) }}" class="btn btn-primary">Download PDF</a>
        </div>
    </header>

    <main class="viewer-wrap">
        <iframe
            src="{{ route('portfolio.cv.file', ['v' => $cvVersion]) }}"
            title="{{ $profile['cv_filename'] }}"
            class="pdf-frame"
        ></iframe>
    </main>
</body>
</html>

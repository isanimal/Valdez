<?php

declare(strict_types=1);

$storage = realpath(__DIR__.'/../storage/uploads') ?: __DIR__.'/../storage/uploads';
if (! is_dir($storage)) {
    mkdir($storage, 0755, true);
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$message = null;
$error = null;

function render(string $storage, ?string $message, ?string $error): void
{
    $files = array_values(array_filter(scandir($storage) ?: [], fn ($file) => ! in_array($file, ['.', '..'], true)));
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Seller Asset Manager</title>
        <style>
            :root { --ink:#101010; --muted:#686868; --line:#dedede; --soft:#f6f6f4; }
            * { box-sizing: border-box; }
            body { margin: 0; background: #e9e9e7; color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
            main { width: min(980px, calc(100% - 32px)); margin: 32px auto; background: #fff; border: 1px solid var(--line); }
            header, section { padding: 28px; border-bottom: 1px solid var(--line); }
            h1 { font-size: clamp(38px, 7vw, 72px); line-height: .95; margin: 0; letter-spacing: 0; }
            p { color: var(--muted); line-height: 1.5; }
            label { display: grid; gap: 10px; font-weight: 700; }
            input { border: 1px solid var(--line); padding: 12px; min-height: 44px; width: 100%; }
            button, a.button { border: 1px solid var(--ink); background: #000; color: #fff; padding: 12px 20px; min-height: 44px; display: inline-flex; align-items: center; text-decoration: none; text-transform: uppercase; font-size: 12px; font-weight: 700; cursor: pointer; }
            .notice { padding: 12px 14px; background: #ecf7ee; border: 1px solid #b9d8bf; margin-bottom: 16px; }
            .error { background: #fff2f0; border-color: #e3aaa5; }
            .file { display: flex; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--line); }
            .file a { color: var(--ink); }
            form { display: grid; gap: 16px; }
        </style>
    </head>
    <body>
        <main>
            <header>
                <p>Seller Center</p>
                <h1>Asset manager</h1>
            </header>
            <section>
                <?php if ($message): ?><div class="notice"><?= htmlspecialchars($message) ?></div><?php endif; ?>
                <?php if ($error): ?><div class="notice error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <form method="POST" enctype="multipart/form-data" action="/upload">
                    <label>Upload store asset
                        <input type="file" name="asset" required>
                    </label>
                    <button>Upload</button>
                </form>
            </section>
            <section>
                <h2>Uploaded assets</h2>
                <?php if (! $files): ?>
                    <p>No assets yet.</p>
                <?php endif; ?>
                <?php foreach ($files as $file): ?>
                    <div class="file">
                        <span><?= htmlspecialchars($file) ?></span>
                        <a class="button" href="/assets/<?= rawurlencode($file) ?>">Open</a>
                    </div>
                <?php endforeach; ?>
            </section>
        </main>
    </body>
    </html>
    <?php
}

if ($path === '/' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    render($storage, null, null);
    return;
}

if ($path === '/upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['asset'] ?? null;

    if (! $file || $file['error'] !== UPLOAD_ERR_OK) {
        render($storage, null, 'Upload failed.');
        return;
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        render($storage, null, 'Maximum file size is 3 MB.');
        return;
    }

    $original = basename((string) $file['name']);
    $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));

    $safeName = bin2hex(random_bytes(12)).($extension ? '.'.$extension : '');
    $target = $storage.'/'.$safeName;

    if (! move_uploaded_file($file['tmp_name'], $target)) {
        render($storage, null, 'Could not save file.');
        return;
    }

    render($storage, 'Asset uploaded as '.$safeName.'.', null);
    return;
}

if (str_starts_with($path, '/assets/')) {
    $name = basename(rawurldecode(substr($path, strlen('/assets/'))));
    $file = realpath($storage.'/'.$name);

    if (! $file || ! str_starts_with($file, $storage) || ! is_file($file)) {
        http_response_code(404);
        echo 'Not found';
        return;
    }

    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="'.addslashes($name).'"');
    header('X-Content-Type-Options: nosniff');
    readfile($file);
    return;
}

http_response_code(404);
echo 'Not found';

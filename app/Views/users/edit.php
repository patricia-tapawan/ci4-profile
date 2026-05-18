<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Upload Photo</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:      #0d0d14;
      --surface: #13131f;
      --card:    #1a1a2e;
      --border:  #2a2a45;
      --purple:  #7c3aed;
      --purple2: #9d5ff5;
      --purple3: #c4a0ff;
      --muted:   #6b6b8a;
      --text:    #e8e8f0;
      --subtext: #a0a0b8;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 2.5rem;
      width: 100%;
      max-width: 480px;
    }

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: var(--muted);
      text-decoration: none;
      font-size: 0.82rem;
      margin-bottom: 2rem;
      transition: color 0.2s;
    }

    .back-link:hover { color: var(--purple3); }

    .card-header { margin-bottom: 2rem; }

    .card-header h2 {
      font-family: 'Syne', sans-serif;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -0.3px;
    }

    .card-header p {
      color: var(--muted);
      font-size: 0.85rem;
      margin-top: 4px;
    }

    .card-header p strong { color: var(--purple3); font-weight: 500; }

    .avatar-preview {
      text-align: center;
      margin-bottom: 1.8rem;
    }

    .avatar-preview img {
      width: 90px; height: 90px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--purple);
    }

    .avatar-preview p {
      font-size: 0.75rem;
      color: var(--muted);
      margin-top: 8px;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .alert-error {
      background: rgba(220, 38, 38, 0.1);
      border: 1px solid rgba(220, 38, 38, 0.25);
      color: #fca5a5;
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 1.5rem;
      font-size: 0.85rem;
    }

    .alert-error ul { padding-left: 1.2rem; }
    .alert-error li { margin-top: 4px; }

    label {
      display: block;
      font-size: 0.78rem;
      font-weight: 500;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: 0.07em;
      margin-bottom: 8px;
    }

    .file-input-wrap {
      background: var(--surface);
      border: 1px dashed var(--border);
      border-radius: 10px;
      padding: 1.5rem;
      text-align: center;
      transition: border-color 0.2s;
      margin-bottom: 6px;
      cursor: pointer;
      position: relative;
    }

    .file-input-wrap:hover { border-color: var(--purple); }

    .file-input-wrap input[type="file"] {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      width: 100%;
      height: 100%;
    }

    .file-input-wrap .icon {
      font-size: 2rem;
      margin-bottom: 8px;
    }

    .file-input-wrap p {
      font-size: 0.85rem;
      color: var(--subtext);
    }

    .file-input-wrap span {
      color: var(--purple3);
      font-weight: 500;
    }

    .hint {
      font-size: 0.75rem;
      color: var(--muted);
      margin-bottom: 2rem;
    }

    .btn {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      font-weight: 500;
      cursor: pointer;
      border: none;
      background: var(--purple);
      color: #fff;
      transition: background 0.2s;
    }

    .btn:hover { background: var(--purple2); }
  </style>
</head>
<body>
<div class="card">

  <a href="/users" class="back-link">← Back to directory</a>

  <div class="card-header">
    <h2>Upload Photo</h2>
    <p>Updating profile for <strong><?= esc($user['name']) ?></strong></p>
  </div>

  <?php if ($user['avatar']): ?>
  <div class="avatar-preview">
    <img src="/uploads/<?= esc($user['avatar']) ?>"
         alt="<?= esc($user['name']) ?>">
    <p>Current photo</p>
  </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert-error">
      <ul>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
          <li><?= esc($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="/users/upload/<?= $user['id'] ?>"
        method="post"
        enctype="multipart/form-data">

    <?= csrf_field() ?>

    <label>Profile Picture</label>

    <div class="file-input-wrap">
      <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp">
      <div class="icon">⬆</div>
      <p><span>Click to upload</span> or drag and drop</p>
    </div>

    <p class="hint">JPG, PNG, GIF or WEBP &nbsp;·&nbsp; Max 2 MB</p>

    <button type="submit" class="btn">Upload Photo</button>

  </form>
</div>
</body>
</html>
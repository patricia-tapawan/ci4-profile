<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Directory</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:       #0d0d14;
      --surface:  #13131f;
      --card:     #1a1a2e;
      --border:   #2a2a45;
      --purple:   #7c3aed;
      --purple2:  #9d5ff5;
      --purple3:  #c4a0ff;
      --muted:    #6b6b8a;
      --text:     #e8e8f0;
      --subtext:  #a0a0b8;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      padding: 2rem 1rem;
    }

    .wrapper { max-width: 960px; margin: 0 auto; }

    header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 2.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid var(--border);
    }

    .logo-block h1 {
      font-family: 'Syne', sans-serif;
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -0.5px;
    }

    .logo-block h1 span { color: var(--purple2); }

    .logo-block p {
      font-size: 0.8rem;
      color: var(--muted);
      margin-top: 2px;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    .badge {
      background: rgba(124, 58, 237, 0.15);
      border: 1px solid rgba(124, 58, 237, 0.35);
      color: var(--purple3);
      font-size: 0.75rem;
      padding: 4px 12px;
      border-radius: 999px;
      font-family: 'Syne', sans-serif;
    }

    .alert-success {
      background: rgba(124, 58, 237, 0.1);
      border: 1px solid rgba(124, 58, 237, 0.3);
      color: var(--purple3);
      padding: 12px 18px;
      border-radius: 10px;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .search-bar {
      display: flex;
      gap: 10px;
      margin-bottom: 1.5rem;
    }

    .search-bar input {
      flex: 1;
      background: var(--card);
      border: 1px solid var(--border);
      color: var(--text);
      padding: 10px 16px;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      outline: none;
      transition: border-color 0.2s;
    }

    .search-bar input::placeholder { color: var(--muted); }
    .search-bar input:focus { border-color: var(--purple); }

    .btn {
      padding: 10px 20px;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.85rem;
      font-weight: 500;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-primary {
      background: var(--purple);
      color: #fff;
    }

    .btn-primary:hover { background: var(--purple2); }

    .btn-ghost {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--subtext);
    }

    .btn-ghost:hover { border-color: var(--purple); color: var(--purple3); }

    .btn-sm {
      padding: 6px 14px;
      font-size: 0.78rem;
      border-radius: 8px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead th {
      background: var(--surface);
      color: var(--muted);
      font-size: 0.72rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid var(--border);
    }

    thead th:first-child { border-radius: 10px 0 0 0; }
    thead th:last-child  { border-radius: 0 10px 0 0; }

    tbody tr {
      border-bottom: 1px solid rgba(42, 42, 69, 0.5);
      transition: background 0.15s;
    }

    tbody tr:hover { background: rgba(124, 58, 237, 0.05); }
    tbody tr:last-child { border-bottom: none; }

    tbody td {
      padding: 14px 16px;
      font-size: 0.88rem;
      color: var(--text);
      vertical-align: middle;
    }

    .id-cell {
      color: var(--muted);
      font-size: 0.78rem;
      font-family: monospace;
    }

    .avatar-circle {
      width: 38px; height: 38px;
      border-radius: 50%;
      background: rgba(124, 58, 237, 0.2);
      border: 1px solid rgba(124, 58, 237, 0.35);
      display: flex; align-items: center; justify-content: center;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--purple3);
      font-family: 'Syne', sans-serif;
    }

    .avatar-img {
      width: 38px; height: 38px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--purple);
    }

    .table-wrap {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 12px;
      overflow: hidden;
    }

    .pagination {
      display: flex;
      justify-content: center;
      gap: 6px;
      margin-top: 2rem;
      flex-wrap: wrap;
    }

    .pagination a, .pagination span {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 36px;
      height: 36px;
      padding: 0 10px;
      border-radius: 8px;
      font-size: 0.82rem;
      font-family: 'DM Sans', sans-serif;
      text-decoration: none;
      border: 1px solid var(--border);
      color: var(--subtext);
      background: var(--card);
      transition: all 0.15s;
    }

    .pagination a:hover { border-color: var(--purple); color: var(--purple3); }
    .pagination .active { background: var(--purple); border-color: var(--purple); color: #fff; }
    .pagination .disabled { opacity: 0.35; pointer-events: none; }

    .empty-row td {
      text-align: center;
      color: var(--muted);
      padding: 3rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
<div class="wrapper">

  <header>
    <div class="logo-block">
      <h1>User <span>Directory</span></h1>
      <p>Profile management system</p>
    </div>
    <span class="badge">CI4 · v4.7</span>
  </header>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert-success">
      ✓ <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>

  <form method="get" action="/users" class="search-bar">
    <input type="text" name="search"
           placeholder="Search by name or email..."
           value="<?= esc($search ?? '') ?>">
    <button type="submit" class="btn btn-primary">Search</button>
    <?php if (!empty($search)): ?>
      <a href="/users" class="btn btn-ghost">Clear</a>
    <?php endif; ?>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Avatar</th>
          <th>Name</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!empty($users)): ?>
        <?php foreach ($users as $user): ?>
        <tr>
          <td class="id-cell"><?= $user['id'] ?></td>
          <td>
            <?php if ($user['avatar']): ?>
              <img class="avatar-img"
                   src="/uploads/<?= esc($user['avatar']) ?>"
                   alt="<?= esc($user['name']) ?>">
            <?php else: ?>
              <div class="avatar-circle">
                <?= strtoupper(substr($user['name'], 0, 2)) ?>
              </div>
            <?php endif; ?>
          </td>
          <td><?= esc($user['name']) ?></td>
          <td style="color: var(--subtext)"><?= esc($user['email']) ?></td>
          <td>
            <a href="/users/edit/<?= $user['id'] ?>" class="btn btn-ghost btn-sm">
              Upload Photo
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr class="empty-row"><td colspan="5">No users found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="pagination">
    <?= $pager->links('default', 'bootstrap_pagination') ?>
  </div>

</div>
</body>
</html>
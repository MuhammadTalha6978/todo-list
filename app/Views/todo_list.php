<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Minimal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --bg: #fdfdfd;
            --container-bg: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --item-bg: #ffffff;
            --success: #10b981;
            --danger: #ef4444;
            --edit: #f59e0b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 60px 20px;
        }

        .nav-header {
            width: 100%;
            max-width: 580px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .logo {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .auth-links {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .auth-links a {
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .btn-login { color: var(--text-muted); }
        .btn-signup { 
            color: var(--primary); 
            background: #eef2ff; 
            padding: 6px 14px; 
            border-radius: 8px; 
        }

        .container {
            width: 100%;
            max-width: 580px;
        }

        h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .add-form {
            display: flex;
            gap: 12px;
            margin-bottom: 32px;
            background: #fff;
            padding: 8px;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .add-form input {
            flex: 1;
            border: none;
            padding: 12px 16px;
            font-size: 0.95rem;
            outline: none;
            background: transparent;
        }

        .add-form button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: transform 0.1s;
        }

        .add-form button:active { transform: scale(0.96); }

        .todo-list { display: flex; flex-direction: column; gap: 12px; }

        .todo-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 24px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }

        .todo-item:hover {
            transform: translateY(-2px);
            border-color: #d1d5db;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -4px rgba(0, 0, 0, 0.08);
        }

        .todo-content { display: flex; align-items: center; gap: 12px; flex: 1; }

        .todo-text { font-size: 0.95rem; font-weight: 450; }
        .completed .todo-text { color: var(--text-muted); text-decoration: line-through; }

        .item-actions { display: flex; gap: 8px; }

        .btn-action {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-action:hover {
            color: var(--text-main);
            background: #f9fafb;
        }

        .btn-done:hover { color: var(--success); border-color: var(--success); }
        .btn-edit:hover { color: var(--edit); border-color: var(--edit); }
        .btn-delete:hover { color: var(--danger); border-color: var(--danger); }

        .undo-mode { background: #f0fdf4; color: var(--success); border-color: #bbf7d0; }

        .edit-form { display: none; }

        .guest-alert {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            color: #d97706;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 0.85rem;
            text-align: center;
        }

        .user-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-main);
            margin-right: 12px;
        }
    </style>
</head>
<body>
    <div class="nav-header">
        <div class="logo">TaskFlow</div>
        <div class="auth-links">
            <?php if (session()->get('logged_in')): ?>
                <span class="user-name"><?= session()->get('username') ?></span>
                <a href="<?= base_url('logout') ?>" class="btn-login">Logout</a>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="btn-login">Login</a>
                <a href="<?= base_url('register') ?>" class="btn-signup">Get Started</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <h1>My Tasks</h1>

        <?php if (!session()->get('logged_in')): ?>
            <div class="guest-alert">
                Log in to edit and delete your tasks.
            </div>
        <?php endif; ?>

        <form action="<?= base_url('todo/create') ?>" class="add-form" method="POST">
            <input type="text" name="title" placeholder="Add a new task..." required autofocus>
            <button type="submit">Add</button>
        </form>

        <div class="todo-list">
            <?php if (empty($todos)): ?>
                <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; padding: 40px;">No tasks yet.</p>
            <?php else: ?>
                <?php foreach ($todos as $todo): ?>
                    <div id="todo-item-<?= $todo['id'] ?>" class="todo-item <?= $todo['is_completed'] ? 'completed' : '' ?>">
                        <div class="todo-content">
                            <span class="todo-text"><?= htmlspecialchars($todo['title']) ?></span>
                        </div>
                        
                        <?php if (session()->get('logged_in')): ?>
                            <div class="item-actions">
                                <a href="<?= base_url('todo/toggle/' . $todo['id']) ?>" class="btn-action btn-done <?= $todo['is_completed'] ? 'undo-mode' : '' ?>" title="Toggle Complete">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </a>
                                <button class="btn-action btn-edit" onclick="toggleEdit(<?= $todo['id'] ?>)" title="Edit">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <a href="<?= base_url('todo/delete/' . $todo['id']) ?>" class="btn-action btn-delete" onclick="return confirm('Delete?')" title="Delete">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div id="edit-container-<?= $todo['id'] ?>" class="edit-form todo-item">
                        <form action="<?= base_url('todo/update/' . $todo['id']) ?>" method="POST" style="display: flex; flex: 1; gap: 8px;">
                            <input type="text" name="title" value="<?= htmlspecialchars($todo['title']) ?>" 
                                   style="flex: 1; border: 1px solid var(--primary); padding: 8px 12px; border-radius: 8px; outline: none;" required>
                            <button type="submit" style="background: var(--primary); color: white; border: none; padding: 0 14px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer;">Save</button>
                            <button type="button" style="background: #f3f4f6; color: var(--text-muted); border: none; padding: 0 14px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer;" onclick="toggleEdit(<?= $todo['id'] ?>)">Cancel</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function toggleEdit(id) {
            const displayItem = document.getElementById('todo-item-' + id);
            const editForm = document.getElementById('edit-container-' + id);
            if (displayItem.style.display === 'none') {
                displayItem.style.display = 'flex';
                editForm.style.display = 'none';
            } else {
                displayItem.style.display = 'none';
                editForm.style.display = 'flex';
                editForm.querySelector('input').focus();
            }
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SmartPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-md w-full max-w-md p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-indigo-700">SmartPass Admin</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk mengelola event, order, tiket, dan user</p>
        </div>

        <?php if (! empty($error)): ?>
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <?= esc($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/admin/login" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required value="admin@smartpass.id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 text-white py-2.5 font-semibold hover:bg-indigo-700 transition">
                Masuk
            </button>
        </form>

        <div class="mt-6 rounded-lg bg-slate-50 p-3 text-xs text-slate-600 text-center">
            Demo Admin: <strong>admin@smartpass.id</strong> / <strong>admin123</strong>
        </div>
    </div>
</body>
</html>

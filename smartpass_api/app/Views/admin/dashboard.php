<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SmartPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex items-center justify-between shadow">
        <div class="font-bold text-lg">SmartPass Admin Panel</div>
        <div class="flex items-center gap-4 text-sm">
            <span>Halo, <?= esc($adminName) ?></span>
            <form method="post" action="/admin/logout">
                <button class="bg-indigo-900 hover:bg-indigo-800 px-3 py-1.5 rounded-lg">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6 space-y-8">
        <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <p class="text-xs text-slate-500">Total Users</p>
                <p class="text-2xl font-bold text-indigo-700"><?= esc($counts['users']) ?></p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <p class="text-xs text-slate-500">Total Events</p>
                <p class="text-2xl font-bold text-emerald-700"><?= esc($counts['events']) ?></p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <p class="text-xs text-slate-500">Total Orders</p>
                <p class="text-2xl font-bold text-amber-600"><?= esc($counts['orders']) ?></p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <p class="text-xs text-slate-500">Total Tickets</p>
                <p class="text-2xl font-bold text-sky-700"><?= esc($counts['tickets']) ?></p>
            </div>
        </section>

        <section class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-5 py-3 border-b font-semibold">Daftar Event</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Judul</th>
                            <th class="px-4 py-2">Tanggal</th>
                            <th class="px-4 py-2">Lokasi</th>
                            <th class="px-4 py-2">Harga</th>
                            <th class="px-4 py-2">Sisa Kuota</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($events as $e): ?>
                            <tr>
                                <td class="px-4 py-2"><?= esc($e['id']) ?></td>
                                <td class="px-4 py-2 font-medium"><?= esc($e['title']) ?></td>
                                <td class="px-4 py-2"><?= esc($e['event_date']) ?></td>
                                <td class="px-4 py-2"><?= esc($e['location']) ?></td>
                                <td class="px-4 py-2">Rp <?= number_format((int) $e['price'], 0, ',', '.') ?></td>
                                <td class="px-4 py-2"><?= esc($e['quota_remaining']) ?> / <?= esc($e['quota']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-5 py-3 border-b font-semibold">Daftar Tiket (16+ E-Ticket)</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Pemilik</th>
                            <th class="px-4 py-2">Event</th>
                            <th class="px-4 py-2">Ticket Code (UUID)</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Used At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($tickets as $t): ?>
                            <tr>
                                <td class="px-4 py-2"><?= esc($t['id']) ?></td>
                                <td class="px-4 py-2"><?= esc($t['buyer_name']) ?></td>
                                <td class="px-4 py-2"><?= esc($t['event_title']) ?></td>
                                <td class="px-4 py-2 font-mono text-xs"><?= esc($t['ticket_code']) ?></td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $t['status'] === 'used' ? 'bg-slate-200 text-slate-700' : 'bg-emerald-100 text-emerald-700' ?>">
                                        <?= esc($t['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-xs text-slate-500"><?= esc($t['used_at'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>

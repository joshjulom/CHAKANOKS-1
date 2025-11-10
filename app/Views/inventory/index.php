<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard - SCMS</title>
    <link rel="stylesheet" href="<?= base_url('css/dashboard.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div>
            <strong>📦 Inventory Dashboard</strong>
            <span class="muted" style="margin-left: 12px;">Branch ID <?= (int)$branchId ?></span>
        </div>
        <div><a href="<?= site_url('logout') ?>">🚪 Logout</a></div>
    </header>
    <div class="container">
        <div class="grid">
            <div class="card">
                <strong>⚠️ Low Stock Alerts</strong>
                <div class="muted" style="margin-top: 4px; margin-bottom: 12px;">Items below minimum threshold</div>
                <ul>
                    <?php if (empty($lowStock)): ?>
                        <li style="color: var(--success-color); font-style: italic;">✅ All items are well stocked!</li>
                    <?php else: ?>
                        <?php foreach ($lowStock as $row): ?>
                            <li><strong><?= esc($row->name) ?></strong> (<?= esc($row->sku) ?>) — <span style="color: var(--danger-color);"><?= (int)$row->quantity ?></span>/min <?= (int)$row->min_stock ?></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="card">
                <strong>📅 Expiring Soon (7 days)</strong>
                <div class="muted" style="margin-top: 4px; margin-bottom: 12px;">Items expiring within a week</div>
                <ul>
                    <?php if (empty($expiringSoon)): ?>
                        <li style="color: var(--success-color); font-style: italic;">✅ No items expiring soon!</li>
                    <?php else: ?>
                        <?php foreach ($expiringSoon as $e): ?>
                            <li><strong><?= esc($e->name) ?></strong> — <?= (int)$e->quantity ?> units by <span style="color: var(--warning-color);"><?= esc($e->expiry_date) ?></span></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="card" style="margin-top: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                <strong style="font-size: 20px;">📊 Current Inventory</strong>
                <form method="get" class="inline">
                    <label class="muted" style="margin-right: 8px;">Branch:</label>
                    <input type="number" name="branch_id" value="<?= (int)$branchId ?>" min="1" style="width: 80px;">
                    <button type="submit">🔍 View</button>
                </form>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>SKU</th>
                        <th>Qty</th>
                        <th>Min</th>
                        <th>Status</th>
                        <th>Nearest Expiry</th>
                        <th>Receive</th>
                        <th>Adjust</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): $isLow = ((int)$row->quantity < (int)$row->min_stock); ?>
                        <tr>
                            <td><?= esc($row->name) ?></td>
                            <td><?= esc($row->sku) ?></td>
                            <td><?= (int)$row->quantity ?></td>
                            <td><?= (int)$row->min_stock ?></td>
                            <td><span class="badge <?= $isLow ? 'low' : 'ok' ?>"><?= $isLow ? 'LOW' : 'OK' ?></span></td>
                            <td><?= esc($row->nearest_expiry ?? '-') ?></td>
                            <td>
                                <form class="inline" method="post" action="<?= site_url('inventory/receive') ?>">
                                    <input type="hidden" name="branch_id" value="<?= (int)$branchId ?>">
                                    <input type="hidden" name="item_id" value="<?= (int)$row->id ?>">
                                    <input type="number" name="quantity" min="1" placeholder="Qty" required style="width: 80px;">
                                    <input type="date" name="expiry_date" placeholder="Expiry (optional)" style="min-width: 150px;">
                                    <button type="submit">➕ Receive</button>
                                </form>
                            </td>
                            <td>
                                <form class="inline" method="post" action="<?= site_url('inventory/adjust') ?>">
                                    <input type="hidden" name="branch_id" value="<?= (int)$branchId ?>">
                                    <input type="hidden" name="item_id" value="<?= (int)$row->id ?>">
                                    <input type="number" name="delta" placeholder="±Qty" required style="width: 80px;">
                                    <button type="submit">⚙️ Adjust</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="card" style="margin-top: 24px; color: #991b1b; background: #fee2e2; border-color: #fecaca; padding: 16px;">
                <strong>❌ Error:</strong> <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="card" style="margin-top: 24px; color: #065f46; background: #dcfce7; border-color: #bbf7d0; padding: 16px;">
                <strong>✅ Success:</strong> <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>


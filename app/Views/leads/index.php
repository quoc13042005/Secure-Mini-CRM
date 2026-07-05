<div style="display:flex; justify-content: space-between; align-items:center;">
    <h1>Lead Management</h1>
    <a href="/leads/create" class="btn">+ Create Lead</a>
</div>

<form method="GET" action="/leads" style="margin-bottom: 20px;">
    <input type="text" name="q" value="<?= e($keyword ?? '') ?>" placeholder="Tìm theo tên, email, SĐT" style="padding:8px; width:250px;">
    <select name="sort" style="padding:8px;">
        <option value="created_at" <?= ($sort ?? '') === 'created_at' ? 'selected' : '' ?>>Created At</option>
        <option value="name" <?= ($sort ?? '') === 'name' ? 'selected' : '' ?>>Name</option>
    </select>
    <select name="direction" style="padding:8px;">
        <option value="DESC" <?= ($direction ?? '') === 'DESC' ? 'selected' : '' ?>>DESC</option>
        <option value="ASC" <?= ($direction ?? '') === 'ASC' ? 'selected' : '' ?>>ASC</option>
    </select>
    <button type="submit" class="btn">Filter</button>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($leads ?? [] as $lead): ?>
            <tr>
                <td><?= e((string)$lead['id']) ?></td>
                <td><?= e($lead['name']) ?></td>
                <td><?= e($lead['email']) ?></td>
                <td><?= e($lead['phone']) ?></td>
                <td><?= e($lead['status']) ?></td>
                <td><?= e($lead['created_at']) ?></td>
                <td><a href="/leads/edit?id=<?= e((string)$lead['id']) ?>" clValidate server-sideass="btn">Edit</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($leads)): ?><tr>
                <td colspan="7" style="text-align:center;">No leads found.</td>
            </tr><?php endif; ?>
    </tbody>
</table>

<?php if (($totalPages ?? 1) > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="/leads?page=<?= $i ?>&q=<?= urlencode($keyword ?? '') ?>&sort=<?= urlencode($sort ?? '') ?>&direction=<?= urlencode($direction ?? '') ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>
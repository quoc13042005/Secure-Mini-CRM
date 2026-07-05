<div style="display:flex; justify-content: space-between; align-items:center;">
    <h1>Order Management</h1>
    <a href="/orders/create" class="btn">+ Create Order</a>
</div>

<form method="GET" action="/orders" style="margin-bottom: 20px;">
    <input type="text" name="q" value="<?= e($keyword ?? '') ?>" placeholder="Tìm order code, tên, email" style="padding:8px; width:250px;">
    <button type="submit" class="btn">Filter</button>
</form>

<table>
    <thead>
        <tr><th>ID</th><th>Order Code</th><th>Customer</th><th>Email</th><th>Total Amount</th><th>Status</th><th>Created At</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php foreach ($orders ?? [] as $order): ?>
        <tr>
            <td><?= e((string)$order['id']) ?></td><td><?= e($order['order_code']) ?></td><td><?= e($order['customer_name']) ?></td>
            <td><?= e($order['customer_email']) ?></td><td><?= e(number_format((float)$order['total_amount'], 2)) ?></td><td><?= e($order['status']) ?></td>
            <td><?= e($order['created_at']) ?></td><td><a href="/orders/edit?id=<?= e((string)$order['id']) ?>" class="btn">Edit</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($orders)): ?><tr><td colspan="8" style="text-align:center;">No orders found.</td></tr><?php endif; ?>
    </tbody>
</table>

<?php if (($totalPages ?? 1) > 1): ?>
<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="/orders?page=<?= $i ?>&q=<?= urlencode($keyword ?? '') ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>
<h1>Edit Order</h1>
<?php if (isset($errors['general'])): ?><div class="alert alert-error"><?= e($errors['general']) ?></div><?php endif; ?>
<form action="/orders/update" method="POST" style="max-width: 600px; background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <input type="hidden" name="id" value="<?= e((string)($order['id'] ?? old('id'))) ?>">
    <div class="form-group">
        <label>Order Code</label><input type="text" name="order_code" value="<?= e(old('order_code')) ?>">
        <?php if (isset($errors['order_code'])): ?><div class="text-danger"><?= e($errors['order_code']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
        <label>Customer Name</label><input type="text" name="customer_name" value="<?= e(old('customer_name')) ?>">
        <?php if (isset($errors['customer_name'])): ?><div class="text-danger"><?= e($errors['customer_name']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
        <label>Customer Email</label><input type="email" name="customer_email" value="<?= e(old('customer_email')) ?>">
        <?php if (isset($errors['customer_email'])): ?><div class="text-danger"><?= e($errors['customer_email']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
        <label>Total Amount</label><input type="number" step="0.01" name="total_amount" value="<?= e(old('total_amount')) ?>">
        <?php if (isset($errors['total_amount'])): ?><div class="text-danger"><?= e($errors['total_amount']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="pending" <?= old('status') === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="paid" <?= old('status') === 'paid' ? 'selected' : '' ?>>Paid</option>
            <option value="shipping" <?= old('status') === 'shipping' ? 'selected' : '' ?>>Shipping</option>
            <option value="completed" <?= old('status') === 'completed' ? 'selected' : '' ?>>Completed</option>
            <option value="cancelled" <?= old('status') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
        <?php if (isset($errors['status'])): ?><div class="text-danger"><?= e($errors['status']) ?></div><?php endif; ?>
    </div>
    <button type="submit" class="btn">Update Order</button>
</form>
<form action="/orders/delete" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa order này?');">
    <input type="hidden" name="id" value="<?= e((string)($order['id'] ?? old('id'))) ?>">
    <button type="submit" class="btn btn-danger">Delete Order</button>
</form>
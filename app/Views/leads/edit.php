<h1>Edit Lead</h1>
<?php if (isset($errors['general'])): ?><div class="alert alert-error"><?= e($errors['general']) ?></div><?php endif; ?>
<form action="/leads/update" method="POST" style="max-width: 600px; background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <input type="hidden" name="id" value="<?= e((string)($lead['id'] ?? old('id'))) ?>">
    <div class="form-group">
        <label>Name</label><input type="text" name="name" value="<?= e(old('name')) ?>">
        <?php if (isset($errors['name'])): ?><div class="text-danger"><?= e($errors['name']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
        <label>Email</label><input type="email" name="email" value="<?= e(old('email')) ?>">
        <?php if (isset($errors['email'])): ?><div class="text-danger"><?= e($errors['email']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
        <label>Phone</label><input type="text" name="phone" value="<?= e(old('phone')) ?>">
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="new" <?= old('status') === 'new' ? 'selected' : '' ?>>New</option>
            <option value="contacted" <?= old('status') === 'contacted' ? 'selected' : '' ?>>Contacted</option>
            <option value="qualified" <?= old('status') === 'qualified' ? 'selected' : '' ?>>Qualified</option>
            <option value="lost" <?= old('status') === 'lost' ? 'selected' : '' ?>>Lost</option>
        </select>
        <?php if (isset($errors['status'])): ?><div class="text-danger"><?= e($errors['status']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
        <label>Note</label><textarea name="note"><?= e(old('note')) ?></textarea>
    </div>
    <button type="submit" class="btn">Update Lead</button>
</form>
<form action="/leads/delete" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa lead này?');">
    <input type="hidden" name="id" value="<?= e((string)($lead['id'] ?? old('id'))) ?>">
    <button type="submit" class="btn btn-danger">Delete Lead</button>
</form>
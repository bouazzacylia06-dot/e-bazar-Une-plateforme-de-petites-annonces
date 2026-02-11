<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div style="max-width: 600px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2 style="color: #333; margin-bottom: 25px; font-size: 28px; border-bottom: 3px solid #007bff; padding-bottom: 10px;">Create New Ad</h2>

    <?php if (!empty($error)): ?>
        <p style="color: #dc3545; background: #f8d7da; padding: 12px; border-radius: 5px; border-left: 4px solid #dc3545; margin-bottom: 20px;">
            <?= $error ?>
        </p>
    <?php endif; ?>

    <form method="post" action="index.php?action=create_ad" enctype="multipart/form-data">

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Category</label>
            <select name="category_id" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; background: #fff; transition: border-color 0.3s;">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Title</label>
            <input type="text" name="title" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s;" onfocus="this.style.borderColor='#007bff'" onblur="this.style.borderColor='#ddd'">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Description</label>
            <textarea name="description" required rows="5" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box; resize: vertical; font-family: inherit; transition: border-color 0.3s;" onfocus="this.style.borderColor='#007bff'" onblur="this.style.borderColor='#ddd'"></textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Price (€)</label>
            <input type="number" step="0.01" name="price" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s;" onfocus="this.style.borderColor='#007bff'" onblur="this.style.borderColor='#ddd'">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Delivery</label>
            <select name="delivery" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; background: #fff; transition: border-color 0.3s;">
                <option value="shipping">Shipping</option>
                <option value="pickup">Pickup</option>
                <option value="both">Both</option>
            </select>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Photos (JPEG, max 5)</label>
            <input type="file" name="photos[]" multiple accept="image/jpeg" style="width: 100%; padding: 10px; border: 2px dashed #ddd; border-radius: 5px; font-size: 14px; background: #f9f9f9; cursor: pointer;">
            <small style="color: #777; font-size: 12px; display: block; margin-top: 5px;">You can select multiple images at once</small>
        </div>

        <button type="submit" style="width: 100%; padding: 14px; background: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s;" onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007bff'">
            Post Ad
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

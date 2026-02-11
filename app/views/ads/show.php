<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div style="max-width: 1000px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    
    <h2 style="color: #333; margin-bottom: 20px; font-size: 36px; font-weight: 700; border-bottom: 3px solid #007bff; padding-bottom: 15px;"><?= htmlspecialchars($ad['title']) ?></h2>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 30px;">
        
        <!-- Left Column: Photos -->
        <div>
            <h3 style="color: #555; font-size: 20px; font-weight: 600; margin-bottom: 20px;">Photos</h3>
            
            <?php if (!empty($photos)): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px;">
                    <?php foreach ($photos as $photo): ?>
                        <div style="border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            <img src="uploads/ads/<?= htmlspecialchars($photo['filename']) ?>" style="width: 100%; height: 180px; object-fit: cover; display: block;">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 64px;">📷</div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Details -->
        <div>
            <div style="background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 20px;">
                <h3 style="color: #555; font-size: 18px; font-weight: 600; margin-bottom: 15px;">Description</h3>
                <p style="color: #666; line-height: 1.6; margin: 0;"><?= nl2br(htmlspecialchars($ad['description'])) ?></p>
            </div>

            <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #28a745;">
                <p style="margin: 0; font-size: 14px; color: #666; font-weight: 500;">Price</p>
                <p style="color: #28a745; font-size: 32px; font-weight: 700; margin: 5px 0 0 0;"><?= number_format($ad['price'], 2) ?> €</p>
            </div>

            <div style="background: #fff3cd; padding: 20px; border-radius: 10px; margin-bottom: 30px; border-left: 4px solid #ffc107;">
                <p style="margin: 0; font-size: 14px; color: #666; font-weight: 500;">Delivery Options</p>
                <p style="color: #856404; font-size: 18px; font-weight: 600; margin: 5px 0 0 0; text-transform: capitalize;"><?= htmlspecialchars($ad['delivery']) ?></p>
            </div>

            <?php if (isset($_SESSION['user_id']) && $ad['status'] === 'available'): ?>
                <form method="post" action="index.php?action=buy" style="background: #f8f9fa; padding: 25px; border-radius: 10px; border: 2px solid #007bff;">
                    <input type="hidden" name="ad_id" value="<?= $ad['id'] ?>">

                    <h3 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 15px 0;">Purchase This Item</h3>

                    <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Choose Delivery Method</label>
                    <select name="delivery" required style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 15px; background: #fff; margin-bottom: 20px; transition: border-color 0.3s;" onfocus="this.style.borderColor='#007bff'" onblur="this.style.borderColor='#ddd'">
                        <option value="postal">📮 Postal Delivery</option>
                        <option value="pickup">🚶 Pickup in Person</option>
                    </select>

                    <button type="submit" style="width: 100%; padding: 16px; background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color: white; border: none; border-radius: 8px; font-size: 18px; font-weight: 700; cursor: pointer; transition: transform 0.2s, box-shadow 0.3s; box-shadow: 0 4px 12px rgba(40,167,69,0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(40,167,69,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(40,167,69,0.3)'">
                        💳 Buy Now
                    </button>
                </form>
            <?php endif; ?>

<?php if (isset($_SESSION['user_id']) && $ad['status'] === 'available'): ?>
    <?php if ($ad['user_id'] == $_SESSION['user_id']): ?>
        <!-- Delete Button - Only for the owner -->
        <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e9ecef;">
            <a href="index.php?action=delete_my_ad&id=<?= $ad['id'] ?>" 
               onclick="return confirm('Are you sure you want to delete this ad? This action cannot be undone.')" 
               style="display: block; text-align: center; padding: 14px; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; text-decoration: none; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; transition: transform 0.2s, box-shadow 0.3s; box-shadow: 0 4px 12px rgba(220,53,69,0.3);" 
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220,53,69,0.4)'" 
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220,53,69,0.3)'">
                🗑️ Delete My Ad
            </a>
        </div>
    <?php endif; ?>
<?php endif; ?>
 </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

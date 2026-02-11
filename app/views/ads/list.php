<?php require_once __DIR__ . '/../layout/header.php'; ?>

<?php 
// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$ads_per_page = 10;
$offset = ($page - 1) * $ads_per_page;

// Get only 10 ads for current page
$ads_to_display = array_slice($ads, $offset, $ads_per_page);
$total_pages = ceil(count($ads) / $ads_per_page);
?>

<div style="max-width: 1200px; margin: 40px auto; padding: 20px;">
    <h2 style="color: #333; margin-bottom: 30px; font-size: 32px; font-weight: 700; border-bottom: 3px solid #007bff; padding-bottom: 15px;">Available Ads</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <?php foreach ($ads_to_display as $ad): ?>
            <div style="border: 1px solid #e0e0e0; border-radius: 10px; padding: 20px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 16px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'">

                <?php if ($ad['thumbnail']): ?>
                    <div style="margin-bottom: 15px; text-align: center; border-radius: 8px; overflow: hidden; background: #f5f5f5; height: 200px; display: flex; align-items: center; justify-content: center;">
                        <img src="uploads/ads/<?= htmlspecialchars($ad['thumbnail']) ?>" style="max-width: 100%; max-height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                <?php else: ?>
                    <div style="margin-bottom: 15px; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">📷</div>
                <?php endif; ?>

                <h3 style="color: #333; margin: 0 0 10px 0; font-size: 20px; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($ad['title']) ?></h3>
                
                <p style="color: #28a745; font-size: 24px; font-weight: 700; margin: 10px 0 15px 0;"><?= number_format($ad['price'], 2) ?> €</p>

                <a href="index.php?action=show_ad&id=<?= $ad['id'] ?>" style="display: block; text-align: center; padding: 12px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; text-decoration: none; border-radius: 6px; font-weight: 600; transition: transform 0.2s, box-shadow 0.3s; box-shadow: 0 2px 8px rgba(0,123,255,0.3);" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 12px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 2px 8px rgba(0,123,255,0.3)'">
                    View Details →
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div style="margin: 40px 0; text-align: center; padding: 20px; background: #f8f9fa; border-radius: 10px;">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?><?= isset($_GET['action']) ? '&action=' . htmlspecialchars($_GET['action']) : '' ?><?= isset($_GET['category_id']) ? '&category_id=' . (int)$_GET['category_id'] : '' ?>" style="padding: 10px 20px; margin: 0 5px; text-decoration: none; color: white; background: #007bff; border-radius: 6px; font-weight: 600; transition: background 0.3s; display: inline-block;" onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007bff'">
                    « Previous
                </a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                    <strong style="padding: 10px 16px; margin: 0 5px; background: #007bff; color: white; border-radius: 6px; display: inline-block; font-size: 16px;"><?= $i ?></strong>
                <?php else: ?>
                    <a href="?page=<?= $i ?><?= isset($_GET['action']) ? '&action=' . htmlspecialchars($_GET['action']) : '' ?><?= isset($_GET['category_id']) ? '&category_id=' . (int)$_GET['category_id'] : '' ?>" style="padding: 10px 16px; margin: 0 5px; text-decoration: none; color: #007bff; background: white; border: 2px solid #007bff; border-radius: 6px; font-weight: 600; transition: all 0.3s; display: inline-block;" onmouseover="this.style.background='#007bff'; this.style.color='white'" onmouseout="this.style.background='white'; this.style.color='#007bff'">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page + 1 ?><?= isset($_GET['action']) ? '&action=' . htmlspecialchars($_GET['action']) : '' ?><?= isset($_GET['category_id']) ? '&category_id=' . (int)$_GET['category_id'] : '' ?>" style="padding: 10px 20px; margin: 0 5px; text-decoration: none; color: white; background: #007bff; border-radius: 6px; font-weight: 600; transition: background 0.3s; display: inline-block;" onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007bff'">
                    Next »
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

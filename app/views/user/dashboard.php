<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div style="max-width: 1200px; margin: 40px auto; padding: 30px;">
    
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 style="color: #333; font-size: 42px; font-weight: 700; margin-bottom: 10px;">My Dashboard</h1>
        <p style="color: #777; font-size: 16px;">Manage your ads, sales, and purchases</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
        
        <!-- My Ads for Sale -->
        <div style="background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 4px solid #007bff; display: flex; flex-direction: column; height: 600px;">
            <div style="display: flex; align-items: center; margin-bottom: 25px; flex-shrink: 0;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-right: 15px;">🏷️</div>
                <div>
                    <h2 style="color: #333; font-size: 24px; font-weight: 700; margin: 0;">My Ads for Sale</h2>
                    <p style="color: #777; font-size: 14px; margin: 5px 0 0 0;"><?= count($myAds) ?> active listing<?= count($myAds) !== 1 ? 's' : '' ?></p>
                </div>
            </div>
            
            <div style="overflow-y: auto; flex: 1;">
                <?php if (!empty($myAds)): ?>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <?php foreach ($myAds as $ad): ?>
                            <li style="margin-bottom: 10px;">
                                <a href="index.php?action=show_ad&id=<?= $ad['id'] ?>" style="display: block; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 3px solid #007bff; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none'">
                                    <span style="color: #333; font-weight: 600; font-size: 15px;">📄 <?= htmlspecialchars($ad['title']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p style="color: #999; text-align: center; padding: 30px; font-style: italic;">No active ads</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- My Sold Ads -->
        <div style="background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 4px solid #28a745; display: flex; flex-direction: column; height: 600px;">
            <div style="display: flex; align-items: center; margin-bottom: 25px; flex-shrink: 0;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-right: 15px;">✅</div>
                <div>
                    <h2 style="color: #333; font-size: 24px; font-weight: 700; margin: 0;">My Sold Ads</h2>
                    <p style="color: #777; font-size: 14px; margin: 5px 0 0 0;"><?= count($soldAds) ?> completed sale<?= count($soldAds) !== 1 ? 's' : '' ?></p>
                </div>
            </div>
            
            <div style="overflow-y: auto; flex: 1;">
                <?php if (!empty($soldAds)): ?>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <?php foreach ($soldAds as $ad): ?>
                            <li style="margin-bottom: 10px;">
                                <a href="index.php?action=show_ad&id=<?= $ad['id'] ?>" style="display: block; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 3px solid #28a745; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none'">
                                    <span style="color: #333; font-weight: 600; font-size: 15px;">💰 <?= htmlspecialchars($ad['title']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p style="color: #999; text-align: center; padding: 30px; font-style: italic;">No sold ads yet</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- My Purchases -->
        <div style="background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 4px solid #6f42c1; display: flex; flex-direction: column; height: 600px;">
            <div style="display: flex; align-items: center; margin-bottom: 25px; flex-shrink: 0;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-right: 15px;">🛒</div>
                <div>
                    <h2 style="color: #333; font-size: 24px; font-weight: 700; margin: 0;">My Purchases</h2>
                    <p style="color: #777; font-size: 14px; margin: 5px 0 0 0;"><?= count($purchases) ?> purchase<?= count($purchases) !== 1 ? 's' : '' ?></p>
                </div>
            </div>
            
            <div style="overflow-y: auto; flex: 1;">
                <?php if (!empty($purchases)): ?>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <?php foreach ($purchases as $p): ?>
                            <li style="padding: 15px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; border-left: 3px solid #6f42c1; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none'">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                    <a href="index.php?action=show_ad&id=<?= $p['ad_id'] ?>" style="color: #333; font-weight: 600; font-size: 15px; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#6f42c1'" onmouseout="this.style.color='#333'">
                                        🎁 <?= htmlspecialchars($p['title']) ?>
                                    </a>
                                    
                                    <?php if ($p['status'] === 'pending'): ?>
                                        <a href="index.php?action=received&id=<?= $p['id'] ?>" style="padding: 8px 16px; background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); color: #fff; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 600; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 2px 6px rgba(255,193,7,0.3); white-space: nowrap;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 10px rgba(255,193,7,0.4)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 2px 6px rgba(255,193,7,0.3)'">
                                            ✓ Confirm Received
                                        </a>
                                    <?php else: ?>
                                        <span style="padding: 6px 12px; background: #d4edda; color: #155724; border-radius: 6px; font-size: 12px; font-weight: 600;">Completed</span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p style="color: #999; text-align: center; padding: 30px; font-style: italic;">No purchases yet</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

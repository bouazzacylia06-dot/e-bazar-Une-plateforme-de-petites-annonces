<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div style="max-width: 1200px; margin: 40px auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 style="color: #333; font-size: 48px; font-weight: 700; margin-bottom: 15px;">🛒 Welcome to Our Marketplace</h1>
        <p style="color: #777; font-size: 18px;">Browse categories and discover amazing deals</p>
    </div>

    <!-- Categories Section - CAROUSEL -->
    <section style="margin-bottom: 60px;">
        <h2 style="color: #333; font-size: 32px; font-weight: 700; margin-bottom: 30px; border-bottom: 3px solid #007bff; padding-bottom: 15px;">📁 Browse by Category</h2>
        
        <div style="position: relative; overflow: hidden;">
            <div style="display: flex; gap: 15px; overflow-x: auto; scroll-behavior: smooth; padding: 10px 0; scrollbar-width: thin; scrollbar-color: #007bff #f0f0f0;" class="categories-carousel">
                <?php foreach ($categories as $category): ?>
                    <a href="index.php?action=list_ads&category_id=<?= $category['id'] ?>" style="min-width: 180px; max-width: 180px; flex-shrink: 0; display: block; padding: 20px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; text-decoration: none; border-radius: 10px; text-align: center; transition: transform 0.3s, box-shadow 0.3s; box-shadow: 0 4px 12px rgba(0,123,255,0.3);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 6px 16px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,123,255,0.3)'">
                        <div style="font-size: 36px; margin-bottom: 10px;">📦</div>
                        <h3 style="margin: 0; font-size: 16px; font-weight: 600;"><?= htmlspecialchars($category['name']) ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Latest Ads Section - CAROUSEL -->
    <section>
        <h2 style="color: #333; font-size: 32px; font-weight: 700; margin-bottom: 30px; border-bottom: 3px solid #28a745; padding-bottom: 15px;">🆕 Latest Ads</h2>

<?php if (!empty($latestAds)): ?>
            <div style="position: relative; overflow: hidden;">
                <!-- Carousel Container -->
                <div style="display: flex; gap: 20px; overflow-x: auto; scroll-behavior: smooth; padding: 10px 0; scrollbar-width: thin; scrollbar-color: #007bff #f0f0f0;" class="carousel-container">
                    <?php foreach ($latestAds as $ad): ?>
                        <div style="min-width: 300px; max-width: 300px; border: 1px solid #e0e0e0; border-radius: 10px; padding: 20px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; flex-shrink: 0;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 16px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'">

                            <?php if (!empty($ad['thumbnail'])): ?>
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
            </div>            
            <style>
                /* Custom scrollbar for categories carousel */
                .categories-carousel::-webkit-scrollbar {
                    height: 8px;
                }
                .categories-carousel::-webkit-scrollbar-track {
                    background: #f0f0f0;
                    border-radius: 10px;
                }
                .categories-carousel::-webkit-scrollbar-thumb {
                    background: #007bff;
                    border-radius: 10px;
                }
                .categories-carousel::-webkit-scrollbar-thumb:hover {
                    background: #0056b3;
                }
                
                /* Custom scrollbar for ads carousel */
                .ads-carousel::-webkit-scrollbar {
                    height: 8px;
                }
                .ads-carousel::-webkit-scrollbar-track {
                    background: #f0f0f0;
                    border-radius: 10px;
                }
                .ads-carousel::-webkit-scrollbar-thumb {
                    background: #28a745;
                    border-radius: 10px;
                }
                .ads-carousel::-webkit-scrollbar-thumb:hover {
                    background: #1e7e34;
                }
            </style>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 10px; border: 2px dashed #dee2e6;">
                <div style="font-size: 64px; margin-bottom: 15px;">📭</div>
                <p style="color: #999; font-size: 18px; margin: 0;">No ads available yet</p>
            </div>
        <?php endif; ?>
    </section>

</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>

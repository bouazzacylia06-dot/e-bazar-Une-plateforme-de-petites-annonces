<div style="max-width: 900px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    
    <div style="text-align: center; margin-bottom: 40px;">
        <h2 style="color: #333; font-size: 36px; font-weight: 700; margin-bottom: 10px; border-bottom: 3px solid #007bff; padding-bottom: 15px; display: inline-block;">📁 Manage Categories</h2>
        <p style="color: #777; font-size: 15px; margin-top: 15px;">Add and view all categories</p>
    </div>

    <!-- Add Category Form -->
    <div style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); padding: 25px; border-radius: 10px; margin-bottom: 40px; border-left: 4px solid #007bff;">
        <h3 style="color: #333; font-size: 20px; font-weight: 600; margin: 0 0 20px 0;">➕ Add New Category</h3>
        
        <form method="post" style="display: flex; gap: 10px;">
            <input type="text" name="name" placeholder="Category name (e.g., Electronics, Fashion)" required style="flex: 1; padding: 14px; border: 2px solid #90caf9; border-radius: 8px; font-size: 15px; box-sizing: border-box; transition: all 0.3s; background: white;" onfocus="this.style.borderColor='#007bff'; this.style.boxShadow='0 0 0 3px rgba(0,123,255,0.1)'" onblur="this.style.borderColor='#90caf9'; this.style.boxShadow='none'">
            
            <button type="submit" style="padding: 14px 30px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: transform 0.2s, box-shadow 0.3s; box-shadow: 0 4px 12px rgba(0,123,255,0.3); white-space: nowrap;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,123,255,0.3)'">
                Add Category
            </button>
        </form>
    </div>

    <!-- Categories List -->
    <div>
        <h3 style="color: #333; font-size: 22px; font-weight: 600; margin-bottom: 20px;">📋 All Categories</h3>
        
        <?php if (!empty($categories)): ?>
            <ul style="list-style: none; padding: 0; margin: 0;">
                <?php foreach ($categories as $cat): ?>
                    <li style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 12px; border-left: 4px solid #007bff; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s;" onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'; this.style.background='#e3f2fd'" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none'; this.style.background='#f8f9fa'">
                        
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;">
                                📦
                            </div>
                            
                            <div>
                                <span style="color: #333; font-weight: 700; font-size: 18px; display: block; margin-bottom: 5px;">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </span>
                                <span style="color: #6c757d; font-size: 14px; display: flex; align-items: center; gap: 5px;">
                                    <span style="background: #007bff; color: white; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                                        <?= $cat['ad_count'] ?> ads
                                    </span>
                                </span>
                            </div>
                        </div>
                        
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 10px; border: 2px dashed #dee2e6;">
                <div style="font-size: 64px; margin-bottom: 15px;">📭</div>
                <p style="color: #999; font-size: 16px; margin: 0;">No categories yet</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Back Button -->
    <div style="margin-top: 40px; padding-top: 30px; border-top: 2px solid #e9ecef;">
        <a href="../../projetLW/public/" style="display: inline-block; padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: background 0.3s;" onmouseover="this.style.background='#5a6268'" onmouseout="this.style.background='#6c757d'">
            ← Back
        </a>
    </div>

</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>

<?php require_once __DIR__ . '/../layout/header.php'; ?>

<style>
    .scrollbar-thin::-webkit-scrollbar {
        width: 4px;
    }
    .scrollbar-thin::-webkit-scrollbar-track {
        background: #f8f9fa;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 10px;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: #a0aec0;
    }
</style>

<div style="background: #f5f7fa; min-height: 100vh; padding: 30px 20px;">
    
    <!-- Header -->
    <div style="max-width: 1300px; margin: 0 auto 30px auto;">
        <div style="background: white; padding: 25px 35px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 style="color: #2d3748; font-size: 28px; font-weight: 600; margin: 0 0 5px 0;">Admin Dashboard</h1>
                <p style="color: #718096; font-size: 14px; margin: 0;">Manage users, ads and categories</p>
            </div>
            <div style="display: flex; gap: 20px;">
                <div style="text-align: center; padding: 12px 20px; background: #f7fafc; border-radius: 8px;">
                    <div style="font-size: 20px; font-weight: 600; color: #6366f1; margin-bottom: 2px;"><?= count($users) ?></div>
                    <div style="color: #718096; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Users</div>
                </div>
                <div style="text-align: center; padding: 12px 20px; background: #f7fafc; border-radius: 8px;">
                    <div style="font-size: 20px; font-weight: 600; color: #ec4899; margin-bottom: 2px;"><?= count($ads) ?></div>
                    <div style="color: #718096; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Ads</div>
                </div>
                <div style="text-align: center; padding: 12px 20px; background: #f7fafc; border-radius: 8px;">
                    <div style="font-size: 20px; font-weight: 600; color: #10b981; margin-bottom: 2px;"><?= count($categories) ?></div>
                    <div style="color: #718096; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Categories</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div style="max-width: 1300px; margin: 0 auto; display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px;">
        
        <!-- Users Section -->
        <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0;">
                <h3 style="color: #2d3748; font-size: 16px; font-weight: 600; margin: 0;">Users Management</h3>
                <span style="padding: 4px 10px; background: #eef2ff; color: #6366f1; border-radius: 12px; font-size: 12px; font-weight: 500;"><?= count($users) ?> total</span>
            </div>
            
            <div class="scrollbar-thin" style="max-height: 400px; overflow-y: auto;">
                <?php if (empty($users)): ?>
                    <div style="text-align: center; padding: 50px 20px; color: #cbd5e0;">
                        <div style="font-size: 32px; margin-bottom: 10px; opacity: 0.5;">👤</div>
                        <p style="margin: 0; font-size: 13px;">No users found</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; background: #fafbfc; border-radius: 8px; margin-bottom: 8px; transition: all 0.2s; border: 1px solid #f0f0f0;" onmouseover="this.style.background='#f7fafc'; this.style.borderColor='#e2e8f0'" onmouseout="this.style.background='#fafbfc'; this.style.borderColor='#f0f0f0'">
                            <span style="color: #4a5568; font-size: 13px; font-weight: 500;"><?= htmlspecialchars($u['email']) ?></span>
                            <a href="index.php?action=delete_user&id=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')" style="padding: 6px 12px; background: #fee; color: #dc2626; text-decoration: none; border-radius: 6px; font-size: 11px; font-weight: 500; transition: all 0.2s; border: 1px solid #fecaca;" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee'">
                                Delete
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ads Section -->
        <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0;">
                <h3 style="color: #2d3748; font-size: 16px; font-weight: 600; margin: 0;">Ads Management</h3>
                <span style="padding: 4px 10px; background: #fdf2f8; color: #ec4899; border-radius: 12px; font-size: 12px; font-weight: 500;"><?= count($ads) ?> total</span>
            </div>
            
            <div class="scrollbar-thin" style="max-height: 400px; overflow-y: auto;">
                <?php if (empty($ads)): ?>
                    <div style="text-align: center; padding: 50px 20px; color: #cbd5e0;">
                        <div style="font-size: 32px; margin-bottom: 10px; opacity: 0.5;">📄</div>
                        <p style="margin: 0; font-size: 13px;">No ads found</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($ads as $a): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; background: #fafbfc; border-radius: 8px; margin-bottom: 8px; transition: all 0.2s; border: 1px solid #f0f0f0;" onmouseover="this.style.background='#f7fafc'; this.style.borderColor='#e2e8f0'" onmouseout="this.style.background='#fafbfc'; this.style.borderColor='#f0f0f0'">
                            <span style="color: #4a5568; font-size: 13px; font-weight: 500;"><?= htmlspecialchars($a['title']) ?></span>
                            <a href="index.php?action=delete_ad&id=<?= $a['id'] ?>" onclick="return confirm('Delete this ad?')" style="padding: 6px 12px; background: #fee; color: #dc2626; text-decoration: none; border-radius: 6px; font-size: 11px; font-weight: 500; transition: all 0.2s; border: 1px solid #fecaca;" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee'">
                                Delete
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Categories Section (Full Width) -->
    <div style="max-width: 1300px; margin: 25px auto 0 auto;">
        <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0;">
                <h3 style="color: #2d3748; font-size: 16px; font-weight: 600; margin: 0;">Categories Management</h3>
                <span style="padding: 4px 10px; background: #ecfdf5; color: #10b981; border-radius: 12px; font-size: 12px; font-weight: 500;"><?= count($categories) ?> total</span>
            </div>

            <!-- Add Category Form -->
            <form method="post" action="index.php?action=add_category" style="background: #f8fafb; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e5e7eb;">
                <div style="display: flex; gap: 12px; align-items: center;">
                    <input name="name" placeholder="New category name..." required style="flex: 1; padding: 11px 16px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; transition: all 0.2s;" onfocus="this.style.borderColor='#6366f1'; this.style.outline='none'" onblur="this.style.borderColor='#d1d5db'">
                    <button type="submit" style="padding: 11px 24px; background: #6366f1; color: white; border: none; border-radius: 6px; font-weight: 500; font-size: 13px; cursor: pointer; transition: all 0.2s; white-space: nowrap;" onmouseover="this.style.background='#4f46e5'" onmouseout="this.style.background='#6366f1'">
                        Add Category
                    </button>
                </div>
            </form>

            <!-- Categories Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 12px;">
                <?php if (empty($categories)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 50px 20px; color: #cbd5e0;">
                        <div style="font-size: 32px; margin-bottom: 10px; opacity: 0.5;">📁</div>
                        <p style="margin: 0; font-size: 13px;">No categories found</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($categories as $c): ?>
                        <form method="post" action="index.php?action=rename_category" style="background: #fafbfc; padding: 14px; border-radius: 8px; transition: all 0.2s; border: 1px solid #f0f0f0;" onmouseover="this.style.background='#f7fafc'; this.style.borderColor='#e2e8f0'" onmouseout="this.style.background='#fafbfc'; this.style.borderColor='#f0f0f0'">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input name="name" value="<?= htmlspecialchars($c['name']) ?>" required style="flex: 1; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all 0.2s;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#d1d5db'">
                                <button type="submit" style="padding: 9px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-size: 11px; font-weight: 500; cursor: pointer; transition: all 0.2s; white-space: nowrap;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                                    Rename
                                </button>
                            </div>
                        </form>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

<div style="max-width: 400px; margin: 80px auto; padding: 40px; background: #fff; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: #333; margin-bottom: 10px; font-size: 32px; font-weight: 700;">Welcome Back</h2>
        <p style="color: #777; font-size: 14px;">Login to your account</p>
    </div>

    <?php if (!empty($error)): ?>
        <div style="color: #dc3545; background: #f8d7da; padding: 12px 16px; border-radius: 6px; border-left: 4px solid #dc3545; margin-bottom: 25px; font-size: 14px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 14px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; box-sizing: border-box; transition: all 0.3s;" onfocus="this.style.borderColor='#007bff'; this.style.boxShadow='0 0 0 3px rgba(0,123,255,0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: 600; color: #555; margin-bottom: 8px; font-size: 14px;">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 14px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; box-sizing: border-box; transition: all 0.3s;" onfocus="this.style.borderColor='#007bff'; this.style.boxShadow='0 0 0 3px rgba(0,123,255,0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
        </div>

        <button type="submit" style="width: 100%; padding: 14px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: transform 0.2s, box-shadow 0.3s; box-shadow: 0 4px 12px rgba(0,123,255,0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,123,255,0.3)'">
            Login
        </button>
    </form>

    <div style="text-align: center; margin-top: 25px; padding-top: 25px; border-top: 1px solid #e0e0e0;">
        <p style="color: #777; font-size: 14px; margin-bottom: 10px;">Don't have an account?</p>
        <a href="index.php?action=register" style="color: #007bff; text-decoration: none; font-weight: 600; font-size: 15px; transition: color 0.3s;" onmouseover="this.style.color='#0056b3'; this.style.textDecoration='underline'" onmouseout="this.style.color='#007bff'; this.style.textDecoration='none'">
            Create an account →
        </a>
    </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>

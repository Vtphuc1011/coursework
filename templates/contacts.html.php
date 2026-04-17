<fieldset style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 30px; margin-bottom: 40px; background-color: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 700px; margin-left: auto; margin-right: auto;">
    <legend style="font-weight: 600; font-size: 1.4rem; color: #2c3e50; padding: 0 15px;">Get in Touch</legend>
    
    <form action="" method="post">
        
        <div class="form-group">
            <label for="name">Your Name:</label>
            <?php if (isset($_SESSION['Reviewer_Logged_In']) && $_SESSION['Reviewer_Logged_In'] === true): ?>
                <input type="text" name="name" id="name" 
                       value="<?=htmlspecialchars($_SESSION['Reviewer_Name'] ?? '', ENT_QUOTES, 'UTF-8')?>" 
                       readonly style="background-color: #e9ecef; cursor: not-allowed; color: #6c757d;">
            <?php else: ?>
                <input type="text" name="name" id="name" placeholder="Enter your full name" required>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Your Email:</label>
            <?php if (isset($_SESSION['Reviewer_Logged_In']) && $_SESSION['Reviewer_Logged_In'] === true): ?>
                <input type="email" name="email" id="email" 
                       value="<?=htmlspecialchars($_SESSION['Reviewer_Email'] ?? '', ENT_QUOTES, 'UTF-8')?>" 
                       readonly style="background-color: #e9ecef; cursor: not-allowed; color: #6c757d;">
            <?php else: ?>
                <input type="email" name="email" id="email" placeholder="Enter your email address" required>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="message">Your Message:</label>
            <textarea name="message" id="message" rows="6" required placeholder="How can we help you? Please be detailed..."></textarea>
        </div>

        <div style="text-align: center; margin-top: 25px;">
            <input type="submit" value="Send Message" class="btn btn-primary" style="padding: 12px 35px; font-size: 1.1rem;">
        </div>
    </form>
</fieldset>
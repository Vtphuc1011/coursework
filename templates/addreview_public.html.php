<div class="login-form" style="max-width: 600px;">
    <h2 style="text-align: center;">Write a Film Review</h2>
    
    <p style="text-align: center; color: #7f8c8d; margin-bottom: 20px;">
        Posting publically as: <strong style="color: #2c3e50;"><?=htmlspecialchars($_SESSION['Reviewer_Name'], ENT_QUOTES, 'UTF-8')?></strong>
    </p>

    <form action="" method="post" style="display: flex; flex-direction: column;">
        
        <label for="filmid">Select Film:</label>
        <select name="filmid" id="filmid" required style="padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">Choose a film...</option>
            <?php foreach ($films as $film): ?>
                <option value="<?=htmlspecialchars($film['id'], ENT_QUOTES, 'UTF-8')?>">
                    <?=htmlspecialchars($film['filmName'], ENT_QUOTES, 'UTF-8')?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="reviewtext">Your Review:</label>
        <textarea name="reviewtext" id="reviewtext" rows="6" required placeholder="What did you think about the movie?..." style="padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit;"></textarea>

        <input type="submit" value="Submit Review" class="btn" style="width: 100%;">
    </form>
</div>
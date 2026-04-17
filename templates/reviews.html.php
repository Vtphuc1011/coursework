<p><strong><?=$totalReviews?></strong> reviews have been submitted to the database.</p>

<form action="" method="get" style="margin-bottom: 30px; display: flex; gap: 10px; max-width: 600px;">
    
    <input type="text" name="search" placeholder="Search for a film by name..." 
           value="<?=isset($_GET['search']) ? htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8') : ''?>" 
           style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
           
    <input type="submit" value="Search" class="btn" style="width: auto;">
    
    <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
        <a href="reviews.php" class="btn btn-danger" style="text-decoration: none; line-height: 20px; padding: 10px 15px;">Clear</a>
    <?php endif; ?>
    
</form>

<?php foreach ($reviews as $review): ?>
    <div class="review-box" style="display: flex; gap: 20px; border-bottom: 1px solid #eee; padding: 15px;">
        
        <div class="film-image">
            <?php if (!empty($review['image'])): ?>
                <img src="img/<?=htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8')?>" width="100" style="border-radius: 4px;">
            <?php else: ?>
                <div style="width: 100px; height: 140px; background: #f0f0f0; text-align: center; line-height: 140px;">No Image</div>
            <?php endif; ?>
        </div>

        <div class="review-text">
            <strong>Film: <?=htmlspecialchars($review['filmName'], ENT_QUOTES, 'UTF-8')?></strong>
            <p><?=htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')?></p>
            <small>By: <?=htmlspecialchars($review['name'], ENT_QUOTES, 'UTF-8')?> on <?=$review['reviewdate']?></small>
        </div>
        
    </div>
<?php endforeach; ?>
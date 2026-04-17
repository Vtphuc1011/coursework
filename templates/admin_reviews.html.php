<p><strong><?=$totalReviews?></strong> reviews have been submitted to the database.</p>

<?php foreach ($reviews as $review): ?>
    <div class="review-box" style="display: flex; gap: 20px; border-bottom: 1px solid #eee; padding: 15px;">
        
        <div class="film-image">
            <?php if (!empty($review['image'])): ?>
                <img src="../img/<?=htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8')?>" width="100" style="border-radius: 4px;">
            <?php else: ?>
                <div style="width: 100px; height: 140px; background: #f0f0f0; text-align: center; line-height: 140px;">No Image</div>
            <?php endif; ?>
        </div>

        <div class="review-text">
            <strong>Film: <?=htmlspecialchars($review['filmName'], ENT_QUOTES, 'UTF-8')?></strong>
            <p><?=htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')?></p>
            <small>By: <?=htmlspecialchars($review['name'], ENT_QUOTES, 'UTF-8')?> on <?=$review['reviewdate']?></small>

            <div class="admin-action-buttons">
    
    <a href="editreview.php?id=<?=$review['id']?>" class="btn btn-primary btn-sm">Edit</a>
    
    <form action="deletereview.php" method="post">
        <input type="hidden" name="id" value="<?=$review['id']?>">
        <input type="submit" value="Delete" class="btn btn-danger btn-sm">
    </form>
    
</div>
        </div>
        
    </div>
<?php endforeach; ?>
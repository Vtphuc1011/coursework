<form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="filmid" value="<?=htmlspecialchars($film['id'], ENT_QUOTES, 'UTF-8')?>">
    
    <input type="hidden" name="oldImage" value="<?=htmlspecialchars($film['image'], ENT_QUOTES, 'UTF-8')?>">

    <label for="filmName">Edit film name:</label>
    <input type="text" name="filmName" id="filmName" 
           value="<?=htmlspecialchars($film['filmName'], ENT_QUOTES, 'UTF-8')?>" required>

    <label for="year">Edit release year:</label>
    <input type="number" name="year" id="year" min="1888" max="2030"
           value="<?=htmlspecialchars($film['year'], ENT_QUOTES, 'UTF-8')?>" required>

    <label>Current Poster:</label>
    <div style="margin: 10px 0;">
        <?php if (!empty($film['image'])): ?>
            <img src="../img/<?=htmlspecialchars($film['image'], ENT_QUOTES, 'UTF-8')?>" width="120" style="border: 1px solid #ddd; padding: 5px;">
        <?php else: ?>
            <p>No image uploaded.</p>
        <?php endif; ?>
    </div>

    <label for="filmImage">Change Poster (leave blank to keep current):</label>
    <input type="file" name="filmImage" id="filmImage" accept="image/*">

    <div style="margin-top: 20px;">
        <input type="submit" name="submit" value="Save Changes">
        <a href="films.php" style="margin-left: 10px; text-decoration: none; color: #666;">Cancel</a>
    </div>
</form>
<form action="" method="post" enctype="multipart/form-data">

    <div class="form-group">
        <label for="filmName">Film Name:</label>
        <input type="text" name="filmName" id="filmName" required>
    </div>
    
    <div class="form-group">
        <label for="year">Year:</label>
        <input type="number" name="year" id="year" required>
    </div>
    
    <div class="form-group">
        <label for="filmImage">Poster Image:</label>
        <input type="file" name="filmImage" id="filmImage" accept="image/*" required style="padding: 10px 0;">
    </div>
    
    <input type="submit" value="Add Film" class="btn btn-success">

</form>

<hr>

<table>
    <thead>
        <tr>
            <th>Poster</th>
            <th>Film Name</th>
            <th>Year</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($films as $film): ?>
        <tr>
            <td>
                <?php if (!empty($film['image'])): ?>
                    <img src="../img/<?=htmlspecialchars($film['image'], ENT_QUOTES, 'UTF-8')?>" width="80">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td><?=htmlspecialchars($film['filmName'], ENT_QUOTES, 'UTF-8')?></td>
            <td><?=htmlspecialchars($film['year'], ENT_QUOTES, 'UTF-8')?></td>
            
            <td>
    <div class="admin-action-buttons">
        
        <a href="editfilms.php?id=<?=$film['id']?>" class="btn btn-primary btn-sm">Edit</a>

        <form action="deletefilms.php" method="post" style="margin: 0;">
            <input type="hidden" name="id" value="<?=$film['id']?>">
            
            <input type="submit" value="Delete" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this film?')">
        </form>
        
    </div>
</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
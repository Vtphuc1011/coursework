<form action="" method="post">
    
    <div class="form-group">
        <label for="reviewtext">Type your review here:</label>
        <textarea name="reviewtext" id="reviewtext" rows="5" required placeholder="Write something insightful..."></textarea>
    </div>

    <div class="form-group">
        <label for="userid">Select Author:</label>
        <select name="userid" id="userid" required>
            <option value="">-- Select a user --</option>
            <?php foreach ($users as $user): ?>
                <option value="<?=htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8')?>">
                    <?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="filmid">Select Film:</label>
        <select name="filmid" id="filmid" required>
            <option value="">-- Select a film --</option>
            <?php foreach ($films as $film): ?>
                <option value="<?=htmlspecialchars($film['id'], ENT_QUOTES, 'UTF-8')?>">
                    <?=htmlspecialchars($film['filmName'], ENT_QUOTES, 'UTF-8')?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <input type="submit" name="submit" value="Add Review" class="btn btn-success">
</form>
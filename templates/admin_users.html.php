<fieldset style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 25px; margin-bottom: 40px; background-color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <legend style="font-weight: 600; font-size: 1.3rem; color: #2c3e50; padding: 0 15px;">Add New User</legend>
    
    <form action="" method="post">
        
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required placeholder="Enter full name">
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required placeholder="Enter email address">
        </div>
        
        <input type="submit" value="Add User" class="btn btn-success">
    </form>
</fieldset>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $user): ?>
    <tr>
        <td style="font-weight: 500; color: #34495e;"><?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')?></td>
        
        <td><?=htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8')?></td>
        
        <td>
            <div class="admin-action-buttons">
                <a href="editusers.php?id=<?=$user['id']?>" class="btn btn-primary btn-sm">Edit</a>
                
                <form action="deleteusers.php" method="post" style="margin: 0;">
                    <input type="hidden" name="id" value="<?=$user['id']?>">
                    <input type="submit" value="Delete" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                </form>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
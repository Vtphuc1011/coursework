<form action="" method="post">
    <input type="hidden" name="userid" value="<?=htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8')?>">

    <label for="name">Edit user name:</label>
    <input type="text" name="name" id="name" 
           value="<?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')?>" required>

    <label for="email">Edit email address:</label>
    <input type="email" name="email" id="email" 
           value="<?=htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8')?>" required>

    <input type="submit" name="submit" value="Save Changes">
</form>
<form action="" method="post">
    <input type="hidden" name="reviewid" value="<?=$review['id']?>">

    <label for="reviewtext">Edit your review here:</label>
    <textarea name="reviewtext" rows="3" cols="40">
        <?=htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')?> </textarea>

    <input type="submit" name="submit" value="Save changes">
</form>
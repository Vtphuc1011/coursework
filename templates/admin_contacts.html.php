<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Name</th>
            <th>Email</th>
            <th style="width: 40%;">Message</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($contacts as $contact): ?>
        <tr>
            <td style="white-space: nowrap; color: #7f8c8d; font-size: 0.9em;">
                <?=htmlspecialchars($contact['contact_date'], ENT_QUOTES, 'UTF-8')?>
            </td>
            
            <td style="font-weight: 500; color: #34495e;">
                <?=htmlspecialchars($contact['name'], ENT_QUOTES, 'UTF-8')?>
            </td>
            
            <td>
                <a href="mailto:<?=htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8')?>" style="color: #3498db; text-decoration: none;">
                    <?=htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8')?>
                </a>
            </td>
            
            <td style="line-height: 1.5; color: #555; font-size: 0.95em;">
                <?=nl2br(htmlspecialchars($contact['message'], ENT_QUOTES, 'UTF-8'))?>
            </td>
            
            <td>
                <div class="admin-action-buttons">
                    <form action="" method="post" onsubmit="return confirm('Are you sure you want to delete this message?');" style="margin: 0;">
                        <input type="hidden" name="id" value="<?=$contact['id']?>">
                        <input type="submit" value="Delete" class="btn btn-danger btn-sm">
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
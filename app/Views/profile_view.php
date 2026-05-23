<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CI4 Profile Picture & Paging</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f7f6; }
        .container { display: flex; gap: 40px; }
        .form-section, .list-section { background: white; padding: 25px; border-radius: 8px; width: 50%; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; }
        img { max-width: 50px; height: 50px; object-fit: cover; border-radius: 50%; }
        .pagination { display: flex; list-style: none; gap: 8px; padding: 0; margin-top: 20px; }
        .pagination a { text-decoration: none; padding: 8px 12px; border: 1px solid #007bff; color: #007bff; border-radius: 4px; transition: 0.2s; }
        .pagination a:hover { background-color: #007bff; color: white; }
        .pagination .active a { background-color: #007bff; color: white; }
        .error { color: #d9534f; background: #fdf7f7; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .success { color: #5cb85c; background: #f4fdf4; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        input[type="text"], input[type="file"] { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; box-sizing: border-box; }
        button { background-color: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <h1>User Profile System</h1>

    <div class="container">
        <div class="form-section">
            <h2>1. Create Upload Form</h2>
            
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="error"><?= implode('<br>', session()->getFlashdata('errors')) ?></div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="error"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('/upload') ?>" method="post" enctype="multipart/form-data">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="avatar">Profile Picture (PNG, JPG):</label>
                <input type="file" id="avatar" name="avatar" required>
                
                <button type="submit">Upload Profile</button>
            </form>
        </div>

        <div class="list-section">
            <h2>3. Paginate User List</h2>
            
            <form action="<?= base_url('/') ?>" method="get" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search by name..." value="<?= esc(isset($_GET['search']) ? $_GET['search'] : '') ?>" style="margin-bottom: 0;">
                <button type="submit">Search</button>
                <?php if(isset($_GET['search'])): ?>
                    <a href="<?= base_url('/') ?>" style="padding: 10px; text-decoration: none; color: #d9534f;">Clear</a>
                <?php endif; ?>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Avatar</th>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($users)): ?>
                        <?php foreach($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td>
                                    <?php if($user['avatar']): ?>
                                        <img src="<?= base_url($user['avatar']) ?>" alt="Avatar">
                                    <?php else: ?>
                                        <span style="color: #999; font-size: 0.9em;">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($user['name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center;">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="margin-top: 15px;">
                <?= $pager->links() ?> 
            </div>
        </div>
    </div>

</body>
</html>
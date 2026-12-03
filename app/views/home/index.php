<form id="user-form">
    <label for="username">Tên</label>
    <input id="username" type="text" required>

    <label for="email">Email</label>
    <input id="email" type="email" required>

    <button type="submit">Nộp</button>
</form>

<script>
document.getElementById('user-form').addEventListener('submit', function (event) {
    event.preventDefault();

    const username = encodeURIComponent(
        document.getElementById('username').value.trim()
    );
    const email = encodeURIComponent(
        document.getElementById('email').value.trim()
    );

    const url =
        '/MVC%20tu%20code%20tay/Public/home/create/' +
        username + '/' + email;

    window.location.href = url;
});
</script>
<label for="search">Tìm kiếm người dùng:</label>
<label for="user-id">Tìm kiếm theo ID:</label>
<form action="/MVC%20tu%20code%20tay/Public/home/find/" method="GET">
    <input id="user-id" type="number" name="id" value="<?= htmlspecialchars($_GET['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập ID người dùng">
    <input id="search" type="text" name="search" placeholder="Tìm kiếm người dùng" value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Tìm kiếm</button>
</form>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên người dùng</th>
            <th>Email</th>
            <th>Thao tác</th>
        </tr>
    </thead>

    <tbody>
    <?php if (count($data['users']) === 0): ?>
         <tr><td colspan="4">Không tìm thấy người dùng nào.</td></tr>
    <?php else: ?>
        <?php foreach ($data['users'] as $user): ?>
            <tr>
                <td><?= $user->id ?></td>
                <td><?= htmlspecialchars($user->username, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <form method="GET"
                          action="/MVC%20tu%20code%20tay/Public/home/edit/<?= (int) $user->id ?>">
                        <button type="submit">Sửa</button>
                    </form>

                    <form method="POST"
                          action="/MVC%20tu%20code%20tay/Public/home/delete/<?= (int) $user->id ?>"
                          onsubmit="return confirm('Bạn có chắc muốn xóa user này?')">
                        <button type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
</table>
<?php if ($data['currentPage'] > 1): ?>
    <a href="?search=<?= urlencode($_GET['search'] ?? '') ?>&page=<?= $data['currentPage'] - 1 ?>">Trước</a>
<?php endif; ?>
<form method="GET">
    <input
        type="hidden"
        name="search"
        value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <label for="page">Trang</label>
    <input
        id="page"
        type="number"
        name="page"
        value="<?= (int) $data['currentPage'] ?>"
        min="1"
        max="<?= (int) $data['totalPages'] ?>"
    >
    <span>/ <?= (int) $data['totalPages'] ?></span>
    <button type="submit">Đi</button>
</form>
<?php if ($data['currentPage'] < $data['totalPages']): ?>
    <a href="?search=<?= urlencode($_GET['search'] ?? '') ?>&page=<?= $data['currentPage'] + 1 ?>">Sau</a>
<?php endif; ?>
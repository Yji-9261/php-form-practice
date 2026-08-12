<?php

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録</title>
</head>

<body>
    <h2>ユーザー登録(1/3)入力</h2>
    <form action="confirm.php" method="POST">
        <p>
            <label>
                お名前:
                <input type="text" name="input_name" required>
            </label>
        </p>

        <p>
            <label>
                メールアドレス:
                <input type="email" name="input_email" required>
            </label>
        </p>

        <p>
            <label>
                年齢:
                <input type="number" name="input_age" required>
            </label>
        </p>
        <br>
        <button type="submit">確認画面へ</button>
    </form>
</body>

</html>
<?php
$name = htmlspecialchars($_POST["input_name"], ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($_POST["input_email"], ENT_QUOTES, "UTF-8");
$age = htmlspecialchars($_POST["input_age"], ENT_QUOTES, "UTF-8");
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>確認画面</title>

    <style>
        .container {
            display: flex;
            padding: 100px;
        }
    </style>
</head>

<body>
    <h2>ユーザー登録(2/3)確認</h2>
    <p>以下の内容で登録します。よろしいですか？</p>

    <form action="complete.php" method="POST">
        <p>お名前: <?php echo $name ?></p>
        <p>メールアドレス: <?php echo $email ?></p>
        <p>年齢: <?php echo $age ?></p>
        <br>
        <button type="button" onclick="history.back()">戻る</button>
        <button type="submit">登録する</button>

        <input type="hidden" name="input_name" value=<?php echo $name ?>>
        <input type="hidden" name="input_email" value=<?php echo $email ?>>
        <input type="hidden" name="input_age" value=<?php echo $age ?>>
    </form>
</body>

</html>
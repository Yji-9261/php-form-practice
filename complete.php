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
    <title>登録完了</title>
</head>

<body>
    <h2>ユーザー登録(3/3)完了</h2>
    <p><?php echo $name ?>さん、登録が完了しました！</p>
    <p>確認メールを <?php echo $email ?> に送信しました。</p>
    <br>
    <button type="button" onclick="location.href='input.php'">最初に戻る</button>
</body>

</html>
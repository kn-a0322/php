<?php

$status_codes = [
    200 => 'OK',
    404 => 'Not Found',
    301 => 'Moved Permanently',
    500 => 'Internal Server Error',
    403 => 'Forbidden'
];

$random_keys = array_rand($status_codes, 3);

$options_list = [];
foreach ($random_keys as $key) {
    $options_list[] = $status_codes[$key];
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>practice</title>
</head>
<body>
    <form action="result.php" method="post" class="quiz-form">
        <?php foreach($options_list as $code): ?>
            <div class="quiz-form__item">
                <input type="radio" name="code"  id="code-<?php echo $code ?>" value="<?php echo $code; ?>">
            <label for="code-<?php echo $code; ?>"><?php echo $code; ?></label>
        </div>
        <?php endforeach; ?>
            <br />
        <button type="submit">解答</button>
    </form>
</body>
</html>


.quiz-form{
    max-width: 300px
    margin: 0 auto;
}

<?php
// Defaults
$min = 1;
$max = 100;
$number = null;
$color = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $min = (int) $_POST['min'];
    $max = (int) $_POST['max'];

    // Random number
    $number = random_int($min, $max);

    // Random hex color
    $color = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Random Number & Color Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>🎲 Random Generator</h1>
        <p>Generate a random number and a random color in one click.</p>

        <form method="POST">
            <label for="min">Min number:</label>
            <input type="number" name="min" id="min" value="<?= htmlspecialchars($min) ?>" required>

            <label for="max">Max number:</label>
            <input type="number" name="max" id="max" value="<?= htmlspecialchars($max) ?>" required>

            <button type="submit">Generate</button>
        </form>

        <?php if ($number !== null): ?>
            <div class="result">
                <h2>Your Random Number: <span><?= $number ?></span></h2>

                <h2>Your Random Color:</h2>
                <div class="color-box" style="background-color: <?= $color ?>;"></div>
                <p class="color-code"><?= $color ?></p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
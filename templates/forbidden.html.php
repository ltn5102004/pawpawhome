<?php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Security check failed | PawsHome</title>
    <link rel="stylesheet" href="<?=asset('css/style.css', $base)?>">
    <link rel="icon" href="<?=asset('images/logo.svg', $base)?>" type="image/svg+xml">
</head>

<body>
    <main id="main" class="container">
        <section class="panel narrow center">
            <h1>Security check failed</h1>
            <p class="alert alert-error" role="alert">The form could not be sent because its security token was missing
                or out of date (for example, the page was open for a long time). Nothing has been changed.</p>
            <p><a class="btn" href="<?=html($back)?>">Go back and try again</a></p>
        </section>
    </main>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?= htmlspecialchars($title) ?></title>
</head>

<body>

    <h1><?= htmlspecialchars($title) ?></h1>

    <p>MVC APPLICATION IS RUNNING SUCCESSFULLY.</p>

    <hr>

    <p>
        Request successfully passed through:
    </p>

    <ol>
        <li>public/index.php</li>
        <li>App.php</li>
        <li>Router.php</li>
        <li>HomeController.php</li>
        <li>Controller.php</li>
        <li>home/index.php</li>
    </ol>

</body>

</html>
<form method="post" action="/submit">
    <?= csrf_field() ?>

    <input type="text" name="username">
    <button type="submit">Submit</button>
</form>
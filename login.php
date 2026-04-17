<?php if (isset($error)) echo $error; ?>

<form method="POST" action="index.php?action=login_process">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>
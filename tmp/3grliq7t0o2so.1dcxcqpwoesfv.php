<div class="connexion-container" style="text-align:center; margin-top:50px;">
    <h2>Connexion</h2>

    <form method="POST" action="/connexion">
        <div>
            <label>Nom d'utilisateur :</label>
            <input type="text" name="username" required>
        </div>

        <div>
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Se connecter</button>
    </form>

    <?php if ($error): ?>
        <p style="color:red;"><?= ($error) ?></p>
    <?php endif; ?>
</div>

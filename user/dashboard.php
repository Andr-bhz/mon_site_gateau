<?php
session_start();
@$admin =$_SESSION['vue_admin'];
@$nom =htmlspecialchars($_POST['name']);
@$email=htmlspecialchars($_POST['email']);


if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(empty($nom)) {
        $nom =" la case du nom est vide  . <br>" ;
        $nom = "veuiller entrer le nom";
    }
    else{
        $nom = test_input($_POST['name']);
    }
    if(empty($email)){
        $email =  "la case de l'email est vide " . " <br>";
        $email ="veuiller remplir l'email";
    }  
    else{
        $email = test_input($_POST['email']);    }
}
else{
    echo 'impossible de lire la page' == 403 ;
}
// foreach ($user as $key => $value) {
//     'admin' .  'open' ;
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="./assets/dash.css">
</head>
<body>
  <div class="login">
<form action="user.php " method="POST" class="group-Form" id="Formulaire" >
   <div>
        <label for="">Nom:</label> <button class="bbtn" id="bbtn">🌑/☀️</button>
        <input type="text" name="name" id="name" placeholder="Entrer votre nom" required >
        <span class="error.name"> <?= @$error_nom ; ?></span>
    </div>
    <div>
        <label for="">Email:</label>
        <input type="text" name="email" id="email" placeholder="Entrer votre email" required>
        <span class="error.email"><?= @$error_nom ?></span>
    </div>
    <div class="password-vue">
        <label for="">Password:</label>
        <input type="password" name="password" id="password" placeholder="Entrer votre mot de pass">
        <button type="button" id="togglePassword" aria-label="Afficher le mot de passe" required>👁️</button>
    </div>
        <input type="checkbox" name="box" id="box" class="box">
        <button type="submit" class="send">Envoyer</button>  
    </form>
</div>
<script>
    const bbtn = document.getElementById('bbtn');
    bbtn.addEventListener('click',() => {
        document.body.classList.toggle('dark-mode');
    })
    if(bbtn ,'click',() => {
         alert('bienvenue');
    }) {
     
    }
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        // Alterne entre 'password' et 'text'
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        
        // Change l'icône selon l'état
        this.textContent = isPassword ? '👁️' : '👀👤';
    });
</script>
</body>
</html>
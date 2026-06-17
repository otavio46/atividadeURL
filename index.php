<?php
if(isset($_POST['imagem'])) {
    $url = $_POST['imagem'];
  
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST">
    <input type="text" name="imagem" placeholder=''>
    <button>enviar</button>
</form> 
<img src="<?= $url ?>?>" alt="img"> 


</body>
</html>

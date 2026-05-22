<?php
echo "Bolo de Caneca de Chocolate (Pronto em 3 minutos, sem sujeira).

Ingredientes:
1 ovo

3 colheres (sopa) de leite

2 colheres (sopa) de óleo

2 colheres (sopa) de açúcar

3 colheres (sopa) de chocolate em pó

4 colheres (sopa) de farinha de trigo

1 colher (café) de fermento em pó

Modo de Preparo:
Na própria caneca (com capacidade para 300ml ou mais), bata bem o ovo com um garfo.

Adicione o leite, o óleo, o açúcar e o chocolate. Misture bem.

Junte a farinha e o fermento, mexendo delicadamente até a massa ficar lisa.

Leve ao micro-ondas em potência alta por 3 minutos.";
$host = 'db';
$user = 'root';
$pass = '1234';
$db = 'meubanco';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
die("Erro: " . $conn->connect_error);
}
echo "!";
?>
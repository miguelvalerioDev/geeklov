<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome           = trim($_POST['nome'] ?? '');
    $idade          = (int) ($_POST['idade'] ?? 0);
    $email          = trim($_POST['email'] ?? '');
    $senha          = $_POST['senha'] ?? '';
    $filme_favorito = trim($_POST['filme'] ?? '');
    $estilo_musica  = trim($_POST['musica'] ?? '');
    $livro_favorito = trim($_POST['livro'] ?? '');
    $serie_anime    = trim($_POST['serie'] ?? '');
    $bio            = trim($_POST['bio'] ?? '');

    if (empty($nome) || empty($email) || empty($senha) || $idade < 18) {
        die("Preencha os campos obrigatórios corretamente. <a href='index.html'>Voltar</a>");
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nome, idade, email, senha, filme_favorito, estilo_musica, livro_favorito, serie_anime, bio) 
                VALUES (:nome, :idade, :email, :senha, :filme, :musica, :livro, :serie, :bio)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome'   => $nome,
            ':idade'  => $idade,
            ':email'  => $email,
            ':senha'  => $senhaHash,
            ':filme'  => $filme_favorito,
            ':musica' => $estilo_musica,
            ':livro'  => $livro_favorito,
            ':serie'  => $serie_anime,
            ':bio'    => $bio
        ]);

        echo "<!DOCTYPE html>
        <html lang='pt-BR'>
        <head><meta charset='UTF-8'><title>Cadastro Concluído</title></head>
        <body style='font-family: sans-serif; text-align: center; padding: 50px; background: #f8f9fa;'>
            <h1 style='color: #ff4b6e;'>Player 1 cadastrado com sucesso! ❤️🤓</h1>
            <p>Seu DNA cultural já está no banco de dados do <strong>Geeklove</strong>.</p>
            <a href='index.html' style='display:inline-block; margin-top:20px; padding:10px 20px; background:#ff4b6e; color:#fff; text-decoration:none; border-radius:8px;'>Voltar ao cadastro</a>
        </body>
        </html>";

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "Este e-mail já está cadastrado! <a href='index.html'>Tentar novamente</a>";
        } else {
            echo "Erro ao salvar: " . $e->getMessage();
        }
    }
} else {
    header("Location: index.html");
    exit;
}
?>
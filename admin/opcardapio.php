<?php
require 'config.php';

if (!empty($_POST['txt_cardapio'])) {
    $cardapio = $_POST['txt_cardapio'];
    $foto = $_FILES['file_foto']['name'];
    $foto = str_replace(" ", "", $foto);

    $foto_temp  = $_FILES['file_foto']['tmp_name'];
    $destino = "img/$foto";
    // echo "Cardapio $cardapio <br> Foto $foto";
}

// Cadastrar
if (isset($_GET['acao']) && $_GET['acao'] == 'cadastrar') {
    if (move_uploaded_file($foto_temp, $destino)) {
        $insert = $db->prepare("INSERT INTO cardapios (cardapio, foto) VALUES (?, ?)");
        $insert->bindValue(1, $cardapio);
        $insert->bindValue(2, $foto);
        $insert->execute();

        header("Location: pgcardapio.php");
    }
}

// Excluir
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    // echo 'Cardapio excluido ID: '. $_GET['id'] .'<br>';
    // echo 'Foto excluida: '.$_GET['foto'];


    $id = $_GET['id'];
    $foto = $_GET['foto'];

    $del = $db->prepare('DELETE FROM cardapios WHERE idcardapio = ?');
    $del->bindValue(1, $id);
    $del->execute();

    unlink("./img/$foto");

    header('Location: pgcardapio.php');
}

// Editar
if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {

    $id = $_GET['id'];
    $fotodb = $_GET['foto'];

    if ($_FILES['file_foto']['size'] == 0) {
        // echo 'Sem foto';
        $edit = $db->prepare('UPDATE cardapios SET cardapio = ? WHERE idcardapio = ?');
        $edit->bindValue(1, $cardapio);
        $edit->bindValue(2, $id);
        $edit->execute();

        header('Location: pgcardapio.php');
    } else {
        // echo 'Tem foto';
        unlink("./img/$fotodb");

        if (move_uploaded_file($foto_temp, $destino)) {
            $edit = $db->prepare("UPDATE cardapios SET cardapio = ?, foto = ? WHERE idcardapio = ?");
            $edit->bindValue(1, $cardapio);
            $edit->bindValue(2, $foto);
            $edit->bindValue(3, $id);
            $edit->execute();

            header("Location: pgcardapio.php");
        }
    }
}

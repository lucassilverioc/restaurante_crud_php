<?php
require 'menu.php';
require 'config.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-3">
        <!-- Botão Modal Cadastro - Inicio -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalCadastrar">
            Adicionar Prato
        </button>

        <!-- Modal Cadastro -->
        <div class="modal fade" id="ModalCadastrar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Cadastro de Pratos</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form action="opprato.php?acao=cadastrar" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Prato</label>
                                <input type="text" class="form-control" placeholder="Digite o nome do Prato" name="txt_prato" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Selecione o Cardápio</label>
                                <select class="form-select" name="txt_cardapio">
                                    <?php

                                    $sql = $db->query('SELECT * FROM cardapios ORDER BY cardapio');
                                    while ($linha = $sql->fetch(PDO::FETCH_ASSOC)) {
                                    ?>

                                        <option value="<?php echo $linha['idcardapio']; ?>"><?php echo $linha['cardapio']; ?></option>

                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto</label>
                                <input class="form-control" type="file" name="file_foto" required>
                            </div>


                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Cadastrar</button>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </div>


        <!-- Listagem - Inicio -->

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Prato</th>
                    <th scope="col">Cardápio</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Ação</th>
                </tr>
            </thead>
            <tbody>

                <?php

                $lista = $db->query('SELECT p.idprato, p.prato, p.foto, c.cardapio, c.idcardapio FROM pratos p INNER JOIN cardapios c ON p.idcardapio = c.idcardapio');
                while ($linha = $lista->fetch(PDO::FETCH_ASSOC)) {

                ?>

                    <tr>
                        <th scope="row"><?php echo $linha['idprato'] ?></th>
                        <td><?php echo $linha['prato'] ?></td>
                        <td><?php echo $linha['cardapio'] ?></td>
                        <td><img src="./img/<?php echo $linha['foto'] ?>" width="100px"></td>
                        <td>

                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalEditar<?php echo $linha['idprato']; ?>">
                                Editar
                            </button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#ModalExcluir<?php echo $linha['idprato']; ?>">
                                Excluir
                            </button>

                        </td>
                    </tr>

                    <!-- Modal Excluir Inicio -->

                    <div class="modal fade" id="ModalExcluir<?php echo $linha['idprato']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Deseja excluir o Prato?</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body mx-auto">
                                    <a href="opprato.php?acao=excluir&id=<?php echo $linha['idprato']; ?>&foto=<?php echo $linha['foto']; ?>" class="btn btn-danger">Sim</a>
                                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Não</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Excluir Fim -->


                    <!-- Modal Editar Inicio -->

                    <div class="modal fade" id="ModalEditar<?php echo $linha['idprato']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edição de Pratos</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">

                                    <form action="opprato.php?acao=editar&id=<?php echo $linha['idprato'] ?>&foto=<?php echo $linha['foto'] ?>" method="post" enctype="multipart/form-data">

                                        <div class="mb-3">
                                            <label class="form-label">Prato</label>
                                            <input type="text" class="form-control" value="<?php echo $linha['prato']; ?>" name="txt_prato" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Selecione o Cardápio</label>
                                            <select class="form-select" name="txt_cardapio">
                                                <?php

                                                $sql = $db->query('SELECT * FROM cardapios ORDER BY cardapio');
                                                while ($linhac = $sql->fetch(PDO::FETCH_ASSOC)) {

                                                if($linha['idcardapio'] == $linhac['idcardapio']){
                                                ?>

                                                    <option value="<?php echo $linhac['idcardapio']; ?>" selected><?php echo $linhac['cardapio']; ?></option>

                                                <?php 

                                                    } else {
                                                    
                                                ?>

                                                <option value="<?php echo $linhac['idcardapio']; ?>"><?php echo $linhac['cardapio']; ?></option>

                                                <?php }} ?>

                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Foto</label>
                                            <input class="form-control" type="file" name="file_foto">
                                        </div>


                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Cadastrar</button>
                                        </div>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Modal Editar Fim -->

                <?php }; ?>
            </tbody>
        </table>



        <!-- Listagem - FIM -->

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
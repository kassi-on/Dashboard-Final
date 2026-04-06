<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
     <div class="dashboard-container">
        <?php include 'menu.php'; ?> 
    <main>
        <section class="card-form">
    <div class="form-header">
        <h2>Novas Postagens</h2>
        <p>Preencha os dados abaixo para registrar um novo acesso.</p>
    </div>

    <form action="insere-usuario.php" method="POST">
        <div class="form-group">
            <label for="nome">Título</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Nome do Título" required>
        </div>

        <div class="form-group">
            <label for="nome">Conteúdo</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Nome do Conteúdo" required>
        </div>

        <div class="form-row">
            <div class="form-group flex-1">
                <label for="nome">Categorias</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Nome da Categorias" required>
            </div>
            <div class="form-group flex-1">
                <label for="nivel">Status</label>
                <select id="nivel" name="nivel">
                    <option value="1">Ativo</option>
                    <option value="2">Inativo</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Finalizar Cadastro</button>
            <a href="postagens.php" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</section>

</main>
</div>
</body>
</html>
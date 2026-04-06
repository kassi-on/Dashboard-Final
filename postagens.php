<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postagens</title>
    
<link rel="stylesheet" href="dash.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="tabelas.css">
<link rel="stylesheet" href="btn.css">

</head>
<body>
    
 <div class="dashboard-container">
     <?php include 'menu.php'; ?> 
<main>
    <div class= "header-content">
        <div class="header-title">
        <h2>Gestão de Postagens</h2>
        <p>Vizualize e gerencie as postagens...</p>
    </div>
        <a href="cad-post.php" class="btnadd"><i class="fa-solid fa-plus"></i> Adicionar Postagens</a>
    </div>
        <div class="table-responsive"> 
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titulo</th>
                    <th>Conteudo</th>
                    <th>Categoria</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>01</td>
                    <td>Nova IA do momento</td>
                    <td>IA de tradução</td>
                    <td>Novidades</td>
                    <td><span class="badge ativo">Ativo</span></td>
                    <td><button class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button class="btn-icon"><i class="fa-solid fa-trash"></i></button>
                        <button class="btn-icon"><i class="fa-solid fa-eye"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>02</td>
                    <td>Crise no Mercado de Hardware</td>
                    <td>Investimento</td>
                    <td>Novidades</td>
                    <td><span class="badge inativo">Inativo</span></td>
                    <td><button class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button class="btn-icon"><i class="fa-solid fa-trash"></i></button>
                        <button class="btn-icon"><i class="fa-solid fa-eye"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>
</div>
<?php include 'rodape.php'; ?>
</body>
</html>
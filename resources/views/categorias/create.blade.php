<!DOCTYPE html>
<html>
<head>
    <title>Nova Categoria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Criar Categoria</h2>

    <form method="POST" action="/categorias">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nome:</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <button class="btn btn-success">Salvar</button>
        <a href="/categorias" class="btn btn-secondary">Voltar</a>
    </form>
</div>

</body>
</html>

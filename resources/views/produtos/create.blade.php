<!DOCTYPE html>
<html>
<head>
    <title>Novo Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Criar Produto</h2>

    <form method="POST" action="/produtos" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nome:</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço:</label>
            <input type="number" step="0.01" name="preco" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Categoria:</label>
            <select name="categoria_id" class="form-control">
                <option value="">Selecione</option>
                @foreach($categorias as $c)
                    <option value="{{ $c->id }}">{{ $c->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagem (PNG ou JPG):</label>
            <input type="file" name="imagem" class="form-control">
        </div>

        <button class="btn btn-success">Salvar</button>
        <a href="/produtos" class="btn btn-secondary">Voltar</a>
    </form>
</div>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Editar Produto</h2>

    <form method="POST" action="/produtos/{{ $produto->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nome:</label>
            <input type="text" name="nome" class="form-control" value="{{ $produto->nome }}" required>
        </div>

        <div class="mb-3">
            <label>Preço:</label>
            <input type="number" step="0.01" name="preco" class="form-control" value="{{ $produto->preco }}" required>
        </div>

        <div class="mb-3">
            <label>Categoria:</label>
            <select name="categoria_id" class="form-control">
                <option value="">Selecione</option>
                @foreach($categorias as $c)
                    <option value="{{ $c->id }}"
                        @if($produto->categoria_id == $c->id) selected @endif>
                        {{ $c->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Imagem atual:</label><br>
            @if($produto->imagem)
                <img src="/storage/{{ $produto->imagem }}" width="120">
            @else
                <p>Sem imagem</p>
            @endif
        </div>

        <div class="mb-3">
            <label>Nova imagem (opcional):</label>
            <input type="file" name="imagem" class="form-control">
        </div>

        <button class="btn btn-primary">Atualizar</button>
        <a href="/produtos" class="btn btn-secondary">Voltar</a>
    </form>
</div>

</body>
</html>

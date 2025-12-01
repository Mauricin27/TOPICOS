<!DOCTYPE html>
<html>
<head>
    <title>Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Produtos</h2>

    <a href="/produtos/create" class="btn btn-primary mb-3">Novo Produto</a>
    <a href="/categorias" class="btn btn-secondary mb-3">Ir para Categorias</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Imagem</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Categoria</th>
            <th>Ações</th>
        </tr>
        </thead>

        <tbody>
        @foreach ($produtos as $p)
            <tr>
                <td>
                    @if($p->imagem)
                        <img src="/storage/{{ $p->imagem }}" width="70">
                    @else
                        Sem imagem
                    @endif
                </td>

                <td>{{ $p->nome }}</td>
                <td>R$ {{ number_format($p->preco, 2, ',', '.') }}</td>
                <td>{{ $p->categoria->nome ?? 'Sem categoria' }}</td>

                <td>
                    <a href="/produtos/{{ $p->id }}/edit" class="btn btn-warning btn-sm">Editar</a>

                    <form method="POST" action="/produtos/{{ $p->id }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Excluir produto?')">Excluir</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>
</div>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Categorias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Categorias</h2>

    <a href="/categorias/create" class="btn btn-primary mb-3">Nova Categoria</a>
    <a href="/produtos" class="btn btn-secondary mb-3">Ir para Produtos</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(isset($ultimaCategoria))
        <div class="alert alert-info">
            Última categoria acessada: <strong>{{ $ultimaCategoria }}</strong>
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($categorias as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->nome }}</td>
                <td>
                    <a href="/categorias/{{ $cat->id }}/edit" class="btn btn-warning btn-sm">Editar</a>

                    <form method="POST" action="/categorias/{{ $cat->id }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Excluir categoria?')">Excluir</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

</body>
</html>

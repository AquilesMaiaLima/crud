<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-top: 30px;
        }
        .btn-center {
            text-align: center;
        }
        a, .btn-delete {
            display: inline-block;
            margin: 0 5px;
            padding: 8px 16px;
            background: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.2s;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }
        a.btn-edit {
            background: #f1c40f;
            color: #333;
        }
        a.btn-edit:hover {
            background: #d4ac0d;
        }
        .btn-delete {
            background: #e74c3c;
        }
        .btn-delete:hover {
            background: #c0392b;
        }
        ul {
            max-width: 500px;
            margin: 30px auto;
            padding: 0;
            list-style: none;
        }
        li {
            background: #fff;
            margin-bottom: 10px;
            padding: 15px 20px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 18px;
        }
    </style>
</head>
<body>
    <h1>listagem de produtos</h1>
    <div class="btn-center">
        <a href="{{ route('produtos.create') }}">Cadastrar novo produto</a>
    </div>
    <ul>
        @foreach($produtos as $produto)
            <li>
                {{ $produto->nome }} - R$ {{ $produto->valor }}
                <a href="{{ route('produtos.edit', $produto->id) }}" class="btn-edit">Editar</a>
                <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" onclick="return confirm('Tem certeza que deseja deletar?')">Deletar</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
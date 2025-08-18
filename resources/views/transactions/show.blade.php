<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Transação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title text-center mb-4">Detalhes da Transação</h4>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item">
                        <div class="fw-bold">Valor:</div>
                        <span>R$ {{ number_format($transaction->value, 2, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-bold">CPF:</div>
                        <span>{{ $transaction->user->cpf }}</span>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-bold">Status:</div>
                        <span>{{ $transaction->status }}</span>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-bold">Data de Criação:</div>
                        <span>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</span>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-bold">Usuário:</div>
                        <span>{{ $transaction->user->name }}</span>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-bold">Documento:</div>
                        @if($transaction->document)
                            <a href="{{ asset('storage/' . $transaction->document) }}" target="_blank" class="btn btn-sm btn-info">Ver Documento</a>
                        @else
                            <span class="text-danger">Nenhum documento anexado.</span>
                        @endif
                    </li>
                </ul>

                <div class="d-grid gap-2 mt-4">
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Voltar para a Lista</a>
                    <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta transação?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100 mt-2">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
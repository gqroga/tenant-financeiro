<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Transação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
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
                <h4 class="card-title text-center mb-4">Editar Transação</h4>

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('transactions.update', $transaction->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                    <div class="mb-3">
                        <label for="cpf" class="form-label">CPF do Portador</label>
                        <input type="text" class="form-control" id="cpf" name="cpf" value="{{ $transaction->cpf }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome do Usuário</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $transaction->user->name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="value" class="form-label">Valor da Transação (R$)</label>
                        <input type="number" step="0.01" class="form-control" id="value" name="value" value="{{ $transaction->value }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="document" class="form-label">Documento (PDF ou Imagem)</label>
                        <input type="file" class="form-control" id="document" name="document">
                            @error('document')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            @if($transaction->document)
                                <small class="form-text text-muted">Documento atual: <a href="{{ asset('storage/' . $transaction->document) }}" target="_blank">Ver</a></small>
                            @else
                                <small class="form-text text-muted text-danger">Nenhum documento anexado.</small>
                            @endif
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Em processamento" {{ $transaction->status == 'Em processamento' ? 'selected' : '' }}>Em processamento</option>
                            <option value="Aprovada" {{ $transaction->status == 'Aprovada' ? 'selected' : '' }}>Aprovada</option>
                            <option value="Negada" {{ $transaction->status == 'Negada' ? 'selected' : '' }}>Negada</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Voltar para a Lista</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
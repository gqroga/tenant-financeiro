<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        .sidebar {
            width: 250px;
            height: calc(100vh - 66px);
            background-color: #000000;
            color: white;
            padding-top: 20px;
        }
        .sidebar-brand {
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 20px;
        }
        .main-content {
            flex-grow: 1;
        }
    </style>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand me-3" href="#">
                <img src="{{ asset('images/logo.png') }}" alt="Logo da Aplicação" style="width: 40px; height: 40px;">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <a href="{{ route('transactions.create') }}" class="btn btn-dark me-2">Criar Transação</a>
            </div>            
        </div>
    </nav>

    <div class="d-flex">
        <nav class="sidebar d-flex flex-column">
            <div class="sidebar-brand">Transação</div>
            <ul class="nav flex-column sidebar-nav">
            </ul>

            <div class="mt-auto p-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Sair</button>
                </form>
            </div>
        </nav>

        <div class="container-fluid py-4 main-content">
            <h1 class="mb-4">Transações</h1>
            <div class="card p-4 shadow-sm">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Buscar..." aria-label="Buscar" aria-describedby="search-btn" id="searchInput">
                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </button>
                </div>
    
                <ul class="list-group list-group-flush" id="transactionsList">
                    @foreach($transactions as $transaction)
                    <li class="list-group-item">
                        <div class="row align-items-center">
                            <a href="{{ route('transactions.show', $transaction->id) }}" class="col-10 text-decoration-none text-dark">
                                <span class="fw-bold">R$ {{ number_format($transaction->value, 2, ',', '.') }}</span> - {{ $transaction->status }}
                                <div class="text-muted small">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</div>
                            </a>
                            <div class="col-2 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="dropdownMenuButton_{{ $transaction->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16">
                                            <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton_{{ $transaction->id }}">
                                        <li><a class="dropdown-item" href="{{ route('transactions.show', $transaction->id) }}">Ver</a></li>
                                        <li><a class="dropdown-item" href="{{ route('transactions.edit', $transaction->id) }}">Editar</a></li>
                                        <li>
                                            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta transação?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item">Excluir</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

<script>
    const searchInput = document.getElementById('searchInput');
    const transactionsList = document.getElementById('transactionsList');
    const listItems = transactionsList.getElementsByTagName('li');

    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();

        for (let i = 0; i < listItems.length; i++) {
            const item = listItems[i];
            const text = item.textContent || item.innerText;

            if (text.toLowerCase().indexOf(filter) > -1) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }
        }
    });

    </script>
</body>
</html>
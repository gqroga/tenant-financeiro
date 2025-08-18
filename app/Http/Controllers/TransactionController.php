<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transactions.index', [
            'transactions' => $transactions,
        ]);
    }

    public function create(): View
    {
        return view('transactions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'value' => ['required', 'numeric', 'min:0'],
            'cpf' => ['required', 'string', 'max:14'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'status' => ['required', 'string', 'in:Em processamento,Aprovada,Negada'],
        ], [
            'document.mimes' => 'O documento deve ser um arquivo do tipo: pdf, jpg, jpeg ou png.',
            'document.max' => 'O tamanho do documento não pode ser superior a 4MB.',
        ]);

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('documents', 'public');
        }

        Transaction::create([
            'user_id' => Auth::id(),
            'value' => $request->value,
            'cpf' => $request->cpf,
            'document' => $documentPath,
            'status' => $request->status,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transação criada com sucesso!');
    }

    public function show(Transaction $transaction): View
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return view('transactions.show', [
            'transaction' => $transaction,
        ]);
    }

    public function edit(Transaction $transaction): View
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return view('transactions.edit', [
            'transaction' => $transaction,
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'value' => ['required', 'numeric', 'min:0'],
            'cpf' => ['required', 'string', 'max:14'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'status' => ['required', 'string', 'in:Em processamento,Aprovada,Negada'],
        ], [
            'document.mimes' => 'O documento deve ser um arquivo do tipo: pdf, jpg, jpeg ou png.',
            'document.max' => 'O tamanho do documento não pode ser superior a 4MB.',
        ]);

        $documentPath = $transaction->document;
        if ($request->hasFile('document')) {
            if ($documentPath) {
                Storage::disk('public')->delete($documentPath);
            }
            $documentPath = $request->file('document')->store('documents', 'public');
        }

        $transaction->update([
            'value' => $request->value,
            'cpf' => $request->cpf,
            'document' => $documentPath,
            'status' => $request->status,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transação atualizada com sucesso!');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transação excluída com sucesso!');
    }
}

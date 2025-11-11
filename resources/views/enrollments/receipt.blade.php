@extends('layouts.app')

@section('content')
    <div class="receipt-container">

        <header class="receipt-header">
            <h1 class="receipt-title">Reçu Officiel de Paiement</h1>
            <p class="receipt-meta">
                <strong>Référence du Reçu :</strong> {{ $payment->reference ?? 'N/A' }}<br>
                <strong>Date d'Émission :</strong> {{ now()->format('d/m/Y H:i') }}
            </p>
        </header>

        <hr class="separator-bold">

        <div class="receipt-details">
            <div class="academy-info">
                <h3>Académie de Langues</h3>
                <p>Gestion des Inscriptions</p>
                </div>
            
            <div class="student-info">
                <h3>Informations Étudiant</h3>
                <p><strong>Nom :</strong> {{ $enrollment->student->full_name }}</p>
                <p><strong>Niveau :</strong> {{ $enrollment->level->name }}</p>
            </div>
        </div>

        <hr>

        <h3 class="section-subtitle">Situation Financière du Module</h3>
        <div class="financial-summary">
            <div>
                <p>Frais du module :</p>
                <span class="currency-amount total-fee">{{ number_format($enrollment->fee_total, 0, ',', ' ') }} FCFA</span>
            </div>
            <div>
                <p>Montant Total Payé :</p>
                <span class="currency-amount total-paid">{{ number_format($enrollment->paid(), 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="remaining-balance">
                <p>Reste dû :</p>
                <span class="currency-amount balance">{{ number_format($enrollment->remaining(), 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        <hr>

        <h3 class="section-subtitle">Détails des Transactions</h3>
        <table class="data-table receipt-table">
            <thead>
                <tr>
                    <th style="width: 30%;">Date du Paiement</th>
                    <th style="width: 20%;">Type / Réf.</th>
                    <th style="width: 50%; text-align: right;">Montant Payé</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($enrollment->payments as $p)
                    <tr>
                        <td>{{ $p->paid_at->format('d/m/Y') }}</td>
                        <td>{{ $p->reference ?? 'Espèces' }}</td>
                        <td class="text-right amount-cell">{{ number_format($p->amount, 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="text-right summary-label">TOTAL PAYÉ AUJOURD'HUI/À CE JOUR :</td>
                    <td class="text-right amount-cell total-paid-footer">
                        {{ number_format($enrollment->payments->sum('amount'), 0, ',', ' ') }} FCFA
                    </td>
                </tr>
            </tfoot>
        </table>

        <footer class="receipt-footer">
            <p>Merci pour votre paiement. Conservez ce reçu pour vos dossiers.</p>
            <div class="signature-line">Signature : _________________________</div>
        </footer>

    </div>

    <div class="print-actions no-print">
        <button class="btn btn-primary" onclick="window.print()">
            &#x1F5B6; Imprimer le Reçu
        </button>
    </div>
@endsection

@push('styles')
<style>
    /* ---------------------------------- */
    /* STYLES GÉNÉRAUX ET IMPRESSION */
    /* ---------------------------------- */
    body {
        background: #f8fafc; /* Rendu plus propre */
    }

    .receipt-container {
        max-width: 800px;
        margin: 30px auto;
        padding: 30px;
        background: #fff;
        border: 1px solid #ccc;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
        /* Règle de flexbox pour aligner le bouton d'impression */
    }
    
    .print-actions {
        max-width: 800px;
        margin: 15px auto;
        text-align: center;
    }

    /* Optimisation pour l'impression */
    @media print {
        .receipt-container {
            margin: 0;
            border: none;
            box-shadow: none;
            padding: 0;
        }
        .no-print {
            display: none !important;
        }
    }

    /* ---------------------------------- */
    /* COMPOSANTS DU REÇU */
    /* ---------------------------------- */
    .receipt-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .receipt-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--color-primary, #0056b3);
        margin: 0;
        text-transform: uppercase;
    }

    .receipt-meta {
        text-align: right;
        font-size: 0.9rem;
        color: #4b5563;
    }

    .separator-bold {
        border: 0;
        height: 2px;
        background-color: var(--color-primary, #0056b3);
        margin: 20px 0;
    }
    
    .section-subtitle {
        font-size: 1.1rem;
        margin-top: 25px;
        margin-bottom: 10px;
        color: #1f2937;
    }

    /* Détails Client/Académie */
    .receipt-details {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 20px;
    }
    
    .receipt-details h3 {
        font-size: 1.1rem;
        margin-top: 0;
        padding-bottom: 5px;
        border-bottom: 1px dashed #ccc;
    }

    /* Résumé Financier */
    .financial-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 20px;
        padding: 15px 0;
        text-align: center;
    }

    .financial-summary p {
        margin: 0 0 5px 0;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .currency-amount {
        font-size: 1.4rem;
        font-weight: 700;
        font-family: monospace, sans-serif;
    }
    
    .total-fee, .total-paid {
        color: #3b82f6; /* Bleu informatif */
    }

    .remaining-balance .currency-amount {
        color: #b91c1c; /* Rouge pour le solde dû */
    }
    
    /* Style du tableau */
    .receipt-table th, .receipt-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #e5e7eb;
    }

    .amount-cell {
        font-weight: 600;
        font-family: monospace, sans-serif;
    }

    .receipt-table tfoot td {
        border-top: 2px solid #ccc;
        font-weight: 700;
        padding-top: 15px;
        background-color: #f7f9fb;
    }
    
    .summary-label {
        color: #1f2937;
        font-size: 1.1em;
    }

    .total-paid-footer {
        font-size: 1.2em;
        color: var(--color-primary, #0056b3);
    }

    /* Pied de page du Reçu */
    .receipt-footer {
        text-align: center;
        margin-top: 50px;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .signature-line {
        margin-top: 30px;
        font-weight: 600;
    }
</style>
@endpush
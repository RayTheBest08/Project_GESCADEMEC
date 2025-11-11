@extends('layouts.app')

@section('content')
  <style>
        /* Classe générale pour aligner le texte à droite (nécessaire pour les nombres) */
        .text-right {
            text-align: right !important;
            font-family: monospace, sans-serif; /* Police monospaced pour aligner les chiffres */
        }
        
        /* Classe pour centrer les entiers */
        .text-center {
            text-align: center !important;
        }

        /* Mise en évidence du montant payé */
        .amount-paid {
            color: #059669; /* Vert pour le revenu positif */
            font-weight: 600;
        }
        
        /* Style pour la ligne de totalisation */
        .report-summary {
            background-color: #e0f2f1; /* Fond très clair pour la ligne de total */
            border-top: 2px solid #0d9488 !important;
        }

        .report-summary td {
            padding-top: 12px;
            padding-bottom: 12px;
        }
        
        .total-amount {
            font-size: 1.2em; /* Taille plus grande pour le total */
            font-weight: 900 !important;
        }

        /* Style pour le message d'absence de données */
        .info-message {
            background: #e0f2fe; /* Bleu pâle informatif */
            border: 1px solid #3b82f6;
            color: #1e40af;
            padding: 15px;
            border-radius: var(--radius-default);
            margin: 20px 0;
            font-weight: 600;
            display: inline-block;
        }
    </style>
    <div class="header-section" style="display: flex; justify-content: space-between; align-items: center;">
        <h2 class="section-title">Rapport — Cumul des paiements par niveau</h2>
        <button onclick="window.print()" class="btn btn-light no-print" title="Imprimer le rapport">
            &#x1F5B6; Imprimer
        </button>
    </div>

    <table class="data-table report-table">
        <thead>
            <tr>
                <th style="width: 40%;">Niveau</th>
                <th style="width: 25%; text-align: center;"># Inscriptions</th>
                <th style="width: 35%; text-align: right;">Total payé</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $r)
                <tr>
                    <td>{{ $r->name }}</td>
                    <td class="text-center">{{ $r->enrollments_count }}</td>
                    <td class="text-right amount-paid">{{ number_format($r->total_paid, 0, ',', ' ') }} FCFA</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">
                        <div class="flash-message info-message">
                            &#x2139; Aucune donnée d'inscription disponible pour ce rapport.
                        </div>
                    </td>
                </tr>
            @endforelse
            
            @if(count($rows) > 0)
            <tr class="report-summary">
                <td colspan="2" class="text-right" style="font-weight: 700; font-size: 1.1em;">
                    TOTAL GÉNÉRAL :
                </td>
                <td class="text-right amount-paid total-amount">
                    <strong>{{ number_format($rows->sum('total_paid'), 0, ',', ' ') }} FCFA</strong>
                </td>
            </tr>
            @endif
        </tbody>
    </table>

@endsection
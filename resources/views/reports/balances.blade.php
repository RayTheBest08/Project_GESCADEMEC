@extends('layouts.app')

@section('content')

 <style>
        /* Définition des variables de base (à adapter si nécessaire dans layout.app) */
        :root {
            --color-primary: #3498db;
            --color-primary-dark: #2980b9;
            --color-primary-light: #ecf0f1;
            --color-success-bg: #ecfdf5;
            --color-success-border: #10b981;
            --color-success-text: #065f46;
            --color-danger-text: #b91c1c;
            --radius-default: 8px;
            --color-border: #e5e7eb;
        }

        /* En-tête du Rapport */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--color-border);
        }

        /* ---------------------------------- */
        /* STYLE DE TABLEAU GENERAL */
        /* ---------------------------------- */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            background: #fff;
            border-radius: var(--radius-default);
            overflow: hidden; /* Pour que border-radius s'applique */
        }

        .data-table th, .data-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #f1f1f1;
            vertical-align: middle;
            font-size: 0.95em;
        }

        .data-table thead th {
            background-color: var(--color-primary-light);
            color: var(--color-primary-dark);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85em;
            letter-spacing: 0.5px;
        }

        .data-table tbody tr:hover {
            background-color: #fafafa;
        }

        /* ---------------------------------- */
        /* ALIGNEMENTS ET FORMATAGE DES CHIFFRES */
        /* ---------------------------------- */
        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        /* S'assurer que les colonnes monétaires sont en monospace pour un alignement parfait */
        .currency-header {
            text-align: right;
        }
        
        .currency-cell {
            font-family: 'Consolas', 'Courier New', monospace; 
            font-weight: 500;
        }

        /* Mise en évidence du solde restant (Alert) */
        .balance-remaining {
            color: var(--color-danger-text); /* Rouge pour le solde dû */
            font-size: 1.1em;
            font-weight: 800 !important;
        }
        
        .paid-amount {
            color: #166534; /* Vert foncé pour les montants payés */
        }

        /* Liens dans le tableau */
        .table-link {
            color: var(--color-primary);
            text-decoration: none;
            transition: color 0.2s;
        }

        .table-link:hover {
            color: var(--color-primary-dark);
            text-decoration: underline;
        }

        /* Style pour le message de succès (tableau vide) */
        .success-message {
            background: var(--color-success-bg);
            border: 1px solid var(--color-success-border);
            color: var(--color-success-text);
            padding: 20px;
            border-radius: var(--radius-default);
            margin: 20px 0;
            font-weight: 600;
            font-size: 1.1em;
            line-height: 1.5;
        }

        .no-print {
            display: inline-block;
            margin-left: 10px;
            cursor: pointer;
        }

        /* ---------------------------------- */
        /* STYLE POUR L'IMPRESSION */
        /* ---------------------------------- */
        @media print {
            .no-print {
                display: none !important;
            }

            .data-table {
                box-shadow: none;
                border: 1px solid #000;
            }

            .data-table th, .data-table td {
                padding: 8px 6px;
                font-size: 0.9em;
                border-color: #666;
            }
        }
    </style>
    <div class="header-section report-header">
        <h2 class="section-title">Inscriptions non soldées — Soldes restants</h2>
        <button onclick="window.print()" class="btn btn-primary print-button no-print" title="Imprimer le rapport">
            &#x1F5B6; Imprimer le rapport
        </button>
    </div>

    <table class="data-table report-table">
        <thead>
            <tr>
                <th style="width: 25%;">Étudiant</th>
                <th style="width: 15%;">Niveau</th>
                <th class="text-right currency-header" style="width: 15%;">Frais Totaux</th>
                <th class="text-right currency-header" style="width: 15%;">Montant Payé</th>
                <th class="text-right currency-header" style="width: 15%;">Solde Restant</th>
                <th class="text-center" style="width: 15%;">Fin de Module</th>
            </tr>
        </thead>
        <tbody>
            @forelse($enrollments as $e)
                <tr>
                    <td><a href="{{ route('students.show', $e->student) }}" class="table-link">{{ $e->student->full_name }}</a></td>
                    <td>{{ $e->level->name }}</td>
                    
                    <td class="text-right currency-cell">{{ number_format($e->fee_total, 0, ',', ' ') }} FCFA</td>
                    <td class="text-right currency-cell paid-amount">{{ number_format($e->paid(), 0, ',', ' ') }} FCFA</td>
                    
                    <td class="text-right balance-remaining currency-cell">
                        <strong>{{ number_format($e->remaining(), 0, ',', ' ') }} FCFA</strong>
                    </td>
                    
                    <td class="text-center">{{ $e->end_date->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        <div class="flash-message success-message">
                            &#x2705; Toutes les inscriptions sont actuellement soldées, bravo !
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @push('styles')
   
    @endpush
@endsection

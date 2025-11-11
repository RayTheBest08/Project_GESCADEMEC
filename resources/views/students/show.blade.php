@extends('layouts.app')

@section('content')
<style>
    /* ---------------------------------- */
    /* STRUCTURE ET EN-TÊTE */
    /* ---------------------------------- */
    .student-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .student-contact-info {
        font-size: 1.1em;
        color: #555;
        margin-top: -5px;
    }
    
    .section-subtitle {
        margin-top: 30px;
        margin-bottom: 15px;
        font-size: 1.3rem;
        color: var(--color-primary-dark, #1f2937);
        border-bottom: 1px solid #ccc;
        padding-bottom: 5px;
    }
    
    /* ---------------------------------- */
    /* TABLEAU DES INSCRIPTIONS */
    /* ---------------------------------- */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        background: #fff;
    }

    .data-table th, .data-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .data-table thead th {
        background-color: var(--color-primary-light, #f1f5f9);
        color: #333;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9em;
    }

    /* Alignement des nombres pour les rapports */
    .text-right {
        text-align: right !important;
    }
    .text-center {
        text-align: center !important;
    }

    .currency-cell {
        font-family: monospace, sans-serif; /* Assure l'alignement décimal */
        font-weight: 500;
    }

    .remaining-alert {
        color: #c0392b; /* Rouge pour le solde dû */
        font-weight: 700 !important;
    }

    .btn-info {
        background-color: var(--color-info, #3498db);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.85em;
        transition: background-color 0.2s;
    }

    /* ---------------------------------- */
    /* SECTION BESOINS (NOTES) */
    /* ---------------------------------- */
    .need-item {
        display: flex;
        align-items: baseline;
        padding: 8px 0;
        border-bottom: 1px dotted #e0e0e0;
        margin-bottom: 5px;
    }
    
    .need-date {
        margin-right: 15px;
        font-weight: 600;
        font-size: 0.85rem;
        background-color: var(--color-info-light, #eaf2f8);
        color: var(--color-info-dark, #2980b9);
        padding: 4px 8px;
        border-radius: 4px;
        white-space: nowrap;
    }
    
    .need-content {
        flex-grow: 1;
        font-style: italic;
        color: #333;
    }

    .no-data-text, .info-message {
        padding: 15px;
        background: #f7f7f7;
        border-radius: 8px;
        color: #666;
        text-align: center;
        margin-top: 15px;
    }
</style>
    <div class="header-section student-header">
        <div class="title-block">
            <h2 class="section-title">{{ $student->full_name }}</h2>
            <p class="student-contact-info">
                Email: <strong>{{ $student->email ?? '—' }}</strong> | 
                Tél: <strong>{{ $student->phone ?? '—' }}</strong>
            </p>
        </div>

        <div class="action-buttons no-print">
            <a href="{{ route('students.index') }}" class="btn btn-light">&#x2190; Retour à la liste</a>
            {{-- <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary">&#x270E; Modifier</a> --}}
        </div>
    </div>

    <hr/>
    
    <h3 class="section-subtitle">Historique des Inscriptions</h3>
    
    <table class="data-table student-enrollments-table">
        <thead>
            <tr>
                <th style="width: 25%;">Niveau</th>
                <th style="width: 10%; text-align: center;">Début</th>
                <th style="width: 10%; text-align: center;">Fin</th>
                <th style="width: 15%; text-align: right;">Frais Totaux</th>
                <th style="width: 15%; text-align: right;">Payé</th>
                <th style="width: 15%; text-align: right;">Restant</th>
                <th style="width: 10%;"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($student->enrollments as $e)
                <tr>
                    <td class="enrollment-level-name">{{ $e->level->name }}</td>
                    <td class="text-center">{{ $e->start_date->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $e->end_date->format('d/m/Y') }}</td>
                    
                    <td class="text-right currency-cell">{{ number_format($e->fee_total, 0, ',', ' ') }} FCFA</td>
                    <td class="text-right currency-cell">{{ number_format($e->paid(), 0, ',', ' ') }} FCFA</td>
                    <td class="text-right currency-cell @if($e->remaining() > 0) remaining-alert @endif">
                        <strong>{{ number_format($e->remaining(), 0, ',', ' ') }} FCFA</strong>
                    </td>
                    
                    <td class="text-center">
                        <a class="btn btn-sm btn-info" href="{{ route('enrollments.show', $e) }}">Détails</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center info-message">
                        Aucune inscription enregistrée pour cet étudiant.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr/>

    <h3 class="section-subtitle">Besoins / Remarques</h3>
    
    @forelse($student->needs as $n)
        <div class="need-item">
            <span class="need-date badge-info">{{ $n->created_at->format('d/m/Y') }}</span>
            <span class="need-content">{{ $n->content }}</span>
        </div>
    @empty
        <p class="no-data-text">Aucun besoin ou remarque enregistré pour cet étudiant.</p>
    @endforelse
@endsection

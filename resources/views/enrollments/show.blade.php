@extends('layouts.app')

@section('content')
    <h2>Détails inscription</h2>

    <p><strong>Étudiant:</strong> {{ $enrollment->student->full_name }}</p>
    <p><strong>Niveau:</strong> {{ $enrollment->level->name }}</p>
    <p><strong>Dates:</strong> {{ $enrollment->start_date->format('d/m/Y') }} → {{ $enrollment->end_date->format('d/m/Y') }}
        @php $days = $enrollment->daysRemaining(); @endphp
        <span class="badge">{{ $days >= 0 ? "$days jours restants" : 'Terminé' }}</span>
    </p>
    <p><strong>Frais:</strong> {{ number_format($enrollment->fee_total, 0, ',', ' ') }} FCFA</p>
    <p><strong>Payé:</strong> {{ number_format($enrollment->paid(), 0, ',', ' ') }} FCFA</p>
    <p><strong>Reste:</strong> {{ number_format($enrollment->remaining(), 0, ',', ' ') }} FCFA</p>

    <div class="no-print" style="margin:10px 0;">
        <a class="btn btn-light" href="{{ route('enrollments.receipt', $enrollment) }}" target="_blank">Imprimer un reçu</a>
    </div>

    <h3>Paiements</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Montant</th>
                <th>Référence</th>
            </tr>
        </thead>
        <tbody>
            @forelse($enrollment->payments as $p)
                <tr>
                    <td>{{ $p->paid_at->format('d/m/Y') }}</td>
                    <td>{{ number_format($p->amount, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $p->reference }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Aucun paiement.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-print" style="margin-top:16px;">
        <form method="post" action="{{ route('payments.store') }}"
            style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
            @csrf
            <input type="hidden" name="enrollment_id" value="{{ $enrollment->id }}">
            <div>
                <label>Date</label>
                <input type="date" name="paid_at" required value="{{ now()->toDateString() }}">
            </div>
            <div>
                <label>Montant (FCFA)</label>
                <input type="number" step="0.01" name="amount" required>
            </div>
            <div>
                <label>Référence</label>
                <input name="reference">
            </div>
            <div style="align-self:end;">
                <button class="btn btn-primary">Ajouter paiement</button>
            </div>
        </form>
    </div>
@endsection

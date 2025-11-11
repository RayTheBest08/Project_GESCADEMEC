@extends('layouts.app')

@section('content')
<style>
    :root{
        --bg: #ffffff;
        --muted: #6b7280;
        --border: #e6e9ef;
        --accent: #0f172a;
        --primary: #0b67d0;
        --success: #10b981;
        --radius: 10px;
        --spacing-sm: 8px;
        --spacing-md: 14px;
    }

    /* Scope à ce formulaire (sélecteur générique pour cette page) */
    form[action*="enrollments"]{
        background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(250,250,252,0.9));
        border: 1px solid var(--border);
        padding: 18px;
        border-radius: var(--radius);
        box-shadow: 0 6px 20px rgba(15,23,42,0.06);
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
    }

    /* Grid: override inline grid with responsive modern layout */
    form[action*="enrollments"] > div[style*="grid"]{
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px !important;
        align-items: start;
    }

    /* Responsive stack */
    @media (max-width:880px){
        form[action*="enrollments"] > div[style*="grid"]{
            grid-template-columns: 1fr !important;
        }
    }

    /* Labels */
    form[action*="enrollments"] label{
        display:block;
        font-size: 0.9rem;
        color: var(--muted);
        margin-bottom: 6px;
        font-weight: 600;
    }

    /* Inputs / select / textarea */
    form[action*="enrollments"] input[type="text"],
    form[action*="enrollments"] input[type="date"],
    form[action*="enrollments"] input[type="number"],
    form[action*="enrollments"] textarea,
    form[action*="enrollments"] select,
    form[action*="enrollments"] input,
    form[action*="enrollments"] textarea{
        width:100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg);
        color: #0f172a;
        font-size: 0.95rem;
        box-shadow: inset 0 1px 2px rgba(16,24,40,0.02);
        transition: box-shadow .15s ease, border-color .12s ease, transform .06s ease;
        box-sizing: border-box;
    }

    form[action*="enrollments"] textarea{
        min-height: 100px;
        resize: vertical;
        padding-top: 10px;
    }

    form[action*="enrollments"] input:focus,
    form[action*="enrollments"] textarea:focus,
    form[action*="enrollments"] select:focus{
        outline: none;
        border-color: rgba(11,103,208,0.85);
        box-shadow: 0 4px 14px rgba(11,103,208,0.08);
        transform: translateY(-1px);
    }

    /* Small helper for the grid full-width area (notes) */
    form[action*="enrollments"] > div[style*="grid"] > div[style*="grid-column"]{
        grid-column: 1 / -1;
    }

    /* Buttons */
    .btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding: 10px 14px;
        border-radius: 10px;
        font-weight:600;
        cursor:pointer;
        border: 1px solid transparent;
        text-decoration:none;
    }

    .btn-primary{
        background: var(--primary);
        color: #fff;
        box-shadow: 0 6px 18px rgba(11,103,208,0.14);
        border-color: rgba(11,103,208,0.95);
    }

    .btn-primary:hover{
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(11,103,208,0.18);
        opacity: 0.98;
    }

    /* Flash message spacing (keeps existing class) */
    .flash, .alert, .flash-message{
        border-radius: 10px;
        padding: 12px 14px;
        font-weight:600;
    }
</style>
    <h2>Nouvelle inscription</h2>
    <form method="post" action="{{ route('enrollments.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label>Étudiant</label>
                <select name="student_id" required>
                    <option value="">-- choisir --</option>
                    @foreach ($students as $s)
                        <option value="{{ $s->id }}">{{ $s->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Niveau</label>
                <select name="level_id" id="level_id" required>
                    <option value="">-- choisir --</option>
                    @foreach ($levels as $l)
                        <option value="{{ $l->id }}" data-fee="{{ $l->default_fee }}">{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Date de début</label>
                <input type="date" name="start_date" required>
            </div>
            <div>
                <label>Date de fin</label>
                <input type="date" name="end_date" required>
            </div>
            <div>
                <label>Frais du module (FCFA)</label>
                <input type="number" step="0.01" name="fee_total" id="fee_total" required>
            </div>
            <div>
                <label>Paiement initial (optionnel)</label>
                <input type="number" step="0.01" name="initial_payment">
            </div>
            <div>
                <label>Date paiement initial</label>
                <input type="date" name="initial_paid_at">
            </div>
            <div>
                <label>Référence</label>
                <input name="reference">
            </div>
            <div style="grid-column:1 / -1;">
                <label>Notes</label>
                <textarea name="notes"></textarea>
            </div>
        </div>
        <div style="margin-top:12px;">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>

    <script>
        document.getElementById('level_id').addEventListener('change', function() {
            const fee = this.selectedOptions[0]?.getAttribute('data-fee');
            if (fee) document.getElementById('fee_total').value = fee;
        });
    </script>
@endsection
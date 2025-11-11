@extends('layouts.app')

@section('content')
<style>
    .needs-create-page { font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }
    .needs-create-page h2 { margin: 0 0 14px 0; color: #0f172a; font-size: 1.25rem; font-weight: 700; }
    /* .needs-create-page form {
        background: linear-gradient(180deg,#fff,#fbfdff);
        border: 1px solid #e6e9ef;
        padding: 18px;
        border-radius: 10px;
        box-shadow: 0 8px 30px rgba(15,23,42,0.04);
        max-width: 700px;
    } */
    .needs-create-page form > div[style*="grid"] {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        align-items: start;
    }
    @media (max-width:880px){
        .needs-create-page form > div[style*="grid"]{ grid-template-columns: 1fr; }
    }
    .needs-create-page label {
        display:block;
        margin-bottom:6px;
        font-weight:700;
        color:#6b7280;
        font-size:0.97rem;
    }
    .needs-create-page select,
    .needs-create-page textarea {
        width:100%;
        padding:10px 12px;
        border-radius:8px;
        border:1px solid #e6e9ef;
        background:#fff;
        color:#0f172a;
        font-size:0.97rem;
        box-sizing:border-box;
        box-shadow:inset 0 1px 2px rgba(16,24,40,0.02);
        transition: box-shadow .12s, border-color .12s, transform .06s;
    }
    .needs-create-page textarea{ min-height:90px; resize:vertical; }
    .needs-create-page select:focus,
    .needs-create-page textarea:focus {
        outline:none;
        border-color: #0b67d0;
        box-shadow: 0 6px 22px rgba(11,103,208,0.06);
        transform: translateY(-1px);
    }
    .needs-create-page .btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:10px 14px;
        border-radius:10px;
        font-weight:700;
        cursor:pointer;
        border:1px solid transparent;
        text-decoration:none;
    }
    .needs-create-page .btn-primary{
        background: #0b67d0;
        color:#fff;
        border-color: rgba(11,103,208,0.95);
        box-shadow: 0 10px 24px rgba(11,103,208,0.10);
    }
    .needs-create-page .btn-primary:hover{ transform: translateY(-2px); }
    @media print { .needs-create-page form { box-shadow:none; border:none; background:transparent; } }
</style>

<div class="needs-create-page">
    <h2>Nouveau besoin</h2>
    <form method="post" action="{{ route('needs.store') }}">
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
            <div style="grid-column:1 / -1;">
                <label>Besoin</label>
                <textarea name="content" required></textarea>
            </div>
        </div>
        <div style="margin-top:12px;">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection

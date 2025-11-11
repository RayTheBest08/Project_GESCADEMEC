// ...existing code...
@extends('layouts.app')

@section('content')
<style>
    :root{
        --bg: #ffffff;
        --muted: #6b7280;
        --accent: #0f172a;
        --primary: #0b67d0;
        --border: #e6e9ef;
        --radius: 10px;
        --gap: 12px;
    }

    /* Scoped CSS — n'affecte que ce formulaire */
    form[action*="levels"]{
        background: linear-gradient(180deg,#fff,#fbfdff);
        border: 1px solid var(--border);
        padding: 18px;
        border-radius: var(--radius);
        box-shadow: 0 8px 30px rgba(15,23,42,0.04);
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        max-width: 900px;
    }

    form[action*="levels"] > div[style*="grid"]{
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--gap);
        align-items: start;
    }

    @media (max-width:880px){
        form[action*="levels"] > div[style*="grid"]{
            grid-template-columns: 1fr;
        }
    }

    form[action*="levels"] label{
        display:block;
        margin-bottom:6px;
        font-weight:700;
        color:var(--muted);
        font-size:0.95rem;
    }

    form[action*="levels"] input[type="text"],
    form[action*="levels"] input[type="number"],
    form[action*="levels"] textarea,
    form[action*="levels"] select,
    form[action*="levels"] input {
        width:100%;
        padding:10px 12px;
        border-radius:8px;
        border:1px solid var(--border);
        background:var(--bg);
        color:var(--accent);
        font-size:0.96rem;
        box-sizing:border-box;
        box-shadow: inset 0 1px 2px rgba(16,24,40,0.02);
        transition: box-shadow .12s ease, border-color .12s ease, transform .06s ease;
    }

    form[action*="levels"] textarea{ min-height:110px; resize:vertical; }

    form[action*="levels"] input:focus,
    form[action*="levels"] textarea:focus,
    form[action*="levels"] select:focus{
        outline:none;
        border-color: rgba(11,103,208,0.9);
        box-shadow: 0 6px 22px rgba(11,103,208,0.06);
        transform: translateY(-1px);
    }

    /* Buttons */
    .btn {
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

    .btn-primary{
        background: var(--primary);
        color:#fff;
        border-color: rgba(11,103,208,0.95);
        box-shadow: 0 10px 24px rgba(11,103,208,0.10);
    }

    .btn-primary:hover{ transform: translateY(-2px); }

    /* Inline validation badge */
    .badge {
        display:inline-block;
        margin-top:8px;
        padding:6px 10px;
        background:#fff7ed;
        color:#92400e;
        border-radius:8px;
        border:1px solid #fde7c6;
        font-weight:600;
    }

    /* Spacing for submit area */
    form[action*="levels"] > div[style*="margin-top"]{
        margin-top:14px;
    }

    @media print {
        .no-print { display:none !important; }
        form[action*="levels"] { box-shadow:none; border:none; background:transparent; }
    }
</style>

    <h2>Nouveau niveau</h2>
    <form method="post" action="{{ route('levels.store') }}">
        @csrf
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div>
                <label>Nom</label>
                <input name="name" required value="{{ old('name') }}">
                @error('name')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label>Frais par défaut (FCFA)</label>
                <input name="default_fee" type="number" step="0.01" required value="{{ old('default_fee', 0) }}">
                @error('default_fee')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
            <div style="grid-column: 1 / -1;">
                <label>Description</label>
                <textarea name="description">{{ old('description') }}</textarea>
                @error('description')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div style="margin-top:12px;">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
@endsection
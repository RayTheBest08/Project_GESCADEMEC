@extends('layouts.app')

@section('content')
<style>
    :root{
        --bg: #ffffff;
        --muted: #6b7280;
        --muted-2: #9ca3af;
        --accent: #0f172a;
        --primary: #0b67d0;
        --border: #e6e9ef;
        --radius: 10px;
        --gap-sm: 8px;
        --gap-md: 14px;
    }

    /* Scope complet pour éviter d'impacter d'autres vues */
    .levels-page h2 {
        margin: 0 0 12px 0;
        color: var(--accent);
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .levels-page .no-print {
        display: flex;
        gap: var(--gap-sm);
        margin-bottom: 12px;
    }

    .levels-page .btn {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding: 8px 12px;
        border-radius: 10px;
        font-weight:600;
        cursor:pointer;
        text-decoration:none;
        border: 1px solid transparent;
        box-sizing: border-box;
    }

    .levels-page .btn-primary{
        background: var(--primary);
        color: #fff;
        border-color: rgba(11,103,208,0.95);
        box-shadow: 0 6px 18px rgba(11,103,208,0.10);
    }

    .levels-page .card-like {
        background: linear-gradient(180deg, #fff, #fbfdff);
        border: 1px solid var(--border);
        padding: 14px;
        border-radius: var(--radius);
        margin-bottom: 12px;
    }

    /* Table layout (scopé) */
    .levels-page .table {
        width: 100%;
        border-collapse: collapse;
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        background: var(--bg);
        overflow: hidden;
        border-radius: 8px;
    }

    .levels-page .table thead th {
        text-align: left;
        padding: 12px 14px;
        font-weight: 700;
        color: var(--muted-2);
        text-transform: uppercase;
        font-size: 0.75rem;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(180deg, rgba(250,250,252,0.7), rgba(255,255,255,0.7));
    }

    .levels-page .table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--border);
        color: var(--accent);
        vertical-align: middle;
    }

    .levels-page .table tbody tr:nth-child(even){
        background: #fbfdff;
    }

    .levels-page .table tbody tr:hover{
        background: #f3f6fb;
        transition: background .12s ease, transform .08s ease;
        transform: translateZ(0);
    }

    /* Price cell formatting */
    .levels-page .table td.amount {
        font-weight: 700;
        color: var(--accent);
        white-space: nowrap;
    }

    /* Description wrap */
    .levels-page .table td p {
        margin: 0;
        color: var(--muted);
        font-size: 0.95rem;
    }

    /* Responsive */
    @media (max-width: 720px) {
        .levels-page .table thead {
            display: none;
        }
        .levels-page .table,
        .levels-page .table tbody,
        .levels-page .table tr,
        .levels-page .table td {
            display: block;
            width: 100%;
        }
        .levels-page .table tr {
            margin-bottom: 12px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(15,23,42,0.03);
            padding: 10px;
        }
        .levels-page .table td {
            padding: 8px 10px;
            border: none;
        }
        .levels-page .table td::before {
            content: attr(data-label);
            display: block;
            font-weight: 700;
            color: var(--muted-2);
            margin-bottom: 6px;
            font-size: 0.82rem;
            text-transform: none;
        }
    }

    @media print {
        .levels-page .no-print { display:none !important; }
        .levels-page .card-like { border: none; box-shadow: none; }
    }
</style>

    <div class="levels-page">
        <h2>Niveaux</h2>
        <div class="no-print" style="margin-bottom:10px;">
            <a class="btn btn-primary" href="{{ route('levels.create') }}">Nouveau niveau</a>
        </div>

        <div class="card-like">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Frais</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($levels as $l)
                        <tr>
                            <td data-label="Nom">{{ $l->name }}</td>
                            <td class="amount" data-label="Frais">{{ number_format($l->default_fee, 0, ',', ' ') }} FCFA</td>
                            <td data-label="Description"><p>{{ $l->description }}</p></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
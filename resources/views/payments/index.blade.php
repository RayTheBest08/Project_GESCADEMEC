@extends('layouts.app')

@section('content')
<style>
    :root{
        --bg: #ffffff;
        --muted: #6b7280;
        --border: #e6e9ef;
        --accent: #0f172a;
        --primary: #0b67d0;
        --muted-2: #9ca3af;
        --radius: 10px;
        --spacing-sm: 8px;
        --spacing-md: 14px;
    }

    /* Wrapper for horizontal scroll on small screens */
    .table-wrapper{
        width:100%;
        overflow-x:auto;
        -webkit-overflow-scrolling: touch;
        border-radius: var(--radius);
        background: transparent;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        font-size: 0.95rem;
        background: var(--bg);
    }

    .table thead th{
        text-align: left;
        padding: 12px 14px;
        font-weight: 700;
        color: var(--muted-2);
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.02em;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(180deg, rgba(250,250,252,0.6), rgba(255,255,255,0.6));
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .table tbody td{
        padding: 12px 14px;
        border-bottom: 1px solid var(--border);
        color: var(--accent);
        vertical-align: middle;
    }

    .table tbody tr:nth-child(even){
        background: #fbfdff;
    }

    .table tbody tr:hover{
        background: #f3f6fb;
        transform: translateZ(0);
    }

    /* Amount cell — emphasize */
    .table td.amount{
        font-weight: 700;
        color: var(--accent);
        white-space: nowrap;
    }

    /* Badges / small labels */
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        background: #eef2ff;
        color: #3730a3;
        font-size: 0.78rem;
        font-weight: 600;
    }

    /* Flash message reuse (keeps existing .flash) */
    .flash {
        border-radius: 10px;
        padding: 12px 14px;
        background: #ecfdf5;
        border: 1px solid #d1fae5;
        color: #065f46;
        margin-bottom: 12px;
        font-weight:600;
    }

    /* Pagination (Laravel default links output) */
    .pagination {
        display:flex;
        gap:8px;
        list-style:none;
        padding:0;
        margin: 16px 0 0 0;
    }

    .pagination li a,
    .pagination li span {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: #fff;
        color: var(--accent);
        text-decoration: none;
        font-weight:600;
    }

    .pagination li.active span,
    .pagination li a[aria-current="page"] {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    /* Responsive tweaks */
    @media (max-width:700px){
        .table thead th{
            font-size: 0.68rem;
            padding: 10px;
        }
        .table tbody td{
            padding: 10px;
            font-size: 0.92rem;
        }
        .pagination { flex-wrap: wrap; }
    }

    @media print {
        .no-print { display:none !important; }
        .table thead th { position: static; }
    }
</style>
    <h2>Tous les paiements</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Étudiant</th>
                <th>Niveau</th>
                <th>Montant</th>
                <th>Réf.</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $p)
                <tr>
                    <td>{{ $p->paid_at->format('d/m/Y') }}</td>
                    <td>{{ $p->enrollment->student->full_name }}</td>
                    <td>{{ $p->enrollment->level->name }}</td>
                    <td>{{ number_format($p->amount, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $p->reference }}</td>
        
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $payments->links() }}
@endsection

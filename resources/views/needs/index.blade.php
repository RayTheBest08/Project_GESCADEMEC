@extends('layouts.app')

@section('content')
<style>
    /* Scoped styles for the needs page - placed here to avoid global conflicts */
    .needs-page { font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }
    .needs-page h2 { margin: 0 0 12px; color: #0f172a; font-size: 1.25rem; font-weight: 700; }
    .needs-page .table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 6px 18px rgba(15,23,42,0.03); }
    .needs-page .table thead th { text-align: left; padding: 12px 14px; font-weight: 700; color: #9ca3af; text-transform: uppercase; font-size: 0.75rem; border-bottom: 1px solid #e6e9ef; background: linear-gradient(180deg,#fbfdff,#fff); }
    .needs-page .table tbody td { padding: 12px 14px; border-bottom: 1px solid #e6e9ef; color: #0f172a; vertical-align: middle; }
    .needs-page .table tbody tr:nth-child(even){ background: #fbfdff; }
    .needs-page .table tbody tr:hover{ background: #f3f6fb; transition: background .12s ease; }
    .needs-page .btn{ display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border-radius:10px; text-decoration:none; border:1px solid transparent; font-weight:600; }
    .needs-page .btn-primary{ background:#0b67d0; color:#fff; border-color:rgba(11,103,208,0.95); box-shadow:0 8px 20px rgba(11,103,208,0.08); }
    .needs-page .flash{ border-radius:10px; padding:10px 12px; background:#ecfdf5; border:1px solid #d1fae5; color:#065f46; margin-bottom:12px; font-weight:600; }
    @media (max-width:720px){
        .needs-page .table thead{ display:none; }
        .needs-page .table, .needs-page .table tbody, .needs-page .table tr, .needs-page .table td { display:block; width:100%; }
        .needs-page .table tr { margin-bottom:12px; border-radius:8px; background:#fff; box-shadow:0 6px 16px rgba(15,23,42,0.03); padding:10px; }
        .needs-page .table td { padding:8px 10px; border:none; }
        .needs-page .table td::before { content: attr(data-label); display:block; font-weight:700; color:#9ca3af; margin-bottom:6px; font-size:.82rem; }
    }
    @media print{ .no-print{ display:none !important; } .needs-page .table thead th{ position:static; } }
</style>

<div class="needs-page">
    <h2>Besoins des étudiants</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Étudiant</th>
                <th>Contenu</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($needs as $n)
                <tr>
                    <td data-label="Date">{{ $n->created_at->format('d/m/Y') }}</td>
                    <td data-label="Étudiant">{{ $n->student->full_name }}</td>
                    <td data-label="Contenu">{{ $n->content }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br />
    <a class="btn btn-primary" href="{{ route('needs.create') }}">Enregistrer un besoin</a>
    <br />
    {{ $needs->links() }}
</div>
@endsection


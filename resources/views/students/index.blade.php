@extends('layouts.app')

@section('content')
<style>
    /* Style pour les liens dans le tableau (nom de l'étudiant) */
.table-link {
    color: var(--color-primary);
    text-decoration: none;
    font-weight: 500;
}

.table-link:hover {
    text-decoration: underline;
}

/* Optionnel: Amélioration du survol de ligne pour l'ergonomie */
.data-table.student-list tbody tr:hover {
    background-color: #f7f9fb; 
    cursor: pointer;
}

/* Petite taille pour les boutons d'action dans le tableau */
.btn-sm {
    padding: 4px 8px;
    font-size: 0.8rem;
    margin: 0 2px; /* Espacement entre les boutons */
}

/* Style pour le bouton Supprimer pour le rendre plus visible/dangereux */
.btn-danger-sm {
    background-color: #dc3545; /* Couleur rouge */
    color: white;
    border: 1px solid #dc3545;
}
.btn-danger-sm:hover {
    background-color: #c82333;
}
.header-row{
    background-color: var(--color-primary);
    color: white;
    width: 100%;
    font-weight: bold;
}
</style>
    <div class="header-section">
        <h2 class="section-title">Liste des Étudiants</h2>
    </div>

    <div class="top-actions no-print" style="margin-bottom: var(--spacing-md); display: flex; justify-content: flex-end;">
        <a class="btn btn-primary" href="{{ route('students.create') }}">
            Nouvel étudiant
        </a>
    </div>

    <table class="data-table student-list">
        <thead>
            <tr class="header-row" style="text-align: center;">
                <th style="width: 30%; text-align: center;">Nom Complet</th> 
                <th style="width: 30%">Email</th>
                <th style="width: 20%">Téléphone</th>
                <th style=" width: 10%; text-align: center;">Actions</th> 
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $s)
                <tr class="data-row">
                    <td>
                        <a href="{{ route('students.show', $s) }}" class="table-link">{{ $s->full_name }}</a>
                    </td>
                    <td>{{ $s->email }}</td>
                    <td>{{ $s->phone }}</td>
                    <td style="text-align: center;">
                        {{-- 1. Bouton Voir (Existant) --}}
                        <a title="Voir le profil" class="btn btn-light btn-sm" href="{{ route('students.show', $s) }}">
                            &#x1F441;
                        </a>

                        {{-- 2. Bouton Modifier (Nouveau) --}}
                        <a title="Modifier l'étudiant" class="btn btn-info btn-sm" href="{{ route('students.edit', $s) }}">
                            &#x270E;
                        </a>

                        {{-- 3. Bouton Supprimer (Nouveau avec Formulaire) --}}
                        <form action="{{ route('students.destroy', $s) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ({{ $s->full_name }}) ? Cette action est irréversible.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Supprimer l'étudiant" class="btn btn-danger-sm btn-sm">
                                &#x1F5D1;
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($students->hasPages())
        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $students->links() }}
        </div>
    @endif
@endsection
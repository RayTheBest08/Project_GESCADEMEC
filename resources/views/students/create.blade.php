@extends('layouts.app')

@section('content')

<style>
 
    .student-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; /* Maintient deux colonnes */
        gap: 20px;
        margin-bottom: 30px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-section-title {
        margin-top: 30px;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--color-border, #e5e7eb);
        color: var(--color-primary-dark, #1f2937);
        font-size: 1.2rem;
        font-weight: 600;
    }

    /* ---------------------------------- */
    /* CONTRÔLES DE FORMULAIRE ET ERREURS */
    /* ---------------------------------- */
    .form-control {
        padding: 12px 14px; 
        border: 1px solid var(--color-border, #d1d5db);
        border-radius: 8px; 
        margin-top: 4px; 
        width: 100%;
        box-sizing: border-box;
        font-size: 1rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    
    .form-control:focus {
        border-color: var(--color-primary, #007bff);
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
        outline: none;
    }

    /* Style d'erreur spécifique */
    .form-control.is-invalid {
        border-color: #dc3545; /* Rouge pour l'erreur */
    }

    .input-error-message {
        font-size: 0.85rem;
        color: #dc3545; /* Rouge */
        margin-top: 5px;
        padding: 5px 10px;
        background: #f8d7da; /* Fond rouge très pâle */
        border-radius: 4px;
        border: 1px solid #f5c6cb;
    }
    
    .form-actions {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--color-border);
        text-align: right;
    }
    
    .required {
        color: var(--color-primary, #007bff); 
        font-weight: bold;
    }

    .save {
        background-color: var(--color-primary, #007bff);
        color: #fff;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .save:hover {
        background-color: var(--color-primary-dark, #0056b3);
    }
</style>
    <div class="header-section" style="display: flex; justify-content: space-between; align-items: center;">
        <h2 class="section-title">Nouvel étudiant</h2>
        <a href="{{ route('students.index') }}" class="btn btn-light no-print">
            &#x2190; Retour à la liste
        </a>
    </div>

    <form method="post" action="{{ route('students.store') }}" class="app-form">
        @csrf
        
        <h3 class="form-section-title">Informations Personnelles</h3>
        
        <div class="form-grid student-form-grid">
            <!-- Prénom -->
            <div class="form-group">
                <label for="first_name">Prénom <span class="required">*</span></label>
                <input name="first_name" id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" 
                       required value="{{ old('first_name') }}" placeholder="Ex: Raythebest">
                @error('first_name')
                    <div class="input-error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Nom -->
            <div class="form-group">
                <label for="last_name">Nom <span class="required">*</span></label>
                <input name="last_name" id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" 
                       required value="{{ old('last_name') }}" placeholder="Ex: KOKODOKO">
                @error('last_name')
                    <div class="input-error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input name="email" id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" placeholder="Ex: raythebest.kokodoko@example.com">
                @error('email')
                    <div class="input-error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Téléphone -->
            <div class="form-group">
                <label for="phone">Téléphone</label>
                <input name="phone" id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" 
                       value="{{ old('phone') }}" placeholder="Ex: +228 90 12 34 56">
                @error('phone')
                    <div class="input-error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <!-- Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary save" >
                <span style="margin-right: 5px;">&#x1F464;</span> Enregistrer l'étudiant
            </button>
        </div>
    </form>
@endsection
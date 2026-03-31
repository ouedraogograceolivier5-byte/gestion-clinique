@extends('base')

@section('main')
<h1>Creer un compte utilisateur</h1>
{{--Afficher les erreurs de validation--}}
@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('administrateur.utilisateurs.store') }}">
    @csrf
    <input type="text" name="name" placeholder="Nom complet" required>
    <input type="email" name="email" placeholder="Email" required>
    <select name="role">
        <option value="patient">Patient</option>
        <option value="medecin">Medecin</option>
        <option value="secretaire">Secretaire</option>
        <option value="admin">Administrateur</option>
    </select>
    <button type="submit">Creer le compte</button>
</form>
@endsection

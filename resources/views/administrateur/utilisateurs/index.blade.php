@extends('base')

@section('main')
<h1>Liste des utilisateurs</h1>
<a href="{{ route('administrateur.utilisateurs.create') }}">+ Nouvel utilisateur</a>
<table>
    <thead>
        <tr><th>Nom</th><th>Email</th><th>Role</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($utilisateurs as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                {{--Bouton Supprimer--}}
                <form method="POST" action="{{ route('administrateur.utilisateurs.destroy',$user->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
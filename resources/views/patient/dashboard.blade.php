@extends('base')
@section('main')
<h1>Tableau de bord - Patient</h1>
<div class="stats">
    <div class="card">
        <h3>Medecins</h3>
        <p>{{ $stats['medecins'] }}</p>
    </div>
</div>
@endsection

{{-- @extends('layouts.app') --}}

@section('content')
<div class="container">
    <h1>Tableau de bord Administrateur</h1>
    <h3>Liste des utilisateurs</h3>
    <ul>
        @foreach ($users as $user)
            <li>{{ $user->name }} ({{ $user->email }})</li>
        @endforeach
    </ul>
</div>
@endsection

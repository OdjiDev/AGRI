{{-- @extends('layouts.app') --}}

@section('content')
<div class="container">
    <h1>Espace Agriculteur</h1>
    <p>Bienvenue {{ auth()->user()->name }}. Gérer vos produits ici.</p>
</div>
@endsection

{{-- @extends('layouts.app') --}}

@section('content')
<div class="container">
    <h1>Bienvenue sur votre tableau de bord !</h1>
    <p>Vous avez le rôle de {{ auth()->user()->getRoleNames()->first() }}.</p>
</div>
@endsection
@extends('layouts.emnex-auth')
@section('content')<h1>Client administration</h1><p>{{ $tenant->name }}</p><p>Core access verified. The full dashboard is the next implementation stage.</p><a href="{{ route('workspace.index') }}">Switch workspace</a><form method="POST" action="{{ route('logout') }}">@csrf<button>Sign out</button></form>@endsection

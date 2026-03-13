@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Définir le mot de passe du centre</div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <form method="POST" action="{{ route('centre.set_password.submit') }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}" />

                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" id="password" class="form-control" required minlength="8">
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmez le mot de passe</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8">
                        </div>

                        <button type="submit" class="btn btn-primary">Enregistrer le mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

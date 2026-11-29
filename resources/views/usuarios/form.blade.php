@extends('welcome')

@section('usuarios')

    <form method="POST" action="/login" class="row g-3 mb-3 mt-3 p-4 align-items-center text-light">

        <label for="inputEmail" class="form-label">Digite o seu email</label>
        <input type="email" name="emailDoUsuario" class="form-control" id="userEmail">

        <label for="inputPassword" class="form-label">Digite a sua senha</label>
        <input type="password" name="senhaDoUsuario" class="form-control" id="userPassword">

        <div class="d-grid gap-2 col-6 mx-auto">

            <button class="btn mb-3" type="submit" style="background-color:#810a64">Login</button>

        </div>

    </form>

@endsection
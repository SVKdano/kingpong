@extends('layouts.app')

@section('title', 'Chyba')

@section('content')
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 70vh;">

        <h2 class="mb-4" style="color: rgb(212, 175, 55);">
            Na tejto stránke sa ešte stále pracuje!
        </h2>

        <img src="https://media1.tenor.com/m/7tRddlNUNNcAAAAC/hammer-on-head-minions.gif"
             alt="Hammer on Head Minion"
             style="max-width: 100%; height: auto; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">

        <a href="{{ url('/') }}" class="btn btn-warning mt-4" style="margin-top: 2rem">
            Späť na hlavnú stránku
        </a>
    </div>
@endsection

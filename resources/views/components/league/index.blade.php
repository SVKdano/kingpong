@extends('layouts.app')

@section('title', 'League')

@section('content')
    <div class="container">
        <h2 style="color: rgb(212, 175, 55); margin-bottom: 20px; margin-top: 2rem">{{ $league }}. LIGA</h2>

        <div class="league-table-container">
            <table class="league-table">
                <thead>
                <tr>
                    <th>Názov tímu</th>
                    <th class="center_align">Počet bodov</th>
                    <th class="center_align">Výhry</th>
                    <th class="center_align">Remízy</th>
                    <th class="center_align">Prehry</th>
                </tr>
                </thead>
                <tbody>
                @foreach($teams as $team)
                    <tr>
                        <td class="team-name-bold">{{ $team->team }}</td>
                        <td class="center_align">{{ $team->points }}</td>
                        <td class="center_align">{{ $team->wins }}</td>
                        <td class="center_align">{{ $team->draws }}</td>
                        <td class="center_align"> {{ $team->losts }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

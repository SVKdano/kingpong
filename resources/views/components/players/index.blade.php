@extends('layouts.app') {{-- extends the layout with navbar --}}

@section('title', 'Players')

@section('content')
    <div class="c_row" style="display: flex; flex-direction: row; justify-content: space-between">
    <h2 class="mb-4">Hráči Medeko PB</h2>

    <div style="display: flex; flex-direction: row; align-items: baseline; ">
        <h5>Základ mužstva:</h5> &nbsp;
        <form method="GET" action="{{ route('players.index') }}" class="mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <select name="team" class="form-select" onchange="this.form.submit()">
                    <option value=""></option>
                    @foreach ($teams as $team)
                        <option value="{{ $team }}" {{ $selectedTeam == $team ? 'selected' : '' }}>
                            {{ $team }}
                        </option>
                    @endforeach
                </select>
            </div>
            <!--<div class="col-auto">
                <button type="submit" class="btn btn-primary">Filtruj</button>
            </div>-->
        </div>
        </form>
    </div>
    </div>
    @if ($selectedTeam)
        <h4 class="mb-4" style="text-align: center">Zostava Medeko <strong>{{ $selectedTeam }} </strong> družstva</h4>
    @endif

    <div class="d-flex flex-column gap-3" style="margin-right: 4%; margin-left: 4%">
        @forelse ($players as $player)
            <div class="card p-3 w-100" style="background-color: #0a0a0a !important;">
                <div class="d-flex align-items-center gap-3" style="justify-content: space-between">
                    <div style="display: flex; flex-direction: row; align-items: center; flex-grow: 1">
                        <img src="{{ 'https://e7.pngegg.com/pngimages/290/442/png-clipart-minions-bob-illustration-bob-the-minion-kevin-the-minion-stuart-the-minion-desktop-minions-paradise-youtube-mobile-phones-stuart-the-minion.png' }}"
                             alt="{{ $player->player_name }}"
                             style="width:100px;height:100px;border-radius:75%;object-fit:cover; margin-right: 2%">
                        <div style="flex-grow: 1">
                            <h5 class="card-title mb-1" style="color: rgb(212, 175, 55);">Meno hráča: <b>{{ $player->player_name }}</b></h5>
                            <p class="card-text text-muted mb-0" style="color: white !important;">Základ mužstva: <b>{{ $player->main_team }}</b></p>
                        </div>
                    </div>

                    <div style="margin-right: 2%">
                        <h5 class="card-title mb-1" style="color: rgb(212, 175, 55)">Úspešnosť: %</h5>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No players found.</p>
        @endforelse
    </div>
@endsection

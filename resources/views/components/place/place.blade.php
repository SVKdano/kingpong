@extends('layouts.app')

@section('title', 'Place')

@section('content')
    <div class="container my-5">

        <h2 class="text-center mb-4" style="color: rgb(212, 175, 55);">
            Hracia miestnosť Medeko PB
        </h2>

        <div style="width: 100%; height: 450px; border-radius: 20px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
            <iframe
                src="https://www.google.com/maps?q=49.119206,18.448685&hl=sk&z=16&output=embed"
                width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </div>
@endsection

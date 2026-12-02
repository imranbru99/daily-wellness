@extends('layouts.app')

@section('title', 'Wellday')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Wellday</h1>
        <p>Wellday is a daily check: sleep, movement, and one kind thing you did for your body.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Wellness</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Daily Wellness record.</li><li><strong>Slept enough</strong> — stored on each Daily Wellness record.</li><li><strong>Moved</strong> — stored on each Daily Wellness record.</li><li><strong>Kind act</strong> — stored on each Daily Wellness record.</li></ul>
    </div>
</section>
@endsection

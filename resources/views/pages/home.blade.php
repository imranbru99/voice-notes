@extends('layouts.app')

@section('title', 'Voicecatch')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Voicecatch</h1>
        <p>Voicecatch logs a spoken note by its transcript, length, and whether you have typed it up.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Voice</a>
        </div>
        <ul><li><strong>Transcript</strong> — stored on each Voice Notes record.</li><li><strong>Seconds</strong> — stored on each Voice Notes record.</li><li><strong>Typed up</strong> — stored on each Voice Notes record.</li><li><strong>Place</strong> — stored on each Voice Notes record.</li></ul>
    </div>
</section>
@endsection

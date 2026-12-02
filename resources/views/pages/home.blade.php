@extends('layouts.app')

@section('title', 'Lifeboard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Lifeboard</h1>
        <p>Lifeboard is a weekly pulse: work, body, people, and money, each as a word.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Pulse</a>
        </div>
        <ul><li><strong>Week</strong> — stored on each Life Dashboard record.</li><li><strong>Work</strong> — stored on each Life Dashboard record.</li><li><strong>Body</strong> — stored on each Life Dashboard record.</li><li><strong>People</strong> — stored on each Life Dashboard record.</li><li><strong>Money</strong> — stored on each Life Dashboard record.</li></ul>
    </div>
</section>
@endsection

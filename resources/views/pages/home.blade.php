@extends('layouts.app')

@section('title', 'Siftlist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Siftlist</h1>
        <p>Siftlist asks why a task exists and how reversible it is before it earns a place on the list.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Sift</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Smart To-Do record.</li><li><strong>Why now</strong> — stored on each Smart To-Do record.</li><li><strong>Easy to undo</strong> — stored on each Smart To-Do record.</li><li><strong>Confidence</strong> — stored on each Smart To-Do record.</li></ul>
    </div>
</section>
@endsection

@extends('layout.main')

@section('content')
    <h1>{{ $post->titre }}</h1>
    <p>{{ $post->contenu }}</p>
    <a href="{{ route('welcome') }}">← Back</a>
@endsection
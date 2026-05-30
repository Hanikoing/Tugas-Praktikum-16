@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-body">

            <h1 class="mb-3">
                {{ $article->title }}
            </h1>

            <p class="text-muted">

                Kategori:
                <span class="badge badge-primary">
                    {{ $article->category->name }}
                </span>

            </p>

            {{-- Gambar besar responsif --}}
            <img
                src="{{ asset('storage/'.$article->image) }}"
                class="img-fluid mb-4"
                width="100%"
            >

            {{-- Tags --}}
            <div class="mb-3">

                <strong>Tags :</strong>

                @foreach($article->tags as $tag)

                    <span class="badge badge-success">
                        {{ $tag->name }}
                    </span>

                @endforeach

            </div>

            {{-- Isi artikel --}}
            <div class="mt-4">

                {!! $article->content !!}

            </div>

        </div>
    </div>

    {{-- Profil penulis --}}
    <div class="card mt-4 shadow">

        <div class="card-header">

            <h5>Profil Penulis</h5>

        </div>

        <div class="card-body">

            <h4>{{ $article->user->name }}</h4>

            <p>
                <strong>Nomor Telepon:</strong>
                {{ $article->user->phone ?? '-' }}
            </p>

            <p>
                <strong>Biografi:</strong><br>

                {{ $article->user->bio ?? '-' }}
            </p>

        </div>

    </div>

</div>

@endsection
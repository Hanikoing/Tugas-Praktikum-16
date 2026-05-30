@extends('user.layouts.app')

@section('content')

<section class="hero py-5 bg-light">

    <div class="container text-center">

        <h1 class="display-4 fw-bold">
            Portal Berita Masa Kini
        </h1>

        <p class="lead">
            Temukan berita terbaru, teknologi, pendidikan, hiburan dan informasi menarik lainnya.
        </p>

    </div>

</section>

<div class="container mt-5">

    <h2 class="mb-4">
        Berita Terbaru
    </h2>

    <div class="row">

        @forelse($articles as $article)

        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                {{-- Gambar artikel --}}
                @if($article->image)

                <img
                    src="{{ asset('storage/'.$article->image) }}"
                    class="card-img-top"
                    style="height:220px; object-fit:cover;">

                @else

                <img
                    src="https://picsum.photos/500/300"
                    class="card-img-top"
                    style="height:220px; object-fit:cover;">

                @endif

                <div class="card-body">

                    {{-- kategori --}}
                    <span class="badge bg-primary">
                        {{ $article->category->name }}
                    </span>

                    {{-- judul --}}
                    <h5 class="mt-3">
                        {{ $article->title }}
                    </h5>

                    {{-- penulis --}}
                    <small class="text-muted">
                        Penulis:
                        {{ $article->user->name }}
                    </small>

                    {{-- isi singkat --}}
                    <p class="mt-2">
                        {{ Str::limit(strip_tags($article->content),100) }}
                    </p>

                    <a href="{{ route('berita.show',$article->slug) }}"
                       class="btn btn-outline-primary">

                        Baca Selengkapnya

                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-warning">
                Belum ada berita tersedia
            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection
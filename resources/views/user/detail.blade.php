@extends('user.layouts.app')

@section('content')

<div class="container mt-5">

    <div class="row">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                {{-- gambar berita --}}
                <img
                    src="https://picsum.photos/1000/500"
                    class="img-fluid">

                <div class="card-body">

                    <span class="badge bg-primary">

                        Teknologi

                    </span>

                    <h1 class="mt-3">

                        Judul Berita Lengkap

                    </h1>

                    <p class="text-muted">

                        Ditulis oleh Admin |
                        17 September 2025

                    </p>

                    <hr>

                    <div class="mt-4">

                        <p>
                            Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Ipsa cupiditate
                            molestiae ullam praesentium.
                        </p>

                        <p>
                            Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Voluptatem deserunt
                            pariatur minima.
                        </p>

                        <p>
                            Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Magnam officiis
                            molestiae laborum.
                        </p>

                    </div>

                    {{-- tags --}}

                    <div class="mt-4">

                        <strong>Tags:</strong>

                        <span class="badge bg-success">
                            Laravel
                        </span>

                        <span class="badge bg-danger">
                            PHP
                        </span>

                        <span class="badge bg-dark">
                            Web
                        </span>

                    </div>

                </div>

            </div>

        </div>

        {{-- sidebar kanan --}}

        <div class="col-lg-4">

            <div class="card shadow">

                <div class="card-body">

                    <h5>

                        Profil Penulis

                    </h5>

                    <hr>

                    <img
                    src="https://i.pravatar.cc/100"
                    class="rounded-circle mb-3">

                    <h6>

                        Douglas McGee

                    </h6>

                    <p>

                        Penulis aktif seputar teknologi,
                        pendidikan dan perkembangan web.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
@extends('client.layouts.app')

@section('page_title', 'Doctors')

@section('front-content')

    <div class="container py-4">

        <nav style="--bs-breadcrumb-divider: '>';" class="fw-bold mb-4">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item">
                    <a href="{{ route('home')}}" class="text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active">doctors</li>
            </ol>
        </nav>

        <div class="row g-4">
            @forelse ($doctors as $doctor)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm text-center">
                        <!-- صورة الدكتور -->
                        <img src="{{ $doctor->imageUrl() }}" class="card-img-top" alt="{{ $doctor->name }}">

                        <div class="card-body d-flex flex-column">
                            <!-- اسم الدكتور -->
                            <h5 class="fw-bold">{{ $doctor->name }}</h5>

                            <!-- التخصص -->
                            <p class="text-muted">{{ $doctor->major->name }}</p>


                            <a href="{{ route('book_appointment',$doctor->id) }}" class="btn btn-outline-dark mt-auto w-100">
                                Book an appointment
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <h3 class="text-center text-muted">There are no Doctors</h3>
                </div>
            @endforelse
        </div>
        <nav class="d-flex justify-content-center mt-4" aria-label="navigation">
            {{ $doctors->links() }}
        </nav>

    @endsection

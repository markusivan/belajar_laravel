@extends('layouts.main')

@section('title', 'Landing Page')

@section('content')
    <!-- Hero Section -->
    <x-hero-section
        title="Selamat Datang di Website Kami"
        description="Kami menyediakan solusi terbaik untuk kebutuhan Anda."
        buttonText="Lihat Fitur"
        buttonLink="#features"
    />

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Fitur Unggulan Kami</h2>
            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <x-card
                        image="http://placehold.co/300x200"
                        buttonText="Detail Fitur"
                        buttonLink="#"
                    >
                        <x-slot name="header">
                            <h5>Kecepatan</h5>
                        </x-slot>
                        Kami menawarkan layanan cepat dan responsif untuk kebutuhan Anda.
                    </x-card>
                </div>
                <!-- Feature 2 -->
                <div class="col-md-4">
                    <x-card
                        image="http://placehold.co/300x200"
                        buttonText="Detail Fitur"
                        buttonLink="#"
                    >
                        <x-slot name="header">
                            <h5>Keamanan</h5>
                        </x-slot>
                        Data Anda aman bersama kami dengan enkripsi tingkat tinggi.
                    </x-card>
                </div>
                <!-- Feature 3 -->
                <div class="col-md-4">
                    <x-card
                        image="http://placehold.co/300x200"
                        buttonText="Detail Fitur"
                        buttonLink="#"
                    >
                        <x-slot name="header">
                            <h5>Inovasi</h5>
                        </x-slot>
                        Kami terus berinovasi untuk menciptakan solusi terbaik.
                    </x-card>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Apa Kata Mereka</h2>
            <div class="row g-4">
                <!-- Testimonial 1 -->
                <div class="col-md-4">
                    <x-testimonial
                        image="http://placehold.co/80"
                        name="Fadhli"
                        position="CEO"
                        message="Layanan ini benar-benar luar biasa."
                    />
                </div>
                <!-- Testimonial 2 -->
                <div class="col-md-4">
                    <x-testimonial
                        image="http://placehold.co/80"
                        name="Merinda mahmud"
                        position="CTO"
                        message="Saya sangat puas."
                    />
                </div>
                <!-- Testimonial 3 -->
                <div class="col-md-4">
                    <x-testimonial
                        image="http://placehold.co/80"
                        name="John"
                        position="Founder."
                        message="Produk dan layanan yang sangat membantu kami tumbuh lebih cepat."
                    />
                </div>
            </div>
        </div>
    </section>

    <!-- Call-to-Action Section -->
    <section class="cta text-center bg-primary text-white py-5">
        <div class="container">
            <h2>Bergabunglah Bersama Kami</h2>
            <p>Kami siap membantu Anda mencapai tujuan.</p>
            <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Hubungi Kami</a>
        </div>
    </section>
@endsection

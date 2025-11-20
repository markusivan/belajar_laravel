<section class="hero-section text-center bg-light py-5">
    <div class="container">
        <h1 class="display-4">{{ $title }}</h1>
        <p class="lead">{{ $description }}</p>
        @if ($buttonText)
            <a href="{{ $buttonLink }}" class="btn btn-primary btn-lg">{{ $buttonText }}</a>
        @endif
    </div>
</section>

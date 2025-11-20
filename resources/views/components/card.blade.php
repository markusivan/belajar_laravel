<div class="card shadow-sm mb-4">
    @if (isset($image))
        <img src="{{ $image }}" class="card-img-top" alt="Image">
    @endif
    <div class="card-header bg-light text-dark">
        {{ $header ?? '' }}
    </div>
    <div class="card-body">
        {{ $slot }}
        @if (isset($buttonText) && isset($buttonLink))
            <a href="{{ $buttonLink }}" class="btn btn-outline-primary btn-sm">{{ $buttonText }}</a>
        @endif
    </div>
</div>

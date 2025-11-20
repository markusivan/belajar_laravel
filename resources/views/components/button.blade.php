<button 
    type="{{ $type }}" 
    class="btn btn-{{ $class }}" 
    @if($onclick) onclick="{{ $onclick }}" @endif
>
    {{ $slot }}
</button>

@props([
    'id',
    'title' => '',
    'size' => '',
])

<div {{ $attributes->class(['modal', 'fade']) }} id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog {{ $size }}">
        <div class="modal-content">
            <div class="modal-header">
                {{-- Judul bisa berisi entitas (&amp;) atau nilai yang sudah di-escape Blade: jangan di-encode ulang. --}}
                <h5 class="modal-title" id="{{ $id }}Label">{!! e($title, false) !!}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            @isset($footer)
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

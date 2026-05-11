<div id="laboratory-image-{{$record->id}}" style="display: none; margin: 0;">
    @if ($record->laboratory_image)
        @foreach (explode('(ending)', rtrim($record->laboratory_image, '(ending)')) as $image)
            <div class="container" style="width: 100%;">
                <img src="{{ $image }}" style="width: 100%; height: 100%; margin: 3px; transform: rotate({{ $record->image_rotation }}deg);">
            </div>
            
        @endforeach
    @endif
</div>
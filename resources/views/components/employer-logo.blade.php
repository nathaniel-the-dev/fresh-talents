@props(['logo', 'width' => '90'])

{{-- <img src="http://picsum.photos/seed/{{$seed}}/{{$width}}" alt="" class="rounded-xl"> --}}
<img src="{{asset($logo)}}" alt="" class="rounded-xl">
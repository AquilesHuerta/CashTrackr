@props(['type'=>'success','message'=>'']);
@php
    $color=[
        'success'=>'border-green-400 bg-green-100 text-green-700',
        'error'=>'border-red-400 bg-green-100 text-red-700'
    ];
    $class=$color[$type]??$color['success'];
    
@endphp
@if ($message)
    <p class="my-10 text-center border py-3 text-sm{{ $class }}">
    {{$message}}</p> 
@endif
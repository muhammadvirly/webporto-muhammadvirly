@extends('layouts.app')

@section('title', $title . ' | Muhammad Virly')

@section('content')
    <div class="pt-16">
        @include($section)
    </div>
@endsection
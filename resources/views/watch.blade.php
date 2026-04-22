@extends('layouts.app')

@section('content')

<h2>{{ $video->title }}</h2>


<video width="800" controls>
    <source src="{{ asset('storage/'.$video->video_path) }}" type="video/mp4">
</video>

<hr>

@auth

<form action="{{ route('video.rate', $video->id) }}" method="POST">
    @csrf

    <select name="rating" class="form-select w-auto d-inline">
        <option value="">Rate ⭐</option>
        <option value="1">1 ⭐</option>
        <option value="2">2 ⭐⭐</option>
        <option value="3">3 ⭐⭐⭐</option>
        <option value="4">4 ⭐⭐⭐⭐</option>
        <option value="5">5 ⭐⭐⭐⭐⭐</option>
    </select>

    <button type="submit" class="btn btn-warning ms-2">Submit</button>
</form>

@endauth

@guest
<p>Please <a href="{{ route('login') }}">login</a> to rate</p>
@endguest

@endsection
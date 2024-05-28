@extends('frontend.layouts.app')
@section('content')
    <form method="post" action="{{ route('import.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
@endsection

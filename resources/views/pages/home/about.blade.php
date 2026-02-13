@extends('templates.app')
@section('title', "HAbout Page")

@push('styles')
    <style>
        body {
            /* Style here */
        }
    </style>
@endpush

@section('content')
    <h1>About Page !</h1>
@endsection

@push('scripts')
  <script>
    console.log("About Page !.");
  </script>
@endpush

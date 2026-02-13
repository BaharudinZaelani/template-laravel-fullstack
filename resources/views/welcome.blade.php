@extends('templates.app')
@section('title', "Home Page")

@push('styles')
    <style>
        body {
            /* Style here */
        }
    </style>
@endpush

@section('content')
    <h1>Hallo Dunnya !</h1>
@endsection

@push('scripts')
  <script>
    console.log("Hallo Dunnya !.");
  </script>
@endpush

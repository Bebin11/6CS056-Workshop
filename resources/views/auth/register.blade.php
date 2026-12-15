@extends('layouts.app')

@section('content')
    @include('auth.form', ['register' => true])
@endsection

@extends('layouts.app')

@section('content')
    @include('auth.form', ['register' => false])
@endsection

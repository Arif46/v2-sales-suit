@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')
Dear <strong>{{ $name }}</strong>,<br><br>
{!! $body !!}
@endsection
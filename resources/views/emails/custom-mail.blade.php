@extends('emails.layouts.base')

@section('title', $subject)

@section('content')
<div style="color: #212529; font-size: 15px; line-height: 1.7; white-space: pre-line;">
{!! nl2br(e($bodyContent)) !!}
</div>
@endsection

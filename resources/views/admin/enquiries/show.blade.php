@extends('admin.layouts.layout')

@section('title', 'Enquiry')

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Enquiry from {{ $message->name }}</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><a href="{{ route('admin.enquiries') }}"><div class="text-tiny">Enquiries</div></a></li>
        </ul>
    </div>

    <div class="wg-box">
        <table class="table table-bordered">
            <tr><th style="width:180px">Name</th><td>{{ $message->name }}</td></tr>
            <tr><th>Email</th><td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td></tr>
            <tr><th>Phone</th><td><a href="tel:{{ $message->phone }}">{{ $message->phone }}</a></td></tr>
            @if ($message->subject)<tr><th>Subject</th><td>{{ $message->subject }}</td></tr>@endif
            <tr><th>Date</th><td>{{ $message->created_at->format('d M Y, h:i A') }}</td></tr>
            @if ($message->user)<tr><th>Registered User</th><td>{{ $message->user->name }} ({{ $message->user->email }})</td></tr>@endif
            <tr><th>Message</th><td style="white-space:pre-line">{{ $message->message }}</td></tr>
        </table>
        <div class="flex gap10 mt-20">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->subject ?: 'Your enquiry')) }}" class="tf-button style-1">Reply by Email</a>
            <a href="{{ route('admin.enquiries') }}" class="tf-button style-2">Back</a>
            <form action="{{ route('admin.enquiries.delete', $message->id) }}" method="POST" onsubmit="return confirm('Delete karein?')">
                @csrf @method('DELETE')
                <button type="submit" class="tf-button style-2">Delete</button>
            </form>
        </div>
    </div>
@endsection

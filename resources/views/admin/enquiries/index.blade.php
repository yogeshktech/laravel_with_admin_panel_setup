@extends('admin.layouts.layout')

@section('title', 'Enquiries')

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Enquiries <span class="text-tiny">({{ $unread }} unread)</span></h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">Enquiries</div></li>
        </ul>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="wg-box">
        <form method="GET" class="flex gap10 flex-wrap items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Name, email, phone, message" style="max-width:320px">
            <div class="select" style="max-width:180px">
                <select name="status">
                    <option value="">All</option>
                    <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
                </select>
            </div>
            <button type="submit" class="tf-button style-1">Filter</button>
            <a href="{{ route('admin.enquiries') }}" class="tf-button style-2">Reset</a>
        </form>

        <div class="table-responsive mt-20">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Message</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $m)
                        <tr class="{{ $m->is_read ? '' : 'enq-unread' }}">
                            <td>{{ $m->name }} @unless ($m->is_read)<span class="badge bg-danger">New</span>@endunless</td>
                            <td>{{ $m->email }}<div class="text-tiny">{{ $m->phone }}</div></td>
                            <td>{{ \Illuminate\Support\Str::limit($m->subject ? $m->subject . ' — ' . $m->message : $m->message, 90) }}</td>
                            <td class="text-center">{{ $m->created_at->format('d M Y, h:i A') }}</td>
                            <td class="text-center">
                                <div class="list-icon-function justify-content-center">
                                    <a href="{{ route('admin.enquiries.show', $m->id) }}" title="View"><div class="item eye"><i class="icon-eye"></i></div></a>
                                    <form action="{{ route('admin.enquiries.delete', $m->id) }}" method="POST" onsubmit="return confirm('Delete karein?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="item text-danger delete border-0 bg-transparent" title="Delete"><i class="icon-trash-2"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">Koi enquiry nahi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
            {{ $messages->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection

@push('styles')
    <style>.enq-unread td { font-weight: 600; } .badge { font-size: 11px; } .alert { font-size: initial; }</style>
@endpush

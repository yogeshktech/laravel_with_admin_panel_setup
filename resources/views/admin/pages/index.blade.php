@extends('admin.layouts.layout')

@section('title', 'Pages')

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Pages</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">Pages</div></li>
        </ul>
    </div>

    @foreach (['success' => 'alert-success', 'error' => 'alert-danger'] as $key => $class)
        @if (session($key))
            <div class="alert {{ $class }} alert-dismissible fade show" role="alert">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endforeach

    <div class="wg-box">
        <div class="flex items-center justify-between gap10 flex-wrap">
            <div class="text-tiny">About Us, Privacy Policy, Terms jaise pages yahan se edit karein. Footer me "Show in footer" wale pages dikhte hain.</div>
            <a class="tf-button style-1 w208" href="{{ route('admin.pages.create') }}"><i class="icon-plus"></i>Add Page</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>URL</th>
                        <th class="text-center">Footer</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Updated</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $page)
                        <tr>
                            <td class="body-title-2">{{ $page->title }} @if ($page->is_core)<span class="text-tiny">(main page)</span>@endif</td>
                            <td><a href="{{ $page->url }}" target="_blank">{{ parse_url($page->url, PHP_URL_PATH) }}</a></td>
                            <td class="text-center">{{ $page->show_in_footer ? 'Yes' : 'No' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $page->status ? 'bg-success' : 'bg-secondary' }}">{{ $page->status ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="text-center">{{ $page->updated_at?->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="list-icon-function justify-content-center">
                                    <a href="{{ route('admin.pages.edit', $page->id) }}" title="Edit"><div class="item edit"><i class="icon-edit-3"></i></div></a>
                                    @unless ($page->is_core)
                                        <form action="{{ route('admin.pages.delete', $page->id) }}" method="POST" onsubmit="return confirm('Ye page delete karein?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="item text-danger delete border-0 bg-transparent" title="Delete"><i class="icon-trash-2"></i></button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
    <style>.badge { font-size: 12px; padding: 5px 10px; } .alert { font-size: initial; }</style>
@endpush

@extends('admin.layouts.layout')

@section('title', 'Users')

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Users <span class="text-tiny">({{ $users->total() }})</span></h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">All Users</div></li>
        </ul>
    </div>

    <div class="wg-box">
        <div class="wg-filter flex-grow">
            <form class="form-search" method="GET">
                <fieldset class="name">
                    <input type="text" placeholder="Name, email, phone..." name="q" value="{{ request('q') }}">
                </fieldset>
                <div class="button-submit"><button type="submit"><i class="icon-search"></i></button></div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="text-center">Phone</th>
                        <th class="text-center">Orders</th>
                        <th class="text-center">Total Paid</th>
                        <th class="text-center">Joined</th>
                        <th class="text-center"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="body-title-2">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">{{ $user->phone ?? '-' }}</td>
                            <td class="text-center">{{ $user->orders_count }}</td>
                            <td class="text-center">{{ \App\Models\Product::money($user->orders_sum_total ?? 0) }}</td>
                            <td class="text-center">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="text-center">
                                @if ($user->orders_count)
                                    <a href="{{ route('admin.orders', ['q' => $user->email]) }}" class="text-tiny">View orders</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Koi user nahi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <ul>
        @foreach ($tabs as $id => $tab)
            <li>
                <button type="button">
                    {{ $tab['label'] }}
                </button>
            </li>
        @endforeach
    </ul>

    <div>
        @foreach ($tabs as $id => $tab)
            <div>
                <div>
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Order</th>
                                <th scope="col">Comments</th>
                                <th scope="col">Expected ship date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tab['orders'] as $order)
                                <tr>
                                    <td>{{ $order->orderid }}</td>
                                    <td>{!! nl2br(e(trim($order->comments))) !!}</td>
                                    <td>
                                        <!-- dynamic rendering for if it has zero_date -->
                                        @if (str_starts_with($order->shipdate_expected, '0000-00-00'))
                                            <span>None</span>
                                        @else
                                            {{ \Illuminate\Support\Carbon::parse($order->shipdate_expected)->format('M j, Y') }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">No orders in this group.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endsection

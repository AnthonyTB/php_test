@extends('layouts.app')

@section('title', 'Orders')

@push('scripts')
    @vite('resources/js/app.js')
@endpush

@section('content')
    <ul class="flex gap-2 mb-4 items-center justify-center w-full flex-wrap" role="tablist" data-tabs>
        @foreach ($tabs as $id => $tab)
            <li role="presentation">
                <button id="{{ $id }}-tab" class="border-1 hover:cursor-pointer px-1 rounded-full aria-selected:border-green-500" type="button" role="tab"
                    aria-controls="{{ $id }}"
                    aria-selected="{{ $id === $activeTab ? 'true' : 'false' }}"                    >
                    {{ $tab['label'] }}
                    <span>{{ $tab['orders']->count() }}</span>
                </button>
            </li>
        @endforeach
    </ul>

    <div>
        @foreach ($tabs as $id => $tab)
            <div id="{{ $id }}" role="tabpanel"
                aria-labelledby="{{ $id }}-tab" @if ($id !== $activeTab) hidden @endif>
                <div>
                    <table class="mx-auto max-w-[900px] border-collapse border border-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="border border-gray-300 px-2 py-1 text-left">Order</th>
                                <th scope="col" class="border border-gray-300 px-2 py-1 text-left">Comments</th>
                                <th scope="col" class="border border-gray-300 px-2 py-1 text-left">Expected ship date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tab['orders'] as $order)
                                <tr>
                                    <td class="border border-gray-300 px-2 py-1">{{ $order->orderid }}</td>
                                    <td class="border border-gray-300 px-2 py-1">{!! nl2br(e(trim($order->comments))) !!}</td>
                                    <td class="border border-gray-300 px-2 py-1">
                                        @if (str_starts_with($order->shipdate_expected, '0000-00-00'))
                                            <span>None</span>
                                        @else
                                            {{ \Illuminate\Support\Carbon::parse($order->shipdate_expected)->format('M j, Y') }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="border border-gray-300 px-2 py-1">No orders in this group.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@extends('layouts.app')
@section('content')
<div class="container mx-auto px-6 py-6 grid grid-cols-1 md:grid-cols-2 gap-8">

    {{-- LEFT SIDE: Expense Form --}}
    <div class="bg-white p-6 shadow rounded">
        <h2 class="text-xl font-bold mb-4">Enter Expenses</h2>
        <form action="{{ route('admin.expenses.save') }}" method="POST">
            @csrf
            <h3 class="font-semibold mb-2">Calendar</h3>
            @foreach(['rent','miscellaneous','salaries','thread','electricity','calendar'] as $f)
            <div class="mb-2">
                <label>{{ ucwords($f) }}</label>
                <input type="number" name="calendar_{{ $f }}" value="{{ $calendarExpenses[$f] ?? 0 }}" class="w-full border rounded p-2">
            </div>
            @endforeach

            <h3 class="font-semibold mt-4 mb-2">FN Pret</h3>
            @foreach(['rent','miscellaneous','salaries','thread','electricity','calendar'] as $f)
            <div class="mb-2">
                <label>{{ ucwords($f) }}</label>
                <input type="number" name="fn_{{ $f }}" value="{{ $fnExpenses[$f] ?? 0 }}" class="w-full border rounded p-2">
            </div>
            @endforeach

            <h3 class="font-semibold mt-4 mb-2">HN Pret</h3>
            @foreach(['rent','miscellaneous','salaries','thread','electricity','calendar'] as $f)
            <div class="mb-2">
                <label>{{ ucwords($f) }}</label>
                <input type="number" name="hn_{{ $f }}" value="{{ $hnExpenses[$f] ?? 0 }}" class="w-full border rounded p-2">
            </div>
            @endforeach

            <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save</button>
        </form>
    </div>

    {{-- RIGHT SIDE: 3 Statements --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        
        {{-- Calendar --}}
        <div class="border p-4 shadow">
            <h2 class="font-bold text-center">Calendar Expense</h2>
            <p class="text-center">Total Working Rs. {{ number_format($calendarTotal) }}</p>
            <table class="w-full">
                @foreach($calendarExpenses as $k=>$v)
                <tr><td>{{ ucwords($k) }} Expense</td><td class="text-right">({{ number_format($v) }})</td></tr>
                @endforeach
                <tr class="font-bold"><td>Total Expense</td><td class="text-right">({{ number_format($calendarExpense) }})</td></tr>
                <tr class="font-bold text-green-600"><td>Total Profit</td><td class="text-right">{{ number_format($calendarProfit) }}</td></tr>
            </table>
        </div>

        {{-- FN Pret --}}
        <div class="border p-4 shadow">
            <h2 class="font-bold text-center">FN Pret</h2>
            <p class="text-center">Total Working Rs. {{ number_format($fnTotal) }}</p>
            <table class="w-full">
                @foreach($fnExpenses as $k=>$v)
                <tr><td>{{ ucwords($k) }} Expense</td><td class="text-right">({{ number_format($v) }})</td></tr>
                @endforeach
                <tr class="font-bold"><td>Total Expense</td><td class="text-right">({{ number_format($fnExpense) }})</td></tr>
                <tr class="font-bold text-green-600"><td>Total Profit</td><td class="text-right">{{ number_format($fnProfit) }}</td></tr>
                <tr class="font-bold text-blue-600"><td>% of Total</td><td class="text-right">{{ number_format($fnPct,2) }}%</td></tr>
            </table>
        </div>

        {{-- HN Pret --}}
        <div class="border p-4 shadow">
            <h2 class="font-bold text-center">HN Pret</h2>
            <p class="text-center">Total Working Rs. {{ number_format($hnTotal) }}</p>
            <table class="w-full">
                @foreach($hnExpenses as $k=>$v)
                <tr><td>{{ ucwords($k) }} Expense</td><td class="text-right">({{ number_format($v) }})</td></tr>
                @endforeach
                <tr class="font-bold"><td>Total Expense</td><td class="text-right">({{ number_format($hnExpense) }})</td></tr>
                <tr class="font-bold text-green-600"><td>Total Profit</td><td class="text-right">{{ number_format($hnProfit) }}</td></tr>
                <tr class="font-bold text-blue-600"><td>% of Total</td><td class="text-right">{{ number_format($hnPct,2) }}%</td></tr>
            </table>
        </div>

    </div>
</div>
@endsection

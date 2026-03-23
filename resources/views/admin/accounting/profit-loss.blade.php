@extends('layouts.admin')

@section('header', 'Kar / Zarar')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-4">
    <a href="{{ route('admin.accounting.index') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Muhasebe</a>
    <form method="GET" class="flex gap-2 items-center">
        <input type="date" name="from" value="{{ $from }}" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
        <input type="date" name="to" value="{{ $to }}" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
        <button type="submit" class="bg-blue-600 hover:bg-blue-500 px-4 py-2 rounded-lg text-sm">Hesapla</button>
    </form>
</div>

<div class="bg-gray-800 rounded-xl border border-gray-700 p-6 max-w-2xl">
    <h3 class="text-lg font-semibold text-white mb-4">Dönem: {{ \Carbon\Carbon::parse($from)->format('d.m.Y') }} – {{ \Carbon\Carbon::parse($to)->format('d.m.Y') }}</h3>
    <table class="w-full text-sm">
        <tbody class="divide-y divide-gray-700">
            <tr>
                <td class="py-3 text-gray-400">Satış geliri (gelen siparişler)</td>
                <td class="py-3 text-right font-semibold text-green-400">₺{{ number_format($revenue, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="py-3 text-gray-400">Mal maliyeti (COGS)</td>
                <td class="py-3 text-right font-semibold text-red-400">- ₺{{ number_format($cogs, 2, ',', '.') }}</td>
            </tr>
            <tr class="border-t-2 border-gray-600">
                <td class="py-3 text-white font-medium">Brüt kar</td>
                <td class="py-3 text-right font-bold {{ $grossProfit >= 0 ? 'text-green-400' : 'text-red-400' }}">₺{{ number_format($grossProfit, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="py-3 text-gray-400">Giderler</td>
                <td class="py-3 text-right font-semibold text-red-400">- ₺{{ number_format($expenses, 2, ',', '.') }}</td>
            </tr>
            <tr class="border-t-2 border-gray-600">
                <td class="py-3 text-white font-bold">Net kar / zarar</td>
                <td class="py-3 text-right text-xl font-bold {{ $netProfit >= 0 ? 'text-green-400' : 'text-red-400' }}">₺{{ number_format($netProfit, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

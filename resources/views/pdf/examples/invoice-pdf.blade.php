@extends('pdf.layouts.pdf-layout')

@push('css')
    @include('pdf.examples.example-pdf-css')
@endpush

@section('title', $title ?? config('app.name'))

@section('content')

    <div class="font-bold italic underline w-full text-center">
        {{ $title }}
    </div>

    <div class="bg-fuchsia-500">
        aqua
    </div>

    <p>
        From: <strong>{{ $from_date }}</strong>  
        <br>
        To: <strong>{{ $to_date }}</strong>
    </p>

    <table class="table w-full">
        <thead>
            <tr>
                <th>#</th>
                <th>Invoice No</th>
                <th>Title</th>
                <th>Date</th>
                <th>Agency</th>
                <th>Total (RM)</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($invoices as $invoice)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $invoice->invoice_no }}</td>
                    <td>{{ $invoice->invoice_title }}</td>
                    <td>{{ $invoice->invoice_date }}</td>
                    <td>{{ $invoice->invoice_agencies }}</td>
                    <td>{{ number_format($invoice->invoice_amount, 2) }}</td>
                </tr>
            @endforeach

            @if($invoices->count() == 0)
                <tr>
                    <td colspan="6" style="text-align:center;">No data found for this date range</td>
                </tr>
            @endif
        </tbody>
    </table>

@endsection

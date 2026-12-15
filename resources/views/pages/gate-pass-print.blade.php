<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Gate Pass</title>
    <style>
        @page {
            margin: 24px 32px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            width: 100%;
            margin: 0;
            padding: 0;
            color: #001028;
            background: #FFFFFF;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
        }

        .header-table {
            width: 100%;
            margin-bottom: 10px;
        }

        .header-table td {
            vertical-align: top;
        }

        .logo-cell {
            width: 140px;
        }

        .logo-cell img {
            max-width: 130px;
            max-height: 80px;
        }

        .company-cell {
            text-align: right;
            color: #5D6975;
        }

        .company-cell .business-name {
            font-size: 1.3em;
            color: #001028;
            font-weight: bold;
        }

        h1.doc-title {
            width: 100%;
            border-top: 1px solid #5D6975;
            border-bottom: 1px solid #5D6975;
            color: #5D6975;
            font-size: 2.2em;
            line-height: 1.6em;
            font-weight: normal;
            text-align: center;
            margin: 10px 0 20px 0;
        }

        .details-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .details-table .label {
            color: #5D6975;
            width: 90px;
            font-size: 0.85em;
            vertical-align: top;
            padding: 2px 10px 2px 0;
        }

        .details-table .value {
            padding: 2px 0;
        }

        table.items {
            width: 100%;
            margin-bottom: 20px;
        }

        table.items th {
            padding: 10px;
            color: #5D6975;
            border-bottom: 1px solid #C1CED9;
            font-weight: normal;
            text-align: center;
        }

        table.items th.service,
        table.items td.service {
            text-align: left;
        }

        table.items td {
            padding: 14px 10px;
            text-align: center;
        }

        table.items tr:nth-child(odd) td {
            background: #F5F5F5;
        }

        .text-alignment {
            text-align: right !important;
        }

        #notices {
            margin-bottom: 20px;
        }

        #notices .notice {
            color: #5D6975;
            font-size: 1.1em;
        }

        .signature-area {
            width: 100%;
            margin-top: 50px;
        }

        .signature-block {
            float: right;
            width: 240px;
            text-align: center;
        }

        .signature-image {
            max-height: 70px;
            max-width: 220px;
            margin-bottom: 4px;
        }

        .signature-line {
            margin-top: 55px;
            border-top: 1px solid #001028;
            width: 220px;
            margin-left: auto;
            margin-right: auto;
        }

        .signature-label {
            margin-top: 6px;
            color: #5D6975;
            font-size: 0.9em;
        }

        footer {
            color: #5D6975;
            width: 100%;
            border-top: 1px solid #C1CED9;
            padding-top: 8px;
            margin-top: 20px;
            text-align: center;
            font-size: 0.85em;
        }
    </style>
</head>

<body>
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @if (auth()->user()->logo && file_exists(public_path('images/' . auth()->user()->logo)))
                    <img src="{{ public_path() }}/images/{{ auth()->user()->logo }}">
                @endif
            </td>
            <td class="company-cell">
                <div class="business-name">{{ auth()->user()->business_name ?: 'Your Business Name' }}</div>
                @php
                    $addressParts = array_filter([
                        auth()->user()->address,
                        auth()->user()->postal_code,
                        auth()->user()->country,
                    ]);
                @endphp
                @if (count($addressParts))
                    <div>{{ implode(', ', $addressParts) }}</div>
                @endif
                @if (auth()->user()->business_phone)
                    <div>{{ auth()->user()->business_phone }}</div>
                @endif
            </td>
        </tr>
    </table>

    <h1 class="doc-title">GATE PASS {{ $gatePass->gate_pass_no }}</h1>

    <table class="details-table">
        <tr>
            <td class="label">M/S</td>
            <td class="value">{{ $gatePass->sale->customer->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">DATE</td>
            <td class="value">{{ $gatePass->date->toFormattedDateString() }}</td>
        </tr>
        <tr>
            <td class="label">DRIVER</td>
            <td class="value">{{ $gatePass->driver->name ?? '-' }}</td>
        </tr>
        @if ($gatePass->driver && $gatePass->driver->mobile)
            <tr>
                <td class="label">MOBILE</td>
                <td class="value">{{ $gatePass->driver->mobile }}</td>
            </tr>
        @endif
        <tr>
            <td class="label">VEHICLE</td>
            <td class="value">{{ $gatePass->vehicle->vehicle_no ?? '-' }}
                @if ($gatePass->vehicle && $gatePass->vehicle->vehicle_type)
                    ({{ $gatePass->vehicle->vehicle_type }})
                @endif
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th class="service">Description</th>
                <th>QTY</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($gatePass->sale->products as $product)
                <tr>
                    <td class="service">{{ $product->product_name }}</td>
                    <td>{{ $product->qty }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="text-alignment">TOTAL</td>
                <td>{{ $gatePass->sale->total_qty }}</td>
            </tr>
        </tbody>
    </table>

    @if ($gatePass->remarks)
        <div id="notices">
            <div><strong>Remarks</strong></div>
            <div class="notice">{{ $gatePass->remarks }}</div>
        </div>
    @endif

    <div class="signature-area">
        <div class="signature-block">
            @if (auth()->user()->print_signature && auth()->user()->signature && file_exists(public_path('images/' . auth()->user()->signature)))
                <img class="signature-image" src="{{ public_path() }}/images/{{ auth()->user()->signature }}">
                <div class="signature-label">Authorized Signature</div>
            @else
                <div class="signature-line"></div>
                <div class="signature-label">Authorized Signature</div>
            @endif
        </div>
    </div>

    <footer>
        Gate pass was created on a computer.
    </footer>
</body>

</html>

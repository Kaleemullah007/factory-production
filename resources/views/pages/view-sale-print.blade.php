<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Invoice</title>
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

        .grand.total {
            border-top: 1px solid #5D6975;
            font-weight: bold;
        }

        #notices {
            margin-bottom: 40px;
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
                @if (auth()->user()->business_email)
                    <div><a href="mailto:{{ auth()->user()->business_email }}">{{ auth()->user()->business_email }}</a></div>
                @endif
            </td>
        </tr>
    </table>

    <h1 class="doc-title">INVOICE {{ $sales->id }}</h1>

    <table class="details-table">
        <tr>
            <td class="label">CUSTOMER</td>
            <td class="value">{{ $sales->customer->name ?? '-' }}</td>
        </tr>
        @php
            $customerAddressParts = array_filter([
                $sales->customer->address ?? null,
                $sales->customer->postal_code ?? null,
                $sales->customer->country ?? null,
            ]);
        @endphp
        @if (count($customerAddressParts))
            <tr>
                <td class="label">ADDRESS</td>
                <td class="value">{{ implode(', ', $customerAddressParts) }}</td>
            </tr>
        @endif
        @if ($sales->customer->email ?? null)
            <tr>
                <td class="label">EMAIL</td>
                <td class="value"><a href="mailto:{{ $sales->customer->email }}">{{ $sales->customer->email }}</a></td>
            </tr>
        @endif
        <tr>
            <td class="label">DATE</td>
            <td class="value">{{ $sales->created_at->toFormattedDateString() }}</td>
        </tr>
        @if ($sales->due_date)
            <tr>
                <td class="label">DUE DATE</td>
                <td class="value">{{ $sales->due_date->toFormattedDateString() }}</td>
            </tr>
        @endif
    </table>

    <table class="items">
        <thead>
            <tr>
                <th class="service">Product Name</th>
                <th>PRICE</th>
                <th>QTY</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sales->products as $sale)
                <tr>
                    <td class="service">{{ $sale->product_name }}</td>
                    <td>{{ auth()->user()->currency }}{{ $sale->sale_price }}</td>
                    <td>{{ $sale->qty }}</td>
                    <td>{{ auth()->user()->currency }}{{ $sale->sale_price * $sale->qty }}</td>
                </tr>
            @endforeach

            <tr>
                <td colspan="3" class="text-alignment">SUBTOTAL</td>
                <td>{{ auth()->user()->currency }}{{ $sales->sub_total }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-alignment">Discount</td>
                <td>{{ auth()->user()->currency }}{{ $sales->discount ?? 0 }}</td>
            </tr>
            <tr>
                <td colspan="3" class="grand total text-alignment">GRAND TOTAL</td>
                <td class="grand total">{{ auth()->user()->currency }}{{ $sales->total }}</td>
            </tr>
        </tbody>
    </table>

    @if (auth()->user()->custom_note || auth()->user()->custom_note_heading)
        <div id="notices">
            <div><strong>{{ auth()->user()->custom_note_heading }}</strong></div>
            <div class="notice">{{ auth()->user()->custom_note }}</div>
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
        Invoice was created on a computer.
    </footer>
</body>

</html>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Gate Pass</title>
    <link rel="stylesheet" href="{{asset('style.css')}}" media="all" />
  </head>
  <body>
      <header class="clearfix">
        @if ($hide == true)
        <div class="invoice-actions">
          <div class="invoice-actions-left">
            <a href="{{ route('sale.show', $gatePass->sale_id) }}" class="btn-secondary"><i class="bi bi-arrow-left-short"></i>Back</a>
          </div>
          <div class="invoice-actions-right">
            <a href="{{ route('gate-pass.print', $gatePass->id) }}" class="btn-success">
                <i class="bi bi-printer"></i>Print</a>
          </div>
        </div>
        @endif

        @if (auth()->user()->logo && file_exists(public_path('images/' . auth()->user()->logo)))
        <div id="logo">
            <img src="/images/{{auth()->user()->logo}}">
        </div>
        @endif

        <h1>GATE PASS {{ $gatePass->gate_pass_no }}</h1>
        @php
            $companyAddressParts = array_filter([
                auth()->user()->address,
                auth()->user()->postal_code,
                auth()->user()->country,
            ]);
        @endphp
        <div id="company" class="clearfix">
          <div>{{ auth()->user()->business_name ?: 'Your Business Name' }}</div>
          @if (count($companyAddressParts))
          <div>{{ implode(', ', $companyAddressParts) }}</div>
          @endif
          @if (auth()->user()->business_phone)
          <div>{{auth()->user()->business_phone}}</div>
          @endif
        </div>
        <div id="project">
          <div><span>Customer</span> Details</div>
          <div><span>Name -</span>{{$gatePass->sale->customer->name ?? '-'}}</div>
          <div><span>DATE</span>{{$gatePass->date->toFormattedDateString()}}</div>
          <div><span>DRIVER</span>{{ $gatePass->driver->name ?? '-' }} ({{ $gatePass->driver->mobile ?? '-' }})</div>
          <div><span>VEHICLE</span>{{ $gatePass->vehicle->vehicle_no ?? '-' }} {{ $gatePass->vehicle->vehicle_type ? '('.$gatePass->vehicle->vehicle_type.')' : '' }}</div>
        </div>
      </header>
      <main>
        <table>
          <thead>
            <tr>
              <th class="service">Description</th>
              <th>QTY</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($gatePass->sale->products as $product)
            <tr>
              <td class="service">{{$product->product_name}}</td>
              <td class="qty">{{$product->qty}}</td>
            </tr>
            @endforeach
            <tr>
              <td class="text-alignment">TOTAL</td>
              <td class="total">{{ $gatePass->sale->total_qty }}</td>
            </tr>
          </tbody>
        </table>
        @if ($gatePass->remarks)
        <div id="notices">
          <div>Remarks</div>
          <div class="notice">{{ $gatePass->remarks }}</div>
        </div>
        @endif
      </main>
      <footer>
        Gate pass was created on a computer.
      </footer>
  </body>
</html>

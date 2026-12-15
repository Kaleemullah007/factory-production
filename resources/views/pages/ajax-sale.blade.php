@include('message')
<div class="table-responsive">
<table class="table border table-striped">
    <thead>
        <tr>
            <th>{{__('en.Id')}}</th>
            <th>{{__('en.Customer')}}</th>
            <th>{{__('en.Product')}}</th>
            <th>{{__('en.Price')}}</th>
            <th>{{__('en.remaining')}}</th>
            <th>{{__('en.Quantity')}}</th>
            <th>{{__('en.Due Date')}}</th>
            <th>{{__('en.Action')}}</th>
        </tr>

    </thead>
    <tbody>
        @if ($sales->count() > 0)


        @php
         if(request('page')>1)

         $counter = ((request('page')-1)*10) +1;
        else
        $counter = 1;
        @endphp
        @foreach ($sales as $sale )
        <tr>

            <td>{{$counter}}</td>
            <td> {{$sale->customer->name}}</td>

            <td>{{$sale->products->pluck('product_name')->join(',')}}</td>
            <td>{{auth()->user()->currency}} {{$sale->total}}</td>
            <td>{{auth()->user()->currency}} {{$sale->remaining_amount}}</td>
            <td>{{$sale->total_qty}}</td>
            <td> @if($sale->due_date) {{$sale->due_date->toFormattedDateString()}} @endif </td>

            <td>
                <a href="{{route('sale.show',$sale->id)}}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="View"
                    class="box border border-1 border-secondary rounded-pill px-2 py-0 fs-6 link-secondary">
                    <i class="bi bi-eye-fill"></i></a>
                <a href="{{route('sale.edit',$sale->id)}}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Edit"
                    class="box border border-1 border-secondary rounded-pill px-2 py-0 fs-6 link-secondary mx-2">
                    <i class="bi bi-pencil"></i></a>
                <a href="{{route('generate-pdf',$sale->id)}}" target="_blank" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ __('en.Print') }}"
                    class="box border border-1 border-secondary rounded-pill px-2 py-0 fs-6 link-secondary me-2">
                    <i class="bi bi-printer-fill"></i></a>
                @if($sale->gatePass)
                <a href="{{route('gate-pass.print',$sale->gatePass->id)}}" target="_blank" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ __('en.Gate Pass') }}"
                    class="box border border-1 border-secondary rounded-pill px-2 py-0 fs-6 link-secondary">
                    <i class="bi bi-truck"></i></a>
                @else
                <a href="{{route('gate-pass.create',$sale->id)}}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ __('en.Create Gate Pass') }}"
                    class="box border border-1 border-secondary rounded-pill px-2 py-0 fs-6 link-secondary">
                    <i class="bi bi-truck"></i></a>
                @endif
            </td>
        </tr>
        @php
            $counter++;
        @endphp
        @endforeach
        @else
        <tr>
            <td class="text-center" colspan="8" >No record found</td>
        </tr>
        @endif

    </tbody>
</table>
</div>

<x-userlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Your Orders</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Orders Table starts-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0 card-no-border">
                                <h3>Your Order Details</h3>
                            </div>
                            <div class="card-body">
                                <div class="dt-ext table-responsive">
                                    <table class="display" id="export-button">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Order ID</th>
                                                <th>Razorpay Order ID</th>
                                                {{-- <th>Razorpay Payment ID</th> --}}
                                                
                                                <th>Amount</th>
                                                <th>Status</th>
                                                 <th>Offer Name</th>
                                                 <th>Offer Discount</th>
                                                {{-- <th>Receipt</th> --}}
                                                <th>Domain Name</th>
                                                <th>Duration(in Years)</th>
                                                <th>Created At</th>
                                                <th>Updated At</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                             @foreach($orders as $order)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td> <!-- Auto-incrementing column -->
                                                    <td>{{ 'Order00'.$order->id }}</td>
                                                    <td>{{ $order->razorpay_order_id }}</td>
                                                    <td>{{ $order->amount }}</td>
                                                    <td>{{ ucfirst($order->status) }}</td>
                                                    <td>{{ $order->offer->title ?? 'No Offer' }}</td>
                                                    <td>{{ $order->discount_amount }}</td>
                                                    <td>{{ $order->domain_name }}</td>
                                                    <td>{{ $order->duration }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i:s') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($order->updated_at)->format('d-m-Y H:i:s') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>        
        </div>
    </div>
    {{-- <script>
        $(document).ready(function() {
    $('#export-button').DataTable({
        "order": [[0, 'desc']],
        "columnDefs": [
            {
                "targets": [ 4 ],  
                "orderable": false 
            },
            {
                "targets": [ 5 ],  
                "orderable": false 
            }
        ]
    });
});

    </script> --}}
</x-userlayout>

<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Order Details</h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0 card-no-border">
                                <h3>Order Details</h3>
                            </div>
                            <div class="card-body">
                               <div class="dt-ext table-responsive">
                                 <table class="display" id="export-button">
                                        <thead>
                                            <tr>
                                                 <th>#</th> 
                                                <th>Order ID</th>
                                                <th>User Name</th>
                                                <th>Razorpay Order ID</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Offer Name</th>
                                                <th>Domain Name</th>
                                                <th>Discount Amount</th>
                                                <th>Duration(in Years)</th>
                                                <th>Created At</th>
                                                <th>Updated At</th>

                                                {{-- <th>Action</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($orders as $order)
                                                <tr>
                                                      <td>{{ $loop->iteration }}</td> 
                                                    <td>{{ 'Order00'.$order->id }}</td>
                                                     <td>{{ $order->user->name ?? 'N/A' }}</td> 
                                                   <td>{{ $order->razorpay_order_id }}</td>
                                                    <td>{{ $order->amount }}</td>
                                                    <td>{{ ucfirst($order->status) }}</td>
                                                     <td>{{ $order->offer->title ?? 'No Offer' }}</td>
                                                    <td>{{ $order->domain_name }} </td>
                                                    <td>{{ $order->discount_amount }}</td>
                                                     <td>{{ $order->duration }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i:s') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($order->updated_at)->format('d-m-Y H:i:s') }}</td>
                                                    {{-- <td>
                                                        <ul class="action">
                                                             <li class="edit">
                                                                <a href="{{ route('admin.edit-order', $order->id) }}"><i class="fa-solid fa-edit"></i></a>
                                                            </li>
                                                            <li class="delete">
                                                                <form action="{{ route('admin.delete-order', $order->id) }}" method="POST" style="display:inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-link text-danger"><i class="fa-solid fa-trash"></i></button>
                                                                </form>
                                                            </li>
                                                        </ul>
                                                    </td> --}}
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
</x-adminlayout>

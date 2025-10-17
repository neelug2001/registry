<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>All Domain Details</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Domain Table starts-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0 card-no-border">
                                <h3>Domain Details for All Users</h3>
                            </div>
                            <div class="card-body">
                                <div class="dt-ext table-responsive">
                                    <table class="display" id="export-button">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Order ID</th>
                                                <th>User Name</th>
                                                <th>Domain Name</th>
                                                <th>Duration (Years)</th>
                                                <th>Expiry Date</th>
                                                <th>Status</th>
                                                <th>Amount Paid</th>
                                                <th>Purchase Date</th>
                                                <th>Last Updated</th>
                                                <th>Offer Name</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($domainDetails as $domain)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td> <!-- Auto-incrementing column -->
                                                    <td>{{ 'Order00'.$domain['order_id'] }}</td>
                                                    <td>{{ $domain['user_name'] }}</td>
                                                    <td>{{ $domain['domain_name'] }}</td>
                                                    <td>{{ $domain['duration'] }}</td>
                                                    <td>{{ $domain['expiry_date'] }}</td>
                                                    <td>
                                                        @if($domain['status'] === 'Active')
                                                            <span class="badge bg-success">{{ $domain['status'] }}</span>
                                                        @else
                                                            <span class="badge bg-danger">{{ $domain['status'] }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $domain['amount'] }} INR</td>
                                                    <td>{{ $domain['created_at'] }}</td>
                                                    <td>{{ $domain['updated_at'] }}</td>
                                                    <td>{{ $domain['offer_name'] }}</td>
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

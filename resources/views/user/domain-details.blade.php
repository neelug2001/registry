<x-userlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Your Domains</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Domain Table starts-->
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0 card-no-border">
                                <h3>Your Domain Details</h3>
                            </div>
                            <div class="card-body">
                                <div class="dt-ext table-responsive">
                                    <table class="display" id="export-button">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Domain Name</th>
                                                <th>Extension</th>
                                                <th>Price</th>
                                                <th>Currency</th>
                                                <th>Status</th>
                                                <th>Document Status</th>
                                                <th>Expiry Date</th>
                                                <th>Created At</th>
                                                <th>Last Updated</th>
                                                <th>Manage</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($domainDetails as $domain)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $domain['domain_name'] }}</td>
                                                    <td>{{ $domain['extension'] }}</td>
                                                    <td>{{ $domain['price'] }}</td>
                                                    <td>{{ $domain['currency'] }}</td>
                                                    <td>
                                                        @php
                                                            $statusClass = match($domain['status']) {
                                                                'Active' => 'bg-success',
                                                                'Expired' => 'bg-secondary',
                                                                'Pending' => 'bg-warning',
                                                                'Suspended' => 'bg-danger',
                                                                default => 'bg-info',
                                                            };
                                                        @endphp
                                                        <span class="badge {{ $statusClass }}">
                                                            {{ $domain['status'] }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark" style="color:black !important">
                                                            {{ $domain['document_status'] }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $domain['expiry_date'] ?? 'N/A' }}</td>
                                                    <td>{{ $domain['created_at'] }}</td>
                                                    <td>{{ $domain['updated_at'] }}</td>
                                                   
                                                    <td>
                                                        <a href="{{ route('dns.manage', ['domain' => $domain['domain_name']]) }}" class="btn btn-primary btn-sm">
                                                            Manage
                                                        </a>
                                                    </td>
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
</x-userlayout>

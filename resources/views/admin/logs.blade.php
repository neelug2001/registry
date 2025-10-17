<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Admin Login/Logout Report</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Logs Table starts-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0 card-no-border">
                                <h3>Login Activity</h3>
                            </div>
                            <div class="card-body">
                                <div class="dt-ext table-responsive">
                                    <table class="display" id="export-button">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Email</th>
                                                <th>Action</th>
                                                <th>Logged At</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($logs as $log)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $log->email }}</td>
                                                    <td>
                                                        @if($log->action === 'login')
                                                            <span class="badge badge-success">Login</span>
                                                        @elseif($log->action === 'logout')
                                                            <span class="badge badge-warning">Logout</span>
                                                        @elseif($log->action === 'failed_login')
                                                            <span class="badge badge-danger">Failed Login</span>
                                                        @else
                                                            {{ ucfirst($log->action) }}
                                                        @endif
                                                    </td>
                                                     <td>{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-3">
                                    {{ $logs->links() }}
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>        
        </div>
    </div>

</x-adminlayout>

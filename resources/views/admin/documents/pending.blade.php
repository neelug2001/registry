<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <h2>Pending User Documents</h2>
            </div>
        </div>

        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($pendingUploads->isEmpty())
                <div class="alert alert-info">No pending or rejected documents found.</div>
            @else
                @foreach($pendingUploads as $userId => $uploads)
                    @php
                        // Check if all documents for this user are approved
                        $allApproved = $uploads->every(fn($upload) => $upload->status == 1);
                    @endphp

                    @if($allApproved)
                        <!-- Skip this user if all documents are approved -->
                        @continue
                    @endif

                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>User: {{ $uploads->first()->user->name }}</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Document Name</th>
                                        <th>File</th>
                                        <th>Uploaded On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($uploads as $upload)
                                        <tr>
                                            <td>{{ $upload->document->title }}</td>
                                            <td>
                                                <a href="{{ asset('public/' . $upload->file_path) }}" target="_blank">View</a>
                                            </td>
                                            <td>{{ $upload->created_at->format('d-m-Y H:i') }}</td>
                                            <td>
                                                @if($upload->status == 0)
                                                    <!-- Pending document, allow approval or rejection -->
                                                    <form action="{{ route('admin.documents.verify', $upload->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <input type="hidden" name="status" value="1">
                                                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                                    </form>
                                                    <form action="{{ route('admin.documents.verify', $upload->id) }}" method="POST" style="display:inline; margin-left: 5px;">
                                                        @csrf
                                                        <input type="hidden" name="status" value="2">
                                                        <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                                    </form>
                                                @elseif($upload->status == 2)
                                                     <form action="{{ route('admin.documents.verify', $upload->id) }}" method="POST" enctype="multipart/form-data" style="display:inline;">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="file" name="document" class="form-control mb-2" accept=".jpg,.jpeg,.png,.pdf" required>
                                                        <button type="submit" class="btn btn-primary btn-sm">Submit New Document</button>
                                                    </form>
                                                @elseif($upload->status == 3)
                                                    <span class="badge bg-danger">Previously Rejected</span>
                                                    {{-- <a href="{{ asset('storage/' . $upload->file_path) }}" target="_blank" class="btn btn-link btn-sm">View</a> --}}
                                                @else
                                                    <button class="btn btn-secondary btn-sm" disabled>Approved</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-adminlayout>

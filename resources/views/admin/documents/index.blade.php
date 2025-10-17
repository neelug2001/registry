<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Documents List</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header card-no-border pb-0">
                            <h3>All Documents</h3>
                            <a href="{{ route('admin.documents.create') }}" class="btn btn-primary btn-sm mb-4 mt-4">Add Document</a>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Size (KB)</th>
                                        <th>Status</th>
                                        <th>Required</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($documents as $document)
                                    <tr>
                                        <td>{{ $document->title }}</td>
                                        <td>{{ $document->description }}</td>
                                        <td>{{ $document->size }}</td>
                                        <td>{{ $document->status ? 'Active' : 'Inactive' }}</td>
                                        <td>{{ $document->required ? 'Required' : 'Optional' }}</td>
                                        <td>
                                            <a href="{{ route('admin.documents.edit', $document->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('admin.documents.destroy', $document->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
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

    <script>
        function confirmDelete() {
            return confirm('Are you sure you want to delete this document?');
        }
    </script>
</x-adminlayout>

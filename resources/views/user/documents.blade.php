<x-userlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Your Uploaded Documents</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>Uploaded Documents</h3>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if($uploads->isEmpty())

                                {{-- <p>No documents uploaded yet.</p> --}}



                                  <form method="POST" class="mt-3" action="{{ route('documents.upload') }}" enctype="multipart/form-data">
                                    @csrf
                                    @foreach($documents as $document)
                                        <div class="form-group mt-3">
                                            <label for="document_{{ $document->id }}" style="font-weight:700">{{ $document->title }}</label>
                                            <p>{{ $document->description }}</p>

                                            @if($document->required_document_sample && !empty($document->required_document_sample))
                                                <p><strong>Sample:</strong> 
                                                    <img src="{{ asset('public/' . $document->required_document_sample) }}" alt="Sample" width="100">
                                                </p>
                                            @endif

                                            <input type="file" name="documents[{{ $document->id }}]" id="document_{{ $document->id }}" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>

                                            <input type="hidden" name="document_ids[]" value="{{ $document->id }}">
                                        </div>

                                    @endforeach
                                    <br>
                                    <button type="submit" class="btn btn-primary">Submit Documents</button>
                                </form>
                            @else
                                <!-- Display list of uploaded documents -->
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Document Name</th>
                                            <th>File</th>
                                            <th>Status</th>
                                            <th>Upload Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($uploads as $upload)
                                            <tr>
                                                <td>{{ $upload->document->title }}</td>
                                                <td>
                                                    <a href="{{ asset('public/' . $upload->file_path) }}" target="_blank">View Document</a>
                                                </td>
                                                <td>
                                                    @if($upload->status == 0)
                                                        <span class="badge bg-warning">Pending</span>
                                                    @elseif($upload->status == 2)
                                                     <span class="badge bg-danger">rejected</span>
                                                      @elseif($upload->status == 3)
                                                     <span class="badge bg-danger">rejected</span>
                                                    @else
                                                        <span class="badge bg-success">Approved</span>
                                                    @endif
                                                </td>
                                                <td>{{ $upload->created_at->format('d-m-Y') }}</td>
                                                <td>
                                                    @if($upload->status == 0)
                                                        {{-- <form action="{{ route('documents.update', $upload->id) }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="file" name="document" class="form-control mb-2" accept=".jpg,.jpeg,.png,.pdf" required>
                                                            <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                                        </form> --}}

                                                         <button class="btn btn-warning btn-sm" disabled>Pending</button>
                                                     
                                                         @elseif($upload->status == 2)
                                                       

                                                        <!-- Upload New Document -->
                                                        <form action="{{ route('documents.storeNewDocument', $upload->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                                                            @csrf
                                                            <input type="file" name="document" class="form-control mb-2" accept=".jpg,.jpeg,.png,.pdf" required>
                                                            <button type="submit" class="btn btn-primary btn-sm">Submit New Document</button>
                                                        </form>
                                                     @elseif($upload->status == 3)
                                                       
                                                    <button class="btn btn-danger btn-sm" disabled>Previously Rejected</button>
                                                     
                                                    @else
                                                        <!-- If approved, disable update -->
                                                        <button class="btn btn-secondary btn-sm" disabled>Approved</button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-userlayout>

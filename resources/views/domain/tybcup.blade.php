<x-userlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Payment Successful page</h2>
                    </div>
                </div>
            </div>


            <div class="row mt-4">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="form-completed">
                                <img src="{{ asset('public/assets/images/gif/success/successful.gif') }}" alt="successful" />
                                <h5 class="f-w-700 mt-3">Payment Successfully Completed</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header card-no-border pb-0">
                           <h2>Document Submission Required for .IN Domain Purchase</h2>
                            <p class="text-muted mt-2">
                                As per registry guidelines, you are required to submit valid documents to complete the purchase of a .IN domain.
                            </p>
                        </div>
                        <div class="card-body">

                            @if (!$allUploaded && $previousUploads->isNotEmpty())
                                <div class="form-group">
                                    <label style="font-weight:600;">Select document submission method:</label><br>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="doc_option" id="reuseOption" value="reuse">
                                        <label class="form-check-label" for="reuseOption"> Use Previously Uploaded Documents</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="doc_option" id="uploadOption" value="upload">
                                        <label class="form-check-label" for="uploadOption"> Upload New Documents</label>
                                    </div>
                                </div>

                                <form id="reuseForm" method="POST" action="{{ route('documents.reuse') }}" style="display:none;">
                                    @csrf
                                    <input type="hidden" name="domain_id" value="{{ $domainId }}">
                                    <button type="submit" class="btn btn-primary mt-3">Submit Previously Uploaded Documents</button>
                                </form>

                                 <form id="uploadForm" method="POST" action="{{ route('documents.upload') }}" enctype="multipart/form-data" style="display:none;">
                                    @csrf
                                    <input type="hidden" name="domain_id" value="{{ $domainId }}">
                                    @foreach($documents as $document)
                                        <div class="form-group mt-3">
                                            <label for="document_{{ $document->id }}" style="font-weight:700">{{ $document->title }}</label>
                                            <p>{{ $document->description }}</p>

                                            @if($document->required_document_sample)
                                                <p><strong>Sample:</strong> 
                                                    <img src="{{ asset('public/' . $document->required_document_sample) }}" alt="Sample" width="100">
                                                </p>
                                            @endif

                                            <input type="file" name="documents[{{ $document->id }}]" id="document_{{ $document->id }}" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                            <input type="hidden" name="document_ids[]" value="{{ $document->id }}">
                                        </div>
                                    @endforeach
                                    <br>
                                    <button type="submit" class="btn btn-primary">📤 Upload Documents</button>
                                </form>

                            @elseif($allUploaded)
                                 <div class="alert alert-success">
                                    ✅ All required documents have already been uploaded.
                                </div>
                                <a href="{{ route('user.documents') }}" class="btn btn-success mt-2">
                                    📁 View Submitted Documents
                                </a>
                            @else
                                <form method="POST" action="{{ route('documents.upload') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="domain_id" value="{{ $domainId }}">
                                    @foreach($documents as $document)
                                        <div class="form-group mt-3">
                                            <label for="document_{{ $document->id }}" style="font-weight:700">{{ $document->title }}</label>
                                            <p>{{ $document->description }}</p>

                                            @if($document->required_document_sample)
                                                <p><strong>Sample:</strong> 
                                                    <img src="{{ asset('public/' . $document->required_document_sample) }}" alt="Sample" width="100">
                                                </p>
                                            @endif

                                            <input type="file" name="documents[{{ $document->id }}]" id="document_{{ $document->id }}" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                            <input type="hidden" name="document_ids[]" value="{{ $document->id }}">
                                        </div>
                                    @endforeach
                                    <br>
                                    <button type="submit" class="btn btn-primary">📤 Upload Documents</button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reuseOption = document.getElementById('reuseOption');
            const uploadOption = document.getElementById('uploadOption');
            const reuseForm = document.getElementById('reuseForm');
            const uploadForm = document.getElementById('uploadForm');

            if (reuseOption && uploadOption) {
                reuseOption.addEventListener('change', function () {
                    if (this.checked) {
                        reuseForm.style.display = 'block';
                        uploadForm.style.display = 'none';
                    }
                });

                uploadOption.addEventListener('change', function () {
                    if (this.checked) {
                        reuseForm.style.display = 'none';
                        uploadForm.style.display = 'block';
                    }
                });
            }
        });
    </script>
</x-userlayout>

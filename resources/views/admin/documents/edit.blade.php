<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Edit Document</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header card-no-border pb-0">
                            <h3>Edit Document</h3>
                        </div>
                        <div class="card-body">
                           <form action="{{ route('admin.documents.update', $document->id) }}" method="POST" class="row g-3 needs-validation custom-input tooltip-valid validation-forms" novalidate enctype="multipart/form-data">
    @csrf
    @method('PUT')
                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="title">Title</label>
                                    <input class="form-control" id="title" name="title" type="text" value="{{ old('title', $document->title) }}" required>
                                    <div class="invalid-tooltip">Please provide a valid title.</div>
                                </div>

                               

                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="size">Size (KB)</label>
                                    <input class="form-control" id="size" name="size" type="number" value="{{ old('size', $document->size) }}" required>
                                    <div class="invalid-tooltip">Please provide a valid size.</div>
                                </div>

                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="status">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="1" {{ old('status', $document->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $document->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <div class="invalid-tooltip">Please select a valid status.</div>
                                </div>

                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="type">Document Type</label>
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="1" {{ old('type', $document->required) == 1 ? 'selected' : '' }}>Required</option>
                                        <option value="0" {{ old('type', $document->required) == 0 ? 'selected' : '' }}>Optional</option>
                                    </select>
                                    <div class="invalid-tooltip">Please select a valid type.</div>
                                </div>

                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="required_document_sample">Document Sample</label>
                                    <input class="form-control" type="file" id="required_document_sample" name="required_document_sample">
                                    @if($document->required_document_sample)
                             <div class="mt-2">
                                <strong>Current File:</strong> 
                                <a href="{{ asset('public/'.$document->required_document_sample) }}" target="_blank">View File</a>
                            </div>






                                    @endif
                                    <div class="invalid-tooltip">Please upload a valid file.</div>
                                </div>


                                 <div class="col-md-4 position-relative">
                                    <label class="form-label" for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Document description">{{ old('description', $document->description) }}</textarea>
                                    <div class="invalid-tooltip">Please provide a valid description.</div>
                                </div>


                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Update Document</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-adminlayout>

<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Add New Document</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header card-no-border pb-0">
                            <h3>Document Form</h3>
                            <p class="mt-1 mb-0">
                               Please fill in the details of the new document.
                            </p>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 needs-validation custom-input tooltip-valid validation-forms" novalidate>
                                @csrf
                                
                                <!-- Document Title -->
                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="title">Title</label>
                                    <input class="form-control" id="title" name="title" type="text" placeholder="Document Title" required>
                                    <div class="invalid-tooltip">Please provide a valid title.</div>
                                </div>

                                <!-- Document Description -->
                               

                                <!-- Document Size -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="size">Size (KB)</label>
                                    <input class="form-control" id="size" name="size" type="number" placeholder="Document size in KB" required>
                                    <div class="invalid-tooltip">Please provide a valid size.</div>
                                </div>

                                <!-- Document Status -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="status">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <div class="invalid-tooltip">Please select a valid status.</div>
                                </div>

                                <!-- Required Document Sample (File Upload) -->
                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="required_document_sample">Required Document Sample</label>
                                    <input class="form-control" id="required_document_sample" name="required_document_sample" type="file">
                                    <div class="invalid-tooltip">Please upload a valid document sample.</div>
                                </div>

                                <!-- Document Type -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="type">Document Type</label>
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="1" selected>Required</option>
                                        <option value="0">Optional</option>
                                    </select>
                                    <div class="invalid-tooltip">Please select a valid type.</div>
                                </div>


                                 <div class="col-md-4 position-relative">
                                    <label class="form-label" for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Description of the document"></textarea>
                                    <div class="invalid-tooltip">Please provide a valid description.</div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Submit Form</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
    </div>
</x-adminlayout>

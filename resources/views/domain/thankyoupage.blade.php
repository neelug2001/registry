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

                            @if($allUploaded)
                                <div class="alert alert-success">
                                    All required documents have already been uploaded.
                                </div>
                            @else
                                <form method="POST" action="{{ route('documents.uploadOrReuse') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="domain_id" value="{{ $domainId }}">

                                    @foreach($documents as $document)
                                        <div class="form-group mt-4 p-3 border rounded">
                                            <label style="font-weight:700;">{{ $document->title }}</label>
                                            <p>{{ $document->description }}</p>

                                          {{-- PDF Preview for Reused Document --}}
                                            <div class="pdf-icon-preview" id="pdf_icon_{{ $document->id }}">
                                                <a href="#" target="_blank" id="pdf_link_{{ $document->id }}">
                                                    <img src="https://img.icons8.com/ios-filled/100/pdf.png" alt="PDF Preview">
                                                </a>
                                            </div>

                                            @php
                                                $prevUploadsForDoc = $previousUploads->where('document_id', $document->id);
                                            @endphp

                                            @if($prevUploadsForDoc->isNotEmpty())
                                                <div class="mb-2">
                                                    <label for="reuse_select_{{ $document->id }}" style="font-weight:600;">Reuse Previously Uploaded Document (optional)</label>
                                                    <select name="documents[{{ $document->id }}][reuse]" id="reuse_select_{{ $document->id }}" class="form-control reuse-select" data-docid="{{ $document->id }}">
                                                        <option value="">-- Select previously uploaded document --</option>
                                                        @foreach($prevUploadsForDoc as $upload)
                                                            <option
                                                                value="{{ $upload->id }}"
                                                                data-file="{{ asset('public/' . $upload->file_path) }}"
                                                            >
                                                                {{ $upload->user_label }} (Uploaded on {{ $upload->created_at->format('d M Y') }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif

                                            {{-- Upload Fields --}}
                                            <div class="upload-fields" id="upload_fields_{{ $document->id }}">
                                                <div class="upload-inline">
                                                    <label for="file_{{ $document->id }}" class="mb-0" style="min-width: 150px;">Upload New Document</label>
                                                    <input
                                                        type="file"
                                                        name="documents[{{ $document->id }}][file]"
                                                        id="file_{{ $document->id }}"
                                                        class="form-control"
                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                        {{ $prevUploadsForDoc->isEmpty() ? 'required' : '' }}
                                                    >

                                                    <input
                                                        type="text"
                                                        name="documents[{{ $document->id }}][label]"
                                                        class="form-control"
                                                        placeholder="Enter label (e.g., My PAN Card)"
                                                        {{ $prevUploadsForDoc->isEmpty() ? 'required' : '' }}
                                                    >
                                                </div>
                                            </div>

                                            
                                        </div>
                                    @endforeach

                                    <button type="submit" class="btn btn-primary mt-3">Submit Documents</button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reuseSelects = document.querySelectorAll('.reuse-select');

            reuseSelects.forEach(function (select) {
                select.addEventListener('change', function () {
                    const docId = this.dataset.docid;
                    const uploadFields = document.getElementById('upload_fields_' + docId);
                    const pdfIcon = document.getElementById('pdf_icon_' + docId);
                    const pdfLink = document.getElementById('pdf_link_' + docId);

                    const selectedOption = this.options[this.selectedIndex];
                    const selectedId = this.value;

                    if (selectedId) {
                        // Hide upload fields
                        uploadFields.style.display = 'none';
                        const fileInput = uploadFields.querySelector('input[type="file"]');
                        const labelInput = uploadFields.querySelector('input[type="text"]');
                        if (fileInput) fileInput.required = false;
                        if (labelInput) labelInput.required = false;

                        // Show preview PDF icon
                        const filePath = selectedOption.getAttribute('data-file');
                        if (filePath) {
                            pdfLink.href = filePath;
                            pdfIcon.style.display = 'block';
                        }
                    } else {
                        // Show upload fields
                        uploadFields.style.display = 'block';
                        const fileInput = uploadFields.querySelector('input[type="file"]');
                        const labelInput = uploadFields.querySelector('input[type="text"]');
                        if (fileInput) fileInput.required = true;
                        if (labelInput) labelInput.required = true;

                        // Hide PDF icon
                        pdfIcon.style.display = 'none';
                    }
                });

                // Trigger on load
                select.dispatchEvent(new Event('change'));
            });

            // Hide preview if a new file is selected (we don't show icon for new uploads)
            document.querySelectorAll('input[type="file"]').forEach(input => {
                input.addEventListener('change', function () {
                    const docId = this.id.split('_')[1];
                    const pdfIcon = document.getElementById('pdf_icon_' + docId);
                    if (pdfIcon) pdfIcon.style.display = 'none';
                });
            });
        });
    </script>

    {{-- CSS --}}
    <style>
        .upload-inline {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .upload-inline input[type="file"],
        .upload-inline input[type="text"] {
            flex: 1;
        }

        .pdf-icon-preview {
            display: none;
            margin-top: 15px;
        }

        .pdf-icon-preview img {
            width: 80px;
            height: 80px;
            cursor: pointer;
        }
    </style>
</x-userlayout>

<x-userlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                Manage DNS for domain: <strong>{{ $domain }}</strong>
            </div>
        </div>
        <br>
        <div class="container-fluid dashboard-3">
            <div class="row">
                <div class="col-xxl-12 col-xl-12 order-xl-12 order-xxl-0 col-sm-12 box-col-12">
                    <div class="card target-card overflow-hidden">
                        <div class="card-body p-4">

                            @if($isCustom)
                                <p>You are using <strong>custom name servers</strong></p>
                            @else
                                <p>You are using <strong>default admin name servers</strong></p>
                            @endif

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form method="POST" action="{{ route('dns.save', ['domain' => $domain]) }}">
                                @csrf

                                <div class="mb-4">
                                    <label class="form-label">
                                        <input type="radio" name="use_admin_ns" value="1" {{ $isCustom ? '' : 'checked' }}>
                                        Use Default Admin Nameservers
                                    </label>
                                    <div class="admin-ns-list mt-2" style="margin-left: 25px;">
                                        <input type="text" class="form-control mb-2" value="{{ $adminNameServers->primary_name_server }}" readonly disabled>
                                        @foreach(json_decode($adminNameServers->secondary_name_server) as $ns)
                                            @if($ns)
                                                <input type="text" class="form-control mb-2" value="{{ $ns }}" readonly disabled>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">
                                        <input type="radio" name="use_admin_ns" value="0" {{ $isCustom ? 'checked' : '' }}>
                                        Use Custom Nameservers
                                    </label>
                                    <div class="custom-ns-list mt-2" style="margin-left: 25px;">
                                        @php
                                            $customNSArray = $userCustomNSRecords->pluck('data')->toArray();
                                            $maxInputs = 5;
                                        @endphp
                                        @for($i = 0; $i < $maxInputs; $i++)
                                            <input type="text" name="custom_ns[]" class="form-control mb-2"
                                                   value="{{ $customNSArray[$i] ?? '' }}" {{ $isCustom ? '' : 'disabled' }}>
                                        @endfor
                                    </div>
                                </div>

                                @if($isCustom)
                                    <div class="mb-3">
                                        <label class="form-label">Enable DNSSEC?</label><br>
                                        <label><input type="radio" name="enable_dnssec" value="1" {{ count($dnssecRecords) > 0 ? 'checked' : '' }}> Yes</label>
                                        <label class="ms-3"><input type="radio" name="enable_dnssec" value="0" {{ count($dnssecRecords) === 0 ? 'checked' : '' }}> No</label>
                                    </div>

                                    <div class="mt-3" id="dnssec-section" style="display: {{ count($dnssecRecords) > 0 ? 'block' : 'none' }};">
                                        <h4>DNSSEC Records</h4>
                                        </br>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Key Tag</th>
                                                    <th>Algorithm</th>
                                                    <th>Digest Type</th>
                                                    <th>Digest</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($dnssecRecords as $index => $record)
                                                <tr>
                                                    <td><input type="text" name="dnssec[{{ $index }}][key_tag]" value="{{ $record->key_tag }}" class="form-control"></td>
                                                    <td>
                                                        <select name="dnssec[{{ $index }}][algorithm]" class="form-control">
                                                            @foreach($algorithms as $algo)
                                                                <option value="{{ $algo->name }}" {{ $algo->name == $record->algorithm ? 'selected' : '' }}>{{ $algo->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td><input type="text" name="dnssec[{{ $index }}][digest_type]" value="{{ $record->digest_type }}" class="form-control"></td>
                                                    <td><input type="text" name="dnssec[{{ $index }}][digest]" value="{{ $record->digest }}" class="form-control"></td>
                                                </tr>
                                                @endforeach

                                                @for ($i = count($dnssecRecords); $i < 3; $i++)
                                                <tr>
                                                    <td><input type="text" name="dnssec[{{ $i }}][key_tag]" placeholder="Key Tag" class="form-control"></td>
                                                    <td>
                                                        <select name="dnssec[{{ $i }}][algorithm]" class="form-control">
                                                            <option value="">Select Algorithm</option>
                                                            @foreach($algorithms as $algo)
                                                                <option value="{{ $algo->name }}">{{ $algo->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td><input type="text" name="dnssec[{{ $i }}][digest_type]" placeholder="Digest Type" class="form-control"></td>
                                                    <td><input type="text" name="dnssec[{{ $i }}][digest]" placeholder="Digest" class="form-control"></td>
                                                </tr>
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                <button type="submit" class="btn btn-primary">Save DNS & DNSSEC Settings</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const adminRadio = document.querySelector('input[name="use_admin_ns"][value="1"]');
            const customRadio = document.querySelector('input[name="use_admin_ns"][value="0"]');
            const customInputs = document.querySelectorAll('.custom-ns-list input');

            function toggleInputs() {
                const useCustom = customRadio.checked;
                customInputs.forEach(input => input.disabled = !useCustom);
            }

            toggleInputs();
            adminRadio.addEventListener('change', toggleInputs);
            customRadio.addEventListener('change', toggleInputs);

            const dnssecRadios = document.querySelectorAll('input[name="enable_dnssec"]');
            const dnssecSection = document.getElementById('dnssec-section');
            dnssecRadios.forEach(radio => {
                radio.addEventListener('change', function () {
                    dnssecSection.style.display = this.value === '1' ? 'block' : 'none';
                });
            });
        });
    </script>
</x-userlayout>

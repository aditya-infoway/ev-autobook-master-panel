@extends('layouts.app')
@section('title', isset($companyData) ? 'Edit Company' : 'Create Company')

@section('content')
<style>
    .error{
        color: red;
    }
    .toggle-switch-btn {
        position: relative;
        width: 52px;
        height: 26px;
    }

    .toggle-switch-btn input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-switch-btn label {
        position: absolute;
        cursor: pointer;
        background: #ccc;
        border-radius: 50px;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        transition: 0.3s;
    }

    .toggle-switch-btn label::before {
        content: "";
        position: absolute;
        width: 22px;
        height: 22px;
        left: 2px;
        bottom: 2px;
        background: #fff;
        border-radius: 50%;
        transition: 0.3s;
    }

    .toggle-switch-btn input:checked + label {
        background: #28a745; /* green ON */
    }

    .toggle-switch-btn input:checked + label::before {
        transform: translateX(26px);
    }
</style>
<div class="page-wrapper bg-light-blue">
    <!-- Main Wrapper -->
    <div class="main-wrapper  purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">{{ isset($useraccount) ? 'Edit Company' : 'Create Company' }}</div>
            <a href="{{ route('company.index') }}" class="btn btn-primary px-4 me-3"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        {{-- Note: we still submit via AJAX; action is only a fallback --}}
        <form id="companyForm" enctype="multipart/form-data" method="POST" onsubmit="return false;">
            @csrf

            {{-- If editing, keep encryptedId hidden (useful for JS too) --}}
            <input type="hidden" name="encryptedId" id="encryptedId" value="{{ old('encryptedId', $encryptedId ?? '') }}">

            <div class="row g-4">
                <!-- LEFT COLUMN -->
                <div class="col-lg-6 border-right">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Company Name</label>
                            <input type="text" class="form-control form-control-solid" id="companyName" name="companyName" placeholder="Company Name" />
                            <input type="hidden" name="companyId" id="companyId">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Country</label>
                            <select class="form-control form-control-solid select2" name="countryId" id="countryId" data-placeholder="Select Country">
                                <option value="" selected>Select Country</option>
                            </select>
                            <span id="countryIdError"></span>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">State</label>
                            <select class="form-control form-control-solid select2" name="stateId" id="stateId" data-placeholder="Select State">
                                <option value="" selected>Select State</option>
                            </select>
                        <span id="stateIdError"></span>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">City</label>
                            <select class="form-control form-control-solid select2" name="cityId" id="cityId" data-placeholder="Select City">
                                <option value="" selected>Select City</option>
                            </select>
                            <span id="cityIdError"></span>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Address</label>
                            <textarea class="form-control form-control-solid" id="companyAddress" name="companyAddress" placeholder="Address"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pincode</label>
                            <input type="text" class="form-control form-control-solid" id="pincode" name="pincode" placeholder="Pincode" />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Contact No</label>
                           <input type="text" class="form-control form-control-solid" id="contactNo" name="contactNo" placeholder="Contact No" />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Whatsapp No</label>
                            <input type="text" class="form-control form-control-solid" id="whatsappNo" name="whatsappNo" placeholder="Whatsapp No" />
                        </div>

                        <!-- City, Area -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="text" class="form-control form-control-solid" id="gmail" name="gmail" placeholder="Email" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Birth Date</label>
                            <input type="date" class="form-control form-control-solid" id="birthDate" name="birthDate" />
                        </div>
                        
                    </div>
                    <h5 class="section-title">Registration Details</h5>

                    <div class="row g-3">
                        <!-- Phone, Mobile -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Registration Date</label>
                            <input type="date" class="form-control form-control-solid" id="registrationDate" name="registrationDate" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Expiry Date</label>
                            <input type="date" class="form-control form-control-solid" id="expiryDate" name="expiryDate" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Company Size</label>
                            <select class="form-control form-control-solid" name="companySize" id="companySize">
                                <option value="" selected>Select Company Size</option>
                                <option value="0-5">0-5</option>
                                <option value="5-10">5-10</option>
                                <option value="10-15">10-15</option>
                                <option value="15-other">15-other</option>
                            </select>
                            <span id="companySizeError"></span>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label fw-bold">Invoice after order</label>
                                <input type="hidden" name="invoiceType" value="0">
                                <div class="toggle-switch-btn">
                                    <input type="checkbox" id="invoiceType" name="invoiceType" checked>
                                    <label for="invoiceType"></label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Business Type</label>
                            <select class="form-control form-control-solid" name="businessType" id="businessType">
                                <option value="" selected disabled>Select Business Type</option>
                                <option value="2 Wheeler">2 Wheeler</option>
                                <option value="3 Wheeler">3 Wheeler</option>
                                <option value="4 Wheeler">4 Wheeler</option>
                                <option value="Tractor">Tractor</option>
                            </select>
                            <span id="businessTypeError"></span>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Module Type</label>
                            <select class="form-control form-control-solid select2" name="moduleType[]" id="moduleType" multiple>
                                <option value="Sales">Sales</option>
                                <option value="WorkShop">WorkShop</option>
                                <option value="HRMS">HRMS</option>
                            </select>
                            <span id="moduleTypeError"></span>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">RTO Position</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="rtoPosition" value="Single Department" checked>
                                    <label class="form-check-label fw-bold">Single Department</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="rtoPosition" value="Both Department">
                                    <label class="form-check-label fw-bold">Both Department</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Purchase & Sale Bill Numbering Type</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="purchaseBillSerial"
                                        id="purchaseBillSerialParticular" value="Individual Series" checked>
                                    <label class="form-check-label fw-bold" for="purchaseBillSerialParticular">Individual Series</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="purchaseBillSerial"
                                        id="purchaseBillSerialMerge" value="Common Series">
                                    <label class="form-check-label fw-bold" for="purchaseBillSerialMerge">Common Series</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">GST No</label>
                            <input type="text" class="form-control form-control-solid" id="GSTNo" name="GSTNo" placeholder="GST No" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">PAN No</label>
                            <input type="text" class="form-control form-control-solid" id="panNo" name="panNo" placeholder="PAN No" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" class="form-control form-control-solid" id="password" name="password" placeholder="Password" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Confirm Password</label>
                           <input type="password" class="form-control form-control-solid" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" />
                        </div>

                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-lg-6">
                    <h5 class="section-title">Prefix Settings</h5>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Purchase Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="purchasePrefix" name="purchasePrefix" placeholder="Purchase Prefix" />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sales Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="salesPrefix" name="salesPrefix" placeholder="Sales Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Quotation Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="quotationPrefix" name="quotationPrefix" placeholder="Quotation Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Order Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="orderPrefix" name="orderPrefix" placeholder="Order Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Booking Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="bookingPrefix" name="bookingPrefix" placeholder="Booking Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Invoice Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="invoicePrefix" name="invoicePrefix" placeholder="Invoice Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Docket Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="docketPrefix" name="docketPrefix" placeholder="Docket Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Cash Payment Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="cashPaymentPrefix" name="cashPaymentPrefix" placeholder="Cash Payment Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Cash Recept Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="cashReceptPrefix" name="cashReceptPrefix" placeholder="Cash Recept Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Bank Payment Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="bankPaymentPrefix" name="bankPaymentPrefix" placeholder="Bank Payment Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Bank Recept Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="bankReceptPrefix" name="bankReceptPrefix" placeholder="Bank Recept Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Journal Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="journalPrefix" name="journalPrefix" placeholder="Journal Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Vehicle SR Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="vehicleSrPrefix" name="vehicleSrPrefix" placeholder="Vehicle SR Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">WorkShop Purchase Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="workshopPurchasePrefix" name="workshopPurchasePrefix" placeholder="WorkShop Purchase Prefix" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Job Card Prefix</label>
                            <input type="text" class="form-control form-control-solid" id="jobCardPrefix" name="jobCardPrefix" placeholder="Job Card Prefix" />
                        </div>

                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-4" id="addCreateAccountSubmitBtn">Save</button>
                <a href="{{ route('company.index') }}" class="btn btn-secondary px-4 ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    // CSRF token for AJAX (also used in form submit)
    var csrf = $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}';

    window.companyData = @json($companyData ?? null);

    // ✅ ONLY THIS
    if (window.companyData) {
        fillEditData(window.companyData);
    } else {
        loadCountries(); // add mode
    }

    let currentStep = 1;
    const totalSteps = 3;

       // ---------- helper: normalize date to yyyy-mm-dd for <input type="date"> ----------
        function formatDateForInput(d) {
            if (!d) return '';
            // already yyyy-mm-dd?
            if (/^\d{4}-\d{2}-\d{2}$/.test(d)) return d;
            // dd-mm-yyyy -> yyyy-mm-dd
            var m = d.match(/^(\d{2})-(\d{2})-(\d{4})$/);
            if (m) return m[3] + '-' + m[2] + '-' + m[1];
            // try parsing ISO-ish fallback
            var dt = new Date(d);
            if (!isNaN(dt.getTime())) {
                var yy = dt.getFullYear(), mm = String(dt.getMonth()+1).padStart(2,'0'), dd = String(dt.getDate()).padStart(2,'0');
                return yy + '-' + mm + '-' + dd;
            }
            return '';
        }

        // ---------- small improvement to load functions: set values using select2-aware trigger ----------
        function loadCountries(selectedId) {
            return $.get("{{ route('locations.countries') }}")
                .done(function(list){
                    var $c = $('#countryId');
                    $c.empty().append($('<option/>').val('').text('Select Country'));
                    list.forEach(function(it){ $c.append($('<option/>').val(it.id).text(it.name)); });
                    if (selectedId) {
                        $c.val(String(selectedId)).trigger('change.select2'); // ensure select2 updates
                    }
                });
        }

        function loadStates(countryId, selectedStateId) {
            var $s = $('#stateId');
            $s.empty().append($('<option/>').val('').text('Select State'));
            $('#cityId').empty().append($('<option/>').val('').text('Select City')); // clear cities
            if (!countryId) return $.Deferred().resolve();
            return $.get("{{ url('locations/states') }}/"+countryId)
                .done(function(list){
                    list.forEach(function(it){ $s.append($('<option/>').val(it.id).text(it.stateName)); });
                    if (selectedStateId) {
                        $s.val(String(selectedStateId)).trigger('change.select2');
                    }
                });
        }

        function loadCities(stateId, selectedCityId) {
            var $c = $('#cityId');
            $c.empty().append($('<option/>').val('').text('Select City'));
            if (!stateId) return $.Deferred().resolve();
            return $.get("{{ url('locations/cities') }}/"+stateId)
                .done(function(list){
                    list.forEach(function(it){ $c.append($('<option/>').val(it.id).text(it.cityName)); });
                    if (selectedCityId) {
                        $c.val(String(selectedCityId)).trigger('change.select2');
                    }
                });
        }
        // When country changes -> load states
        $('#countryId').on('change', function(){
            var countryId = $(this).val();
            loadStates(countryId);
        });

        // When state changes -> load cities
        $('#stateId').on('change', function(){
            var stateId = $(this).val();
            loadCities(stateId);
        });

        $('#companyForm').validate({
                rules: {
                    companyName: { required: true },
                    companyAddress: { required: true },
                    countryId: { required: true },
                    stateId: { required: true },
                    cityId: { required: true },
                    businessType: { required: true },
                    "moduleType[]": { required: true },
                    rtoPosition: { required: true },
                    purchaseBillSerial: { required: true },
                    pincode: { required: true },
                    contactNo: { required: true, digits: true },
                    whatsappNo: { required: true, digits: true },
                    gmail: { required: true, email: true },
                    registrationDate: { required: true },
                    expiryDate: { required: true },
                    companySize: { required: true },
                    GSTNo: { required: true },
                    panNo: { required: true },
                    password: { 
                        required: function(){ return $('#companyId').val() === ''; },
                        minlength: 6
                    },
                    confirmPassword: {
                        required: function(){
                            // require confirm only when password is required or when password has a value
                            return $('#companyId').val() === '' || $('#password').val().length > 0;
                        },
                        minlength: 6,
                        equalTo: "#password"
                    }
                },
                messages: {
                    companyName: { required: 'Enter Company Name' },
                    companyAddress: { required: 'Enter Company Address' },
                    countryId: { required: 'Select Country' },
                    stateId: { required: 'Select State' },
                    cityId: { required: 'Select City' },
                    businessType: { required: 'Select Business Type' },
                    "moduleType[]": { required: 'Select Module Type' },
                    rtoPosition: { required: 'Enter RTO Position' },
                    purchaseBillSerial: { required: 'Select Purchase & Sale Bill Numbering Type' },
                    pincode: { required: 'Enter Pincode' },
                    contactNo: { required: 'Enter Contact No', digits: 'Only numbers allowed' },
                    whatsappNo: { required: 'Enter Whatsapp No', digits: 'Only numbers allowed' },
                    gmail: { required: 'Enter Email', email: 'Enter valid email' },
                    registrationDate: { required: 'Enter Registration Date' },
                    expiryDate: { required: 'Enter Expiry Date' },
                    companySize: { required: 'Select Company Size' },
                    GSTNo: { required: 'Enter GST No.' },
                    panNo: { required: 'Enter PAN No.' },
                    password: { required: 'Enter Password', minlength: 'Password must be at least 6 characters' },
                    confirmPassword: { 
                        required: 'Confirm your password',
                        minlength: 'Confirm password must be at least 6 characters',
                        equalTo: 'Passwords do not match'
                    }
                },
                errorClass: 'error',
                errorElement: 'span',
                errorPlacement: function(error, element){
                    if (element.attr('name') == 'countryId') {
                        error.appendTo("#countryIdError");
                    } else if (element.attr('name') == 'stateId') {
                        error.appendTo("#stateIdError");
                    } else if (element.attr('name') == 'cityId') {
                        error.appendTo("#cityIdError");
                    } else if (element.attr('name') == 'companySize') {
                        error.appendTo("#companySizeError");
                    } else if (element.attr('name') == 'businessType') {
                        error.appendTo("#businessTypeError");
                    } else if (element.attr('name') == 'moduleType[]') {
                        error.appendTo("#moduleTypeError");
                    } else {
                        error.insertAfter(element);
                    }
                },
                submitHandler: function(form){
                    var formData = new FormData(form);
                    var id = $('#companyId').val();
                    var url = id ? "{{ url('company_register') }}/"+id : "{{ route('company.store') }}";
                    var method = id ? 'POST' : 'POST';
                    if (id) formData.append('_method','PUT');

                    $.ajax({
                        url: url,
                        method: method,
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': csrf },
                        success: function(res){
                            form.reset();
                            toastr.success(res.message || 'Saved successfully');

                            // redirect after short delay (UX ke liye)
                            setTimeout(function () {
                                window.location.href = "{{ route('company.index') }}";
                            }, 800);
                        },
                        error: function(xhr){
                            var msg = 'Save failed';
                            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                            toastr.error(msg);
                        }
                    });
                    return false;
                }
            });

    function fillEditData(data) {
        if (!data) return;

        // hidden id
        $('#companyId').val(data.id);

        // STEP 1 fields
        $('#companyName').val(data.companyName);
        $('#companyAddress').val(data.companyAddress);
        $('#pincode').val(data.pincode);
        $('#contactNo').val(data.contactNo);
        $('#whatsappNo').val(data.whatsappNo);
        $('#gmail').val(data.gmail);
        $('#birthDate').val(formatDateForInput(data.birthDate));

        // STEP 2 (non-date fields first)
        $('#companySize').val(data.companySize).trigger('change.select2');
        $('#businessType').val(data.businessType).trigger('change.select2');
        $('#GSTNo').val(data.GSTNo);
        $('#panNo').val(data.panNo);

        // checkbox
        $('#invoiceType').prop('checked', data.invoiceType == 1);

        // moduleType
        if (data.moduleType) {
            let modules = Array.isArray(data.moduleType)
                ? data.moduleType
                : data.moduleType.split(',');
            $('#moduleType').val(modules).trigger('change.select2');
        }

        // rtoPosition set
        if (data.rtoPosition) {
            $('input[name="rtoPosition"][value="' + data.rtoPosition + '"]').prop('checked', true);
        }

        // purchaseBillSerial set (default Individual Series)
        var serial = data.purchaseBillSerial || 'Individual Series';
        $('input[name="purchaseBillSerial"][value="' + serial + '"]').prop('checked', true);

        // prefixes
        $('#purchasePrefix').val(data.purchasePrefix);
        $('#salesPrefix').val(data.salesPrefix);
        $('#quotationPrefix').val(data.quotationPrefix);
        $('#orderPrefix').val(data.orderPrefix);
        $('#bookingPrefix').val(data.bookingPrefix);
        $('#invoicePrefix').val(data.invoicePrefix);
        $('#docketPrefix').val(data.docketPrefix);
        $('#cashPaymentPrefix').val(data.cashPaymentPrefix);
        $('#cashReceptPrefix').val(data.cashReceptPrefix);
        $('#bankPaymentPrefix').val(data.bankPaymentPrefix);
        $('#bankReceptPrefix').val(data.bankReceptPrefix);
        $('#journalPrefix').val(data.journalPrefix);
        $('#vehicleSrPrefix').val(data.vehicleSrPrefix);
        $('#workshopPurchasePrefix').val(data.workshopPurchasePrefix);
        $('#jobCardPrefix').val(data.jobCardPrefix);

        // 🔥 CHAIN LOAD (VERY IMPORTANT)
        loadCountries(data.countryId)
            .then(function () {
                return loadStates(data.countryId, data.stateId);
            })
            .then(function () {
                return loadCities(data.stateId, data.cityId);
            })
            .then(function () {

                // ✅ SET DATES AT ABSOLUTE END
                $('#registrationDate')
                    .val(formatDateForInput(data.registrationDate))
                    .trigger('change');

                $('#expiryDate')
                    .val(formatDateForInput(data.expiryDate))
                    .trigger('change');
            });
    }

    function formatDateForInput(d) {
        if (!d) return '';
        if (/^\d{4}-\d{2}-\d{2}$/.test(d)) return d;

        var m = d.match(/^(\d{2})-(\d{2})-(\d{4})$/);
        if (m) return m[3] + '-' + m[2] + '-' + m[1];

        var dt = new Date(d);
        if (!isNaN(dt.getTime())) {
            return dt.toISOString().slice(0, 10);
        }
        return '';
    }

});
</script>
@endpush

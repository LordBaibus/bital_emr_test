<div class="container-fluid">
    <div class="row border-dark border-bottom">
        <h3>BIR Registration</h3>
        <div class="ml-auto">
            <button type="button" class="btn btn-success mx-1" onclick="submitForm('bir-form')">
                <i class="fas fa-check"></i>
                Save
            </button>
            <button type="button" class="btn btn-dark mx-1" onclick="editButton('bir-form')">
                <i class="fas fa-edit"></i>
                <span id="bir-edit-btn">
                    Edit
                </span>
            </button>
        </div>
    </div>

    <div class="container-fluid border-dark border-bottom" style="max-height: 400px; overflow-y: auto;">
        <form id="bir-form" action="{{ route('owner_profile.bir_form') }}" method="POST">
            @csrf
            <input type="hidden" name="tab" value="bir-form">

            <div class="form-group row g-2">
                <div class="col-lg-6 col-sm-12">
                    <label for="registered_name" class="col-form-label">Registered Name<span class="text-danger"> *</span></label>
                    <input type="text" id="registered_name" class="form-control" disabled
                    placeholder="Registered Name">
                </div>
                <div class="col-lg-6 col-sm-12">
                    <label for="tin" class="col-form-label">Tax Identification Number<span class="text-danger"> *</span></label>
                    <input type="text" id="tin" class="form-control" disabled
                    placeholder="###-###-###-####">
                </div>
            </div>
    
            <div class="form-group row px-2">
                <label for="registered_address" class="col-form-label">Registered Address<span class="text-danger"> *</span></label>
                <input type="text" id="registered_address" class="form-control" disabled 
                placeholder="Registered Address">
            </div>
    
            <h6 class="font-weight-bold">Classification<span class="text-danger"> *</span></h6>
    
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="vat" name="classification" value="VAT" disabled>
                <label for="vat" class="form-check-label">VAT</label>
            </div>
    
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="non_vat" name="classification" value="Non-VAT" disabled>
                <label for="non_vat" class="form-check-label">Non-VAT</label>
            </div>
    
            <div class="form-check col-lg-6">
                <input type="radio" class="form-check-input" id="exempted" name="classification" value="Exempted" disabled>
                <label for="exempted" class="form-check-label">
                    Exempted from Withholding Tax <br>
                    <span class="text-danger mr-2 font-weight-bold">(</span>The law allows exemption from withholding tax from individuals whose gross remittances from sales or
                    services/goods by Electronic Marketplace Operators does not exceed 500,000.00 pesos.<span class="text-danger font-weight-bold ml-2">)</span>
                </label>
            </div>
    
            <div class="form-group row px-2 col-lg-6 col-sm-12">
                <label for="certificate_of_registration" class="col-form-label">Certificate of Registration</label>
                <div class="custom-file">
                    <input type="file" id="certificate_of_registration" class="custom-file-input" disabled>
                    <label for="certificate_of_registration" class="custom-file-label">Upload your BIR form 2303</label>
                </div>
            </div>
        </form>
    </div>
</div>
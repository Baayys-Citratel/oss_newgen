<form method="POST" enctype="multipart/form-data" id="formOrderDetails">
    <div class="row mb-2">
        <div class="col-md-6 form-group">
            <label class="form-label">Klien Work Order ID *</label>
            <input type="text" class="form-control" name="no_wo_client" id="detailsNoWoClient"
                placeholder="Work Order ID" value="loading..." disabled required>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Klien Customer ID *</label>
            <input type="text" class="form-control" name="customerId_client" id="detailsCustomerId"
                placeholder="Customer ID" value="loading..." disabled required>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 form-group">
            <label class="form-label">Klien Customer Name *</label>
            <input type="text" class="form-control" name="customerName" id="detailsCustomerName"
                placeholder="Customer Name" value="loading..." disabled required>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Klien Customer Address *</label>
            <input type="text" class="form-control" name="customerAddress" id="detailsCustomerAddress"
                placeholder="Customer Address" value="loading..." disabled required>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 form-group">
            <label class="form-label">Action / Installation Date *</label>
            <input type="text" class="form-control" name="dateWo" id="detailsDateWo" placeholder="Installation Date"
                value="loading..." disabled required>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Action / Installation Slot Time</label>
            <select class="form-select" name="slot_time" id="detailsSlotTime" data-allow-clear="true"
                data-url="{{ route('masterData-getData') }}" data-mode="getSlotSchedule" data-id="id"
                data-text="slot_name" data-withattribute="true">
                <option></option>
            </select>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 form-group">
            <label class="form-label">Region Area *</label>
            <select class="form-select" name="region_area" id="details_region_area"
                data-url="{{ route('masterData-getData') }}" data-mode="getAreaRegion" data-id="id_area"
                data-text="region_area" disabled required>
            </select>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Target Cabang Team *</label>
            <select class="form-select" name="region_area" id="details_cabang_team"
                data-url="{{ route('masterData-getData') }}" data-mode="getCabangRegion" data-id="id"
                data-text="cabangName" disabled required>
            </select>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 form-group">
            <label class="form-label">Kelurahan - Kec. - Kab. - Prov.</label>
            <input type="text" class="form-control" id="details_kelurahan" name="kelurahan"
                placeholder="Kelurahan - Kec. - Kab. - Prov." value="loading..." disabled>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Order by Release Tipe *</label>
            <select class="form-select" name="release_tipe" id="details_release_type" data-allow-clear="true"
                data-url="{{ route('masterData-getData') }}" data-mode="getJenisWo" data-id="id"
                data-text="jenis_name" required>
                <option></option>
            </select>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 form-group">
            <label class="form-label">Tipe Pekerjaan *</label>
            <select class="form-select" name="release_tipe" id="details_tipe_pekerjaan" data-allow-clear="true"
                data-url="{{ route('masterData-getData') }}" data-mode="getWorkType" data-id="id"
                data-text="type_name" disabled required>
                <option></option>
            </select>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Detail Keterangan Pekerjaan</label>
            <input type="text" class="form-control" name="workNotes" id="details_keterangan_pekerjaan"
                placeholder="Keterangan Pekerjaan" value="loading..." disabled>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 form-group">
            <label class="form-label">Prioritas</label>
            <input type="text" class="form-control" name="priority" id="details_prioritas"
                placeholder="Prioritas" value="loading..." disabled>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Notes</label>
            <input type="text" class="form-control" name="notes" id="details_notes" placeholder="Notes"
                value="loading..." disabled>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-warning btn-edit" type="button">Edit</button>
        <div class="btn-group d-none">
            <button class="btn btn-secondary btn-cancel" type="button">Cancel</button>
            <button class="btn btn-success btn-submit" type="button">Submit</button>
        </div>
    </div>
</form>

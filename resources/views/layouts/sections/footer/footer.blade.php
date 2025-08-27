@php
    $containerFooter =
        isset($configData['contentLayout']) && $configData['contentLayout'] === 'compact'
            ? 'container-xxl'
            : 'container-fluid';
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" />
<style>
    .dropzone {
        border: 2px dashed #0087F7;
        border-radius: 5px;
        background: white;
        height: 250px;
        padding: 20px;
        text-align: center;
    }

    .dropzone .dz-message {
        margin: 2em 0;
    }

    .dropzone .dz-message i {
        color: #0087F7;
    }

    .dropzone .dz-error-message {
        margin-top: 18px;
    }

    .dropzone .dz-progress {
        display: none !important;
    }
</style>
<!-- Footer-->
<footer class="content-footer footer bg-footer-theme">
    <div class="{{ $containerFooter }}">
        <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
            <div class="text-body">
                ©
                <script>
                    document.write(new Date().getFullYear())
                </script>, made with ❤️
            </div>
            <div class="d-none d-lg-inline-block">
                <a href="#" class="footer-link d-none d-sm-inline-block" onclick="supporCenter()">Support
                    Center</a>
            </div>
        </div>
    </div>
</footer>

<!-- Modal Add New Ticket -->
<div class="modal fade" id="supportCenterModal" tabindex="-1" aria-labelledby="supportCenterModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="supportCenterModalLabel">Add New Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4 form-group">
                            <label class="form-label" for="division">Division *</label>
                            <select class="form-select" id="division" required>
                                <option>IT</option>
                                <option>HR</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="form-label" for="userTo">User To *</label>
                            <select class="form-select" id="userTo" required>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="form-label" for="priority">Priority *</label>
                            <select class="form-select" id="priority" required>
                                <option>Low</option>
                                <option>Medium</option>
                                <option>High</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="notes">Describe the issue: *</label>
                        <textarea class="form-control" rows="4" placeholder="Tulis masalah anda disini.." id="notes" required></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 form-group">
                            <label class="form-label" for="photoDropzone">Photo Upload *</label>
                            <div class="dropzone" id="photoDropzone">
                                <div class="dz-message needsclick">
                                    <i class="fas fa-cloud-upload-alt fa-3x mb-3"></i>
                                    <h4>Upload photo</h4>
                                    <p class="text-muted">(Accepted formats: Any image file)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-label" for="documentDropzone">Document Upload (Optional)</label>
                            <div class="dropzone" id="documentDropzone">
                                <div class="dz-message needsclick">
                                    <i class="fas fa-file-upload fa-3x mb-3"></i>
                                    <h4>Upload Document</h4>
                                    <p class="text-muted">(Allowed formats: PDF, DOC, DOCX)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dropzone CSS & JS (CDN) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<script>
    function isTokenExpired(token) {
        if (!token) return true;
        try {
            const payload = JSON.parse(atob(token.split('.')[1]));
            return payload.exp * 1000 < Date.now();
        } catch (e) {
            return true;
        }
    }

    function supporCenter() {
        var modal = new bootstrap.Modal(document.getElementById('supportCenterModal'));
        modal.show();
    }
    // Dropzone config
    Dropzone.autoDiscover = false;
    const photoDropzone = new Dropzone("#photoDropzone", {
        url: "#", // Prevent auto-upload
        autoProcessQueue: false, // Don't process the queue automatically
        acceptedFiles: "image/*",
        addRemoveLinks: true,
        maxFiles: 1,
        uploadMultiple: false,
        dictDefaultMessage: "Drag & Drop photo here or click to upload",
        init: function() {
            this.on("error", function(file, errorMessage) {
                console.log(errorMessage);
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Error',
                    text: errorMessage
                });
            });
            this.on("addedfile", function(file) {
                // Remove invalid feedback when file is added
                this.element.closest('.form-group').classList.remove('was-validated');

                // If more than one file, remove the previous one
                if (this.files.length > 1) {
                    this.removeFile(this.files[0]);
                }
            });
        }
    });

    // Document upload configuration
    const documentDropzone = new Dropzone("#documentDropzone", {
        url: "#", // Prevent auto-upload
        autoProcessQueue: false, // Don't process the queue automatically
        acceptedFiles: ".pdf,.doc,.docx",
        addRemoveLinks: true,
        maxFiles: 1,
        uploadMultiple: false,
        dictDefaultMessage: "Drag & Drop document here or click to upload",
        init: function() {
            this.on("error", function(file, errorMessage) {
                console.log(errorMessage);
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Error',
                    text: errorMessage
                });
            });
            this.on("addedfile", function(file) {
                // If more than one file, remove the previous one
                this.element.closest('.form-group').classList.remove('was-validated');
                if (this.files.length > 1) {
                    this.removeFile(this.files[0]);
                }
            });
        }
    });
    // Reset dropzone on modal close
    document.getElementById('supportCenterModal').addEventListener('hidden.bs.modal', function() {
        if (photoDropzone) photoDropzone.removeAllFiles(true);
        if (documentDropzone) documentDropzone.removeAllFiles(true);
    });
</script>
<!--/ Footer-->

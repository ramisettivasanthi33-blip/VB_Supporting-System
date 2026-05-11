<div class="container-fluid px-4 py-4">
    <h4 class="page-title mb-4">Continue Ticket – Level 3</h4>

    <div class="ticket-summary-bar mb-4">
        <span class="font-weight-bold"><?= $ticket->ticket_id ?></span>
        <span class="mx-2">|</span>
        <span><?= htmlspecialchars($ticket->title) ?></span>
        <span class="mx-2">|</span>
        <span class="badge badge-pill badge-light"><?= $ticket->status ?></span>
    </div>

    <div class="level-card">
        <div class="level-header">
            <i class="fas fa-tools mr-2"></i> Level 3: Resolution & Action (Support Team)
        </div>
        <div class="level-body">
            <form action="<?= base_url('tickets/level3_store/'.$ticket->id) ?>" method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label class="field-label">1. Remarks <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Final comments</small>
                    <input type="text" name="remarks" class="form-control vb-input" placeholder='Example: "Issue resolved by replacing adapter"' required>
                </div>

                <div class="form-group">
                    <label class="field-label">2. Photos / Attachments</label>
                    <small class="field-hint d-block mb-2">Proof (images/screenshots)</small>
                    <div class="upload-zone" id="uploadZone">
                        <input type="file" name="attachments[]" id="fileInput" multiple accept=".jpg,.jpeg,.png,.pdf" class="d-none">
                        <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                        <p class="mb-1"><strong>Drag & drop files here</strong> or <a href="#" onclick="$('#fileInput').click();return false;" class="text-primary">click to browse</a></p>
                        <small class="text-muted">Supports: JPG, PNG, PDF (Max. 10MB each)</small>
                        <div id="filePreview" class="mt-2"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="field-label">3. Description (Resolution Details) <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Steps taken + root cause</small>
                    <textarea name="resolution_details" class="form-control vb-input" rows="5" placeholder="• Steps taken&#10;• Root cause&#10;• Additional details (if any)" required></textarea>
                </div>

                <div class="form-group">
                    <label class="field-label">4. Status Updates <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Update ticket status</small>
                    <select name="status_update" class="form-control vb-select" required>
                        <option value="">-- Select Status Update --</option>
                        <option value="Assigned → In Progress (when work starts)">Assigned → In Progress (when work starts)</option>
                        <option value="In Progress → Resolved">In Progress → Resolved</option>
                    </select>
                </div>

                <div class="d-flex mt-3">
                    <button type="submit" class="btn btn-vb mr-3">Submit</button>
                    <a href="<?= base_url('tickets') ?>" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Drag & drop
const zone = document.getElementById('uploadZone');
const input = document.getElementById('fileInput');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
zone.addEventListener('drop', e => {
    e.preventDefault(); zone.classList.remove('drag-over');
    input.files = e.dataTransfer.files; showFiles(input.files);
});
input.addEventListener('change', () => showFiles(input.files));
function showFiles(files) {
    const preview = document.getElementById('filePreview');
    preview.innerHTML = Array.from(files).map(f =>
        `<span class="badge badge-light mr-1 mb-1"><i class="fas fa-paperclip mr-1"></i>${f.name}</span>`
    ).join('');
}
</script>

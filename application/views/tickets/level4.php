<div class="container-fluid px-4 py-4">
    <h4 class="page-title mb-4">Continue Ticket – Level 4</h4>

    <div class="ticket-summary-bar mb-4">
        <span class="font-weight-bold"><?= $ticket->ticket_id ?></span>
        <span class="mx-2">|</span>
        <span><?= htmlspecialchars($ticket->title) ?></span>
        <span class="mx-2">|</span>
        <span class="badge badge-pill badge-light"><?= $ticket->status ?></span>
    </div>

    <div class="level-card">
        <div class="level-header">
            <i class="fas fa-flag-checkered mr-2"></i> Level 4: Closure (HR)
        </div>
        <div class="level-body">
            <form action="<?= base_url('tickets/level4_store/'.$ticket->id) ?>" method="POST">

                <div class="form-group">
                    <label class="field-label">1. Remarks <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Add final remarks before closing the ticket</small>
                    <textarea name="remarks" class="form-control vb-input" rows="6" placeholder="Enter final remarks..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="field-label">2. Status Update <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Update ticket status</small>
                    <select name="status_update" class="form-control vb-select" required>
                        <option value="">-- Select Status Update --</option>
                        <option value="Resolved → Closed">Resolved → Closed</option>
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

<div class="container-fluid px-4 py-4">
    <h4 class="page-title mb-4">Continue Ticket – Level 2</h4>

    <!-- Ticket summary -->
    <div class="ticket-summary-bar mb-4">
        <span class="font-weight-bold"><?= $ticket->ticket_id ?></span>
        <span class="mx-2">|</span>
        <span><?= htmlspecialchars($ticket->title) ?></span>
        <span class="mx-2">|</span>
        <span class="badge badge-pill badge-light"><?= $ticket->status ?></span>
    </div>

    <div class="level-card">
        <div class="level-header">
            <i class="fas fa-user-check mr-2"></i> Level 2: Review & Assignment (HR / Admin / Helpdesk)
        </div>
        <div class="level-body">
            <form action="<?= base_url('tickets/level2_store/'.$ticket->id) ?>" method="POST">

                <div class="form-group">
                    <label class="field-label">1. Assign To <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Select responsible person/team</small>
                    <select name="assign_to" class="form-control vb-select" required>
                        <option value="">-- Select Person / Team --</option>
                        <?php foreach($agents as $agent): ?>
                        <option value="<?= $agent->id ?>"><?= $agent->name ?> (<?= ucfirst($agent->role) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="field-label">2. Description (Internal Notes) <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Add verification & instructions</small>
                    <textarea name="internal_notes" class="form-control vb-input" rows="5" placeholder="• Verification details&#10;• Instructions&#10;• Additional notes (if any)" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="field-label">3. Priority (Update if needed) <span class="text-danger">*</span></label>
                            <small class="field-hint d-block mb-2">Adjust based on impact</small>
                            <select name="priority" class="form-control vb-select" required>
                                <option value="">-- Select Priority --</option>
                                <option value="Low" <?= $ticket->priority=='Low'?'selected':'' ?>>Low</option>
                                <option value="Medium" <?= $ticket->priority=='Medium'?'selected':'' ?>>Medium</option>
                                <option value="High" <?= $ticket->priority=='High'?'selected':'' ?>>High</option>
                                <option value="Critical" <?= $ticket->priority=='Critical'?'selected':'' ?>>Critical</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="field-label">4. Status Update <span class="text-danger">*</span></label>
                            <small class="field-hint d-block mb-2">Change status of the ticket</small>
                            <select name="status_update" class="form-control vb-select" required>
                                <option value="">-- Select Status --</option>
                                <option value="Open → Assigned">Open → Assigned</option>
                                <option value="Open → Rejected">Open → Rejected</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex mt-3">
                    <button type="submit" class="btn btn-vb mr-3">Submit</button>
                    <a href="<?= base_url('tickets') ?>" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

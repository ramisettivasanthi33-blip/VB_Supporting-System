<div class="container-fluid px-4 py-4">
    <h4 class="page-title mb-4">Create New Ticket</h4>

    <div class="level-card">
        <div class="level-header">
            <i class="fas fa-ticket-alt mr-2"></i> Level 1: Ticket Creation (Employee)
        </div>
        <div class="level-body">
            <form action="<?= base_url('tickets/store') ?>" method="POST">

                <div class="form-group">
                    <label class="field-label">1. Ticket Name <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Short, clear issue title</small>
                    <input type="text" name="title" class="form-control vb-input" placeholder="Example: Laptop Not Powering On" required>
                </div>

                <div class="form-group">
                    <label class="field-label">2. Description <span class="text-danger">*</span></label>
                    <small class="field-hint d-block mb-2">Full explanation of the issue</small>
                    <textarea name="description" class="form-control vb-input" rows="5" placeholder="• Problem details&#10;• Start time&#10;• Errors (if any)" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="field-label">3. Category <span class="text-danger">*</span></label>
                            <small class="field-hint d-block mb-2">Select type</small>
                            <select name="category" class="form-control vb-select" required>
                                <option value="">-- Select Category --</option>
                                <option>H/W (Hardware)</option>
                                <option>Software</option>
                                <option>Operations</option>
                                <option>HR</option>
                                <option>Email</option>
                                <option>Network</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="field-label">4. Priority <span class="text-danger">*</span></label>
                            <small class="field-hint d-block mb-2">Define urgency</small>
                            <select name="priority" class="form-control vb-select" required>
                                <option value="">-- Select Priority --</option>
                                <option>Low</option>
                                <option>Medium</option>
                                <option>High</option>
                                <option>Critical</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="field-label">5. Status (Auto)</label>
                            <small class="field-hint d-block mb-2">Default status of the ticket</small>
                            <input type="text" class="form-control vb-input bg-light" value="Open" readonly>
                        </div>
                    </div>
                </div>

                <div class="d-flex mt-3">
                    <button type="submit" class="btn btn-vb mr-3">Submit Ticket</button>
                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

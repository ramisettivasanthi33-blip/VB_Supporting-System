<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">Ticket Detail – <?= $ticket->ticket_id ?></h4>
        <a href="<?= base_url('tickets') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i>Back</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Main info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5><?= htmlspecialchars($ticket->title) ?></h5>
                    <p class="text-muted"><?= nl2br(htmlspecialchars($ticket->description)) ?></p>
                    <div class="row mt-3">
                        <div class="col-sm-3"><small class="text-muted">Category</small><br><strong><?= $ticket->category ?></strong></div>
                        <div class="col-sm-3"><small class="text-muted">Priority</small><br><?= priority_badge($ticket->priority) ?></div>
                        <div class="col-sm-3"><small class="text-muted">Status</small><br><?= status_badge($ticket->status) ?></div>
                        <div class="col-sm-3"><small class="text-muted">Created</small><br><strong><?= date('M d, Y', strtotime($ticket->created_at)) ?></strong></div>
                    </div>
                </div>
            </div>

            <!-- Level timeline -->
            <?php if (!empty($levels)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white font-weight-bold">Activity Timeline</div>
                <div class="card-body">
                    <div class="timeline">
                    <?php foreach($levels as $l): ?>
                        <div class="timeline-item">
                            <div class="timeline-dot level-<?= $l->level ?>"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <strong><?= level_label($l->level) ?></strong>
                                    <small class="text-muted"><?= date('M d, Y H:i', strtotime($l->created_at)) ?></small>
                                </div>
                                <small class="text-muted">by <?= $l->submitted_by_name ?></small>
                                <?php if ($l->internal_notes): ?><p class="mt-2 mb-0 small"><?= nl2br(htmlspecialchars($l->internal_notes)) ?></p><?php endif; ?>
                                <?php if ($l->remarks): ?><p class="mt-2 mb-0 small"><em><?= htmlspecialchars($l->remarks) ?></em></p><?php endif; ?>
                                <?php if ($l->status_update): ?><span class="badge badge-light mt-1"><?= $l->status_update ?></span><?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white font-weight-bold">People</div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Submitted By</small>
                        <div class="d-flex align-items-center mt-1">
                            <div class="avatar-sm mr-2"><i class="fas fa-user"></i></div>
                            <div><strong><?= $ticket->submitter_name ?></strong><br><small class="text-muted">Employee</small></div>
                        </div>
                    </div>
                    <?php if ($ticket->assignee_name): ?>
                    <div>
                        <small class="text-muted">Assigned To</small>
                        <div class="d-flex align-items-center mt-1">
                            <div class="avatar-sm dark mr-2"><i class="fas fa-user"></i></div>
                            <div><strong><?= $ticket->assignee_name ?></strong><br><small class="text-muted">Support Team</small></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action buttons -->
            <?php
            $role = $this->session->userdata('user_role');
            if (in_array($role,['helpdesk','hr','admin']) && $ticket->status == 'Open'): ?>
            <a href="<?= base_url('tickets/level2/'.$ticket->id) ?>" class="btn btn-vb btn-block mb-2"><i class="fas fa-tasks mr-1"></i>Level 2 – Review</a>
            <?php endif;
            if (in_array($role,['support','admin']) && in_array($ticket->status,['Assigned','In Progress'])): ?>
            <a href="<?= base_url('tickets/level3/'.$ticket->id) ?>" class="btn btn-vb btn-block mb-2"><i class="fas fa-wrench mr-1"></i>Level 3 – Resolve</a>
            <?php endif;
            if (in_array($role,['hr','admin']) && $ticket->status == 'Resolved'): ?>
            <a href="<?= base_url('tickets/level4/'.$ticket->id) ?>" class="btn btn-vb btn-block mb-2"><i class="fas fa-check-double mr-1"></i>Level 4 – Close</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
function level_label($l) {
    $map = [1=>'Level 1: Ticket Created',2=>'Level 2: Review & Assignment',3=>'Level 3: Resolution',4=>'Level 4: Closure'];
    return $map[$l] ?? 'Level '.$l;
}
function priority_badge($p) {
    $map = ['Low'=>'success','Medium'=>'warning','High'=>'danger','Critical'=>'dark'];
    $cls = $map[$p] ?? 'secondary';
    return "<span class='badge badge-priority badge-{$cls}'>{$p}</span>";
}
function status_badge($s) {
    $map = ['Open'=>'status-open','Assigned'=>'status-assigned','Rejected'=>'status-rejected','In Progress'=>'status-inprogress','Resolved'=>'status-resolved','Closed'=>'status-closed'];
    $cls = $map[$s] ?? '';
    return "<span class='badge-status {$cls}'>{$s}</span>";
}
?>

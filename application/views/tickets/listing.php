<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">Tickets Overview</h4>
        <?php if (in_array($this->session->userdata('user_role'), ['employee','helpdesk','admin','hr'])): ?>
        <a href="<?= base_url('tickets/create') ?>" class="btn btn-vb btn-sm">
            <i class="fas fa-plus mr-1"></i> New Ticket
        </a>
        <?php endif; ?>
    </div>

    <!-- Filters -->
    <div class="filter-bar mb-4">
        <form method="GET" action="<?= base_url('tickets') ?>" class="d-flex flex-wrap gap-2 align-items-center">
            <div class="input-group search-input">
                <div class="input-group-prepend"><span class="input-group-text border-0 bg-white"><i class="fas fa-search text-muted"></i></span></div>
                <input type="text" name="search" class="form-control border-0" placeholder="Search tickets..." value="<?= $this->input->get('search') ?>">
            </div>
            <select name="status" class="form-control filter-select">
                <option value="">All Status</option>
                <?php foreach(['Open','Assigned','Rejected','In Progress','Resolved','Closed'] as $s): ?>
                <option value="<?= $s ?>" <?= $this->input->get('status') == $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <select name="priority" class="form-control filter-select">
                <option value="">All Priority</option>
                <?php foreach(['Low','Medium','High','Critical'] as $p): ?>
                <option value="<?= $p ?>" <?= $this->input->get('priority') == $p ? 'selected' : '' ?>><?= $p ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-outline-secondary btn-sm">Filter</button>
            <a href="<?= base_url('tickets') ?>" class="btn btn-link btn-sm">Reset</a>
            <a href="#" class="btn btn-outline-secondary btn-sm ml-auto"><i class="fas fa-download mr-1"></i>Export</a>
        </form>
    </div>

    <!-- Table -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover vb-table mb-0">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Title</th>
                        <th>Submitted By</th>
                        <th>Assigned To</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($tickets)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-5">No tickets found.</td></tr>
                <?php else: foreach($tickets as $t): ?>
                    <tr>
                        <td><a href="<?= base_url('tickets/view/'.$t->id) ?>" class="ticket-id-link"><?= $t->ticket_id ?></a></td>
                        <td class="font-weight-500"><?= htmlspecialchars($t->title) ?></td>
                        <td>
                            <div class="user-cell">
                                <div class="avatar-sm"><i class="fas fa-user"></i></div>
                                <div><div><?= $t->submitter_name ?></div><small class="text-muted">Employee</small></div>
                            </div>
                        </td>
                        <td>
                            <?php if($t->assignee_name): ?>
                            <div class="user-cell">
                                <div class="avatar-sm dark"><i class="fas fa-user"></i></div>
                                <div><div><?= $t->assignee_name ?></div><small class="text-muted">Support Team</small></div>
                            </div>
                            <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                        </td>
                        <td><?= priority_badge($t->priority) ?></td>
                        <td><?= status_badge($t->status) ?></td>
                        <td class="text-muted small"><?= time_ago($t->updated_at) ?></td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-link btn-sm" data-toggle="dropdown">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow">
                                    <a class="dropdown-item" href="<?= base_url('tickets/view/'.$t->id) ?>"><i class="fas fa-eye mr-2"></i>View</a>
                                    <?php
                                    $role = $this->session->userdata('user_role');
                                    if (in_array($role,['helpdesk','hr','admin']) && in_array($t->status,['Open'])): ?>
                                    <a class="dropdown-item" href="<?= base_url('tickets/level2/'.$t->id) ?>"><i class="fas fa-tasks mr-2"></i>Level 2 – Review</a>
                                    <?php endif;
                                    if (in_array($role,['support','admin']) && in_array($t->status,['Assigned','In Progress'])): ?>
                                    <a class="dropdown-item" href="<?= base_url('tickets/level3/'.$t->id) ?>"><i class="fas fa-wrench mr-2"></i>Level 3 – Resolve</a>
                                    <?php endif;
                                    if (in_array($role,['hr','admin']) && $t->status === 'Resolved'): ?>
                                    <a class="dropdown-item" href="<?= base_url('tickets/level4/'.$t->id) ?>"><i class="fas fa-check-double mr-2"></i>Level 4 – Close</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <small class="text-muted">Showing <?= count($tickets) ?> ticket(s)</small>
        </div>
    </div>
</div>

<?php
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
function time_ago($datetime) {
    $now  = new DateTime;
    $ago  = new DateTime($datetime);
    $diff = $now->diff($ago);
    if ($diff->i < 1 && $diff->h == 0 && $diff->d == 0) return 'just now';
    if ($diff->h == 0 && $diff->d == 0) return $diff->i . ' mins ago';
    if ($diff->d == 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->d == 1) return '1 day ago';
    return $diff->d . ' days ago';
}
?>

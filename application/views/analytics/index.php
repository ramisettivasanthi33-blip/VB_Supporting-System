<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="page-title mb-1">Ticket Analytics</h4>
            <p class="text-muted mb-0 small">Overview of tickets based on status and category.</p>
        </div>
        <div class="input-group date-range-picker">
            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
            <input type="text" class="form-control" value="<?= $date_range ?>">
            <div class="input-group-append"><span class="input-group-text"><i class="fas fa-chevron-down"></i></span></div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Bar chart: by status -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <strong>Tickets by Status</strong>
                    <select class="form-control form-control-sm w-auto"><option>Bar Chart</option><option>Pie Chart</option></select>
                </div>
                <div class="card-body"><canvas id="statusChart" height="200"></canvas></div>
            </div>
        </div>

        <!-- Category table -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <strong>Category with Ticket Name</strong>
                    <select class="form-control form-control-sm w-auto"><option>Table View</option></select>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Category</th><th>Ticket Name</th><th class="text-right">Total</th></tr></thead>
                        <tbody>
                        <?php
                        $icons = ['H/W (Hardware)'=>'desktop','Software'=>'code','Network'=>'network-wired','HR'=>'users','Email'=>'envelope','Operations'=>'cogs'];
                        $colors= ['H/W (Hardware)'=>'#dbeafe','Software'=>'#d1fae5','Network'=>'#fef3c7','HR'=>'#ede9fe','Email'=>'#fee2e2','Operations'=>'#f3f4f6'];
                        foreach($by_category as $cat):
                            $names = array_slice(explode('||', $cat->ticket_names), 0, 2);
                            $icon  = $icons[$cat->category] ?? 'tag';
                            $bg    = $colors[$cat->category] ?? '#f9fafb';
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="category-icon mr-2" style="background:<?= $bg ?>"><i class="fas fa-<?= $icon ?>"></i></span>
                                    <?= $cat->category ?>
                                </div>
                            </td>
                            <td>
                                <?php foreach($names as $n): ?>
                                <div class="small text-muted">• <?= htmlspecialchars(trim($n)) ?></div>
                                <?php endforeach; ?>
                            </td>
                            <td class="text-right font-weight-bold"><?= $cat->total ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Over-time chart -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Tickets by Status Over Time</strong>
            <select class="form-control form-control-sm w-auto"><option>Bar Chart</option><option>Line Chart</option></select>
        </div>
        <div class="card-body"><canvas id="timeChart" height="100"></canvas></div>
    </div>
</div>

<script>
// Build status chart data from PHP
var statusData = {
    labels: [<?php foreach($by_status as $s): ?>'<?= $s->status ?>',<?php endforeach; ?>],
    data:   [<?php foreach($by_status as $s): ?><?= $s->total ?>,<?php endforeach; ?>]
};

// Color map
var colorMap = {'Open':'#4f86f7','In Progress':'#f5a623','Resolved':'#4caf50','Closed':'#9c27b0','Assigned':'#00bcd4','Rejected':'#f44336'};
var bgColors = statusData.labels.map(l => colorMap[l] || '#999');

new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: statusData.labels,
        datasets: [{
            label: 'Tickets', data: statusData.data,
            backgroundColor: bgColors, borderRadius: 6
        }]
    },
    options: {
        legend: { display: false },
        scales: { yAxes: [{ ticks: { beginAtZero: true } }], xAxes: [{ gridLines: { display: false } }] }
    }
});

// Time chart – group over_time data
var timeRaw = <?php
    $time_map = [];
    foreach($over_time as $row) {
        $d = date('M d', strtotime($row->date));
        if (!isset($time_map[$d])) $time_map[$d] = [];
        $time_map[$d][$row->status] = $row->total;
    }
    echo json_encode($time_map);
?>;

var timeDates   = Object.keys(timeRaw);
var timeStatuses = ['Open','In Progress','Resolved','Closed'];
var timeColors   = ['#4f86f7','#f5a623','#4caf50','#9c27b0'];

new Chart(document.getElementById('timeChart'), {
    type: 'bar',
    data: {
        labels: timeDates,
        datasets: timeStatuses.map((s,i) => ({
            label: s,
            data: timeDates.map(d => (timeRaw[d] && timeRaw[d][s]) ? timeRaw[d][s] : 0),
            backgroundColor: timeColors[i]
        }))
    },
    options: {
        scales: {
            yAxes: [{ ticks: { beginAtZero: true } }],
            xAxes: [{ gridLines: { display: false } }]
        }
    }
});
</script>

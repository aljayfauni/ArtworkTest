@extends('adminlte::page')

@section('title', 'Production Command Center')

@section('plugins.Sweetalert2', true)
@section('plugins.Datatables', true)
@section('plugins.DatatablesPlugins', true)

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 12px;">
        <div class="d-flex align-items-center" style="gap: 12px;">
            <div class="d-flex align-items-center justify-content-center rounded shadow-sm"
                 style="width: 42px; height: 42px; background: #2563eb; color: #fff; font-size: 18px;">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <h1 class="m-0 font-weight-bold" style="font-size: 1.35rem; color: #0f172a;">
                    Production Command Center
                </h1>
                <small class="text-muted">Artwork Workflow &amp; Real-Time Artist Tracking</small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
            <span class="badge badge-light border px-3 py-2 text-muted" id="auto-sync-indicator" style="font-size: 0.78rem; border-radius: 999px;">
                <i class="fas fa-sync-alt mr-1 text-primary"></i> Auto-sync active
            </span>
            <span class="badge badge-light border px-3 py-2 text-success" style="font-size: 0.82rem; border-radius: 999px;">
                <i class="fas fa-circle mr-1" style="font-size: 0.65rem;"></i>
                Operational Hours: Mon–Fri, 8:00 AM – 6:00 PM
            </span>
            <span class="badge badge-light border px-3 py-2 text-dark" style="font-size: 0.82rem; border-radius: 999px;">
                <i class="far fa-clock mr-1 text-primary"></i>
                <span id="live-date"></span> &bull; <strong id="live-time"></strong>
            </span>
        </div>
    </div>

    <style>
        .pcc-kpi-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            height: 100%;
        }
        .pcc-kpi-top { border-top: 4px solid #2563eb; }
        .pcc-kpi-green { border-top: 4px solid #10b981; }
        .pcc-kpi-purple { border-top: 4px solid #6366f1; }
        .pcc-kpi-amber { border-top: 4px solid #f59e0b; }

        .pcc-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .item-code-link {
            display: inline-block;
            background: #eef2ff;
            color: #2563eb;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 4px 10px;
            border-radius: 8px;
            border: 1px solid #dbeafe;
            cursor: pointer;
            text-decoration: none;
        }
        .item-code-link:hover {
            background: #2563eb;
            color: #fff;
        }

        .live-timer {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 700;
            font-size: 0.92rem;
            color: #0f172a;
        }
        .live-timer.is-running {
            color: #059669;
        }

        .horizontal-scroll-lane {
            display: flex;
            flex-wrap: nowrap;
            gap: 16px;
            overflow-x: auto;
            padding: 12px 4px;
        }
        .timeline-node {
            width: 250px;
            min-width: 250px;
            flex: 0 0 250px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
        }
    </style>
@stop

@section('content')
<div class="container-fluid pb-4">

    {{-- Top KPI Cards --}}
    <div class="row mb-3">
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="pcc-kpi-card pcc-kpi-top d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.72rem;">
                        In Progress Now
                    </div>
                    <div class="d-flex align-items-center mt-2" style="gap: 8px;">
                        <h3 class="m-0 font-weight-bold" id="kpi-in-progress">0</h3>
                        <span class="badge badge-success" style="border-radius: 999px;">
                            <i class="fas fa-circle mr-1" style="font-size: .55rem;"></i>Live
                        </span>
                    </div>
                    <small class="text-muted d-block mt-1">Active timers running</small>
                </div>
                <div class="rounded d-flex align-items-center justify-content-center text-primary"
                     style="width: 40px; height: 40px; background: #eff6ff;">
                    <i class="fas fa-stopwatch"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="pcc-kpi-card pcc-kpi-green d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.72rem;">
                        Artists Working
                    </div>
                    <div class="d-flex align-items-baseline mt-2" style="gap: 6px;">
                        <h3 class="m-0 font-weight-bold" id="kpi-artists-working">0</h3>
                        <span class="text-muted" id="kpi-artists-total">/ 0 total</span>
                    </div>
                    <small class="text-muted d-block mt-1">Active sessions today</small>
                </div>
                <div class="rounded d-flex align-items-center justify-content-center text-success"
                     style="width: 40px; height: 40px; background: #ecfdf5;">
                    <i class="fas fa-palette"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-md-0">
            <div class="pcc-kpi-card pcc-kpi-purple d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.72rem;">
                        Files Opened / Sent
                    </div>
                    <div class="d-flex align-items-center mt-2" style="gap: 8px;">
                        <h3 class="m-0 font-weight-bold" id="kpi-open-files">{{ $totalOpenFile ?? 0 }}</h3>
                        <span class="badge badge-light text-primary border" style="border-radius: 999px;">
                            Sent: <span id="kpi-sent-files">{{ $totalSentFileLink ?? 0 }}</span>
                        </span>
                    </div>
                    <small class="text-muted d-block mt-1">AO file link tracking</small>
                </div>
                <div class="rounded d-flex align-items-center justify-content-center"
                     style="width: 40px; height: 40px; background: #eef2ff; color: #4f46e5;">
                    <i class="fas fa-folder-open"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12">
            <div class="pcc-kpi-card pcc-kpi-amber d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.72rem;">
                        Queue / Paused
                    </div>
                    <div class="d-flex align-items-center mt-2" style="gap: 8px;">
                        <h3 class="m-0 font-weight-bold" id="kpi-queue-paused">0</h3>
                        <span class="badge badge-warning" style="border-radius: 999px;">
                            Stops: <span id="kpi-total-stops">{{ $totalStop ?? 0 }}</span>
                        </span>
                    </div>
                    <small class="text-muted d-block mt-1" id="kpi-queue-breakdown">0 unassigned, 0 paused</small>
                </div>
                <div class="rounded d-flex align-items-center justify-content-center text-warning"
                     style="width: 40px; height: 40px; background: #fffbeb;">
                    <i class="fas fa-inbox"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Live Queue & Artist Workload --}}
    <div class="row">
        <div class="col-xl-8 col-lg-12 mb-4">
            <div class="pcc-card p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 8px;">
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-list-ul text-primary mr-2"></i>
                        Live Artwork Queue &amp; Artist Sessions
                    </h5>
                    <small class="text-muted">Click an <strong>Item Code</strong> to inspect time share</small>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0" id="liveArtworkQueueTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Item Code</th>
                                <th>Artwork / Client</th>
                                <th>Artist &amp; Companions</th>
                                <th>Artwork Status</th>
                                <th>Status</th>
                                <th>Tracked Time</th>
                                <th class="text-right">Quick Actions</th>
                            </tr>
                        </thead>
                        <tbody id="liveArtworkQueueBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-12 mb-4">
            <div class="pcc-card p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-users text-primary mr-2"></i>
                        Artist Workload Today
                    </h5>
                    <small class="text-muted">Target: 8.0 hrs</small>
                </div>
                <div id="artistWorkloadList"></div>
            </div>
        </div>
    </div>

    @include('partials.modal.item_search')
</div>

{{-- Time Share Modal --}}
<div class="modal fade" id="itemTimelineModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="itemTimelineModalTitle">Artist Time Share</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="horizontal-scroll-lane" id="itemTimelineNodes"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function () {
    let queueItems = @json($queueItems ?? []);
    let artistWorkloads = @json($artistWorkloads ?? []);

    function formatHMS(totalSeconds) {
        const safe = Math.max(0, Math.floor(totalSeconds || 0));
        const hrs = Math.floor(safe / 3600);
        const mins = Math.floor((safe % 3600) / 60);
        const secs = safe % 60;
        return [hrs, mins, secs].map(v => String(v).padStart(2, '0')).join(':');
    }

    function artworkStatusBadgeHtml(artworkStatus) {
        const label = artworkStatus || 'Pending';
        const lower = String(label).toLowerCase();

        let badgeClass = 'badge-light border text-dark';
        if (lower.includes('complete') || lower.includes('approved') || lower.includes('sent')) {
            badgeClass = 'badge-success';
        } else if (lower.includes('proof') || lower.includes('review') || lower.includes('revis')) {
            badgeClass = 'badge-info';
        } else if (lower.includes('assign') || lower.includes('progress')) {
            badgeClass = 'badge-primary';
        }

        return `<span class="badge ${badgeClass} px-2 py-1" style="border-radius:8px;">${label}</span>`;
    }

    function statusBadgeHtml(item) {
        if (item.is_running || item.status === 'Working') {
            return '<span class="badge badge-success px-2 py-1" style="border-radius:999px;"><i class="fas fa-circle mr-1" style="font-size:.55rem;"></i>Working</span>';
        }
        if (item.status === 'Paused') {
            return '<span class="badge badge-warning px-2 py-1" style="border-radius:999px;"><i class="fas fa-pause mr-1" style="font-size:.65rem;"></i>Paused</span>';
        }
        if (item.status === 'Finished') {
            return '<span class="badge badge-primary px-2 py-1" style="border-radius:999px;"><i class="fas fa-check mr-1" style="font-size:.65rem;"></i>Finished</span>';
        }
        return '<span class="badge badge-secondary px-2 py-1" style="border-radius:999px;">Unassigned</span>';
    }

    function renderQueue() {
        const $tbody = $('#liveArtworkQueueBody').empty();

        if (!queueItems.length) {
            $tbody.append('<tr><td colspan="7" class="text-center text-muted py-4">No artwork items found.</td></tr>');
        } else {
            queueItems.forEach(item => {
                const companionsHtml = (item.companions || [])
                    .map(c => `<span class="badge badge-light border text-primary ml-1">+ ${c}</span>`)
                    .join('');

                const artistHtml = item.artist
                    ? `<span class="font-weight-semibold text-dark">${item.artist}</span>${companionsHtml}`
                    : `<span class="text-muted font-italic">No artist assigned</span>`;

                const rawArtworkStatus = item.artwork_status ?? item.ao_status ?? 'Pending';

                let btns = '';
                if (item.is_running) {
                    btns += `<button type="button" class="btn btn-sm btn-outline-warning btn-timer-action" data-code="${item.code}" data-action="pause" title="Pause"><i class="fas fa-pause"></i></button>`;
                    btns += `<button type="button" class="btn btn-sm btn-outline-primary btn-timer-action" data-code="${item.code}" data-action="finish" title="Finish"><i class="fas fa-check"></i></button>`;
                } else {
                    const nextAction = item.last_action === 'pause' ? 'resume' : 'start';
                    btns += `<button type="button" class="btn btn-sm btn-outline-success btn-timer-action" data-code="${item.code}" data-action="${nextAction}" title="${nextAction === 'resume' ? 'Resume' : 'Start'}"><i class="fas fa-play"></i></button>`;
                }

                $tbody.append(`
                    <tr>
                        <td>
                            <button type="button" class="btn btn-link p-0 item-code-link btn-inspect-item" data-code="${item.code}">
                                ${item.code}
                            </button>
                        </td>
                        <td><div class="font-weight-semibold text-dark">${item.title}</div></td>
                        <td>${artistHtml}</td>
                        <td>${artworkStatusBadgeHtml(rawArtworkStatus)}</td>
                        <td>${statusBadgeHtml(item)}</td>
                        <td>
                            <span class="live-timer ${item.is_running ? 'is-running' : ''}" data-timer-code="${item.code}">
                                ${formatHMS(item.elapsedSeconds)}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="btn-group">${btns}</div>
                        </td>
                    </tr>
                `);
            });
        }

        const runningCount = queueItems.filter(i => i.is_running).length;
        const pausedCount = queueItems.filter(i => !i.is_running && i.status === 'Paused').length;
        const unassignedCount = queueItems.filter(i => i.status === 'Unassigned').length;

        $('#kpi-in-progress').text(runningCount);
        $('#kpi-queue-paused').text(pausedCount + unassignedCount);
        $('#kpi-queue-breakdown').text(`${unassignedCount} unassigned, ${pausedCount} paused`);
    }

    function renderWorkload() {
        const $wrap = $('#artistWorkloadList').empty();
        const workingArtists = artistWorkloads.filter(a => a.is_working).length;
        $('#kpi-artists-working').text(workingArtists);
        $('#kpi-artists-total').text(`/ ${artistWorkloads.length} total`);

        if (!artistWorkloads.length) {
            $wrap.append('<div class="text-muted small py-3">No artist workload records found.</div>');
            return;
        }

        artistWorkloads.forEach(a => {
            const hrs = +(Number(a.seconds || 0) / 3600).toFixed(1);
            const pct = Math.min(100, Math.round((hrs / 8.0) * 100));
            const barColor = pct >= 85 ? 'bg-success' : (pct >= 65 ? 'bg-primary' : 'bg-info');

            $wrap.append(`
                <div class="mb-3 pb-2 border-bottom">
                    <div class="d-flex justify-content-between align-items-baseline mb-1">
                        <div>
                            <strong class="text-dark">${a.name}</strong>
                            <small class="text-muted ml-1">(${a.role})</small>
                        </div>
                        <div class="small">
                            <strong>${hrs}h</strong> <span class="text-muted">/ 8h</span>
                        </div>
                    </div>
                    <div class="progress" style="height: 7px; border-radius: 999px;">
                        <div class="progress-bar ${barColor}" style="width: ${pct}%;"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1" style="font-size: .75rem; color: #64748b;">
                        <span>Active assignments: <strong>${a.active}</strong></span>
                        <span>${pct}% capacity</span>
                    </div>
                </div>
            `);
        });
    }

    function syncDashboardFromServer() {
        $.get("{{ route('dashboard.liveData') }}", function (data) {
            if (!data || !Array.isArray(data.queueItems)) return;

            const currentByCode = new Map(queueItems.map(q => [String(q.code), q]));
            queueItems = data.queueItems.map(incoming => {
                const prev = currentByCode.get(String(incoming.code));
                if (prev && prev.is_running && incoming.is_running) {
                    const diff = Math.abs(Number(prev.elapsedSeconds || 0) - Number(incoming.elapsedSeconds || 0));
                    return {
                        ...incoming,
                        elapsedSeconds: diff <= 3 ? prev.elapsedSeconds : Number(incoming.elapsedSeconds || 0)
                    };
                }
                return incoming;
            });

            if (Array.isArray(data.artistWorkloads)) {
                artistWorkloads = data.artistWorkloads;
            }
            if (typeof data.totalOpenFile !== 'undefined') $('#kpi-open-files').text(data.totalOpenFile);
            if (typeof data.totalSentFileLink !== 'undefined') $('#kpi-sent-files').text(data.totalSentFileLink);
            if (typeof data.totalStop !== 'undefined') $('#kpi-total-stops').text(data.totalStop);

            renderQueue();
            renderWorkload();
        });
    }

    // 1. Tick every running row's timer + working artists' hours every 1 second
    setInterval(function () {
        queueItems.forEach(item => {
            if (item.is_running) {
                item.elapsedSeconds = (Number(item.elapsedSeconds) || 0) + 1;
                const $el = $(`.live-timer[data-timer-code="${item.code}"]`);
                if ($el.length) {
                    $el.text(formatHMS(item.elapsedSeconds)).addClass('is-running');
                }
            }
        });

        let workloadChanged = false;
        artistWorkloads.forEach(a => {
            if (a.is_working) {
                a.seconds = (Number(a.seconds) || 0) + 1;
                workloadChanged = true;
            }
        });
        if (workloadChanged) renderWorkload();
    }, 1000);

    // 2. Auto-fetch fresh status/assignment/log updates every 8 seconds
    setInterval(syncDashboardFromServer, 8000);

    // Toggle timer via toggleTimer endpoint + immediately sync fresh data
    $(document).on('click', '.btn-timer-action', function () {
        const code = String($(this).data('code'));
        const action = String($(this).data('action'));
        const item = queueItems.find(q => String(q.code) === code);
        if (!item) return;

        $.ajax({
            url: `/toggleTimer/${encodeURIComponent(code)}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                action: action
            },
            success: function (res) {
                if (res.status === 'success') {
                    item.is_running = Boolean(res.is_running);
                    item.last_action = res.last_action;
                    item.elapsedSeconds = Number(res.total_seconds ?? item.elapsedSeconds);
                    item.status = item.is_running
                        ? 'Working'
                        : (res.last_action === 'finish' ? 'Finished' : 'Paused');
                    if (res.artwork_status || res.ao_status) {
                        item.artwork_status = res.artwork_status || res.ao_status;
                    }
                    renderQueue();
                    syncDashboardFromServer();
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Timer Update Failed',
                    text: xhr.responseJSON?.message || 'Unable to toggle timer.'
                });
            }
        });
    });

    // Inspect artist time share via getShareTimeDuration
    $(document).on('click', '.btn-inspect-item', function () {
        const code = String($(this).data('code'));
        const item = queueItems.find(q => String(q.code) === code);
        if (!item) return;

        $('#itemTimelineModalTitle').text(`Time Share — ${item.code} (${item.title})`);
        const $nodes = $('#itemTimelineNodes').html('<div class="text-muted p-3">Loading time share...</div>');
        $('#itemTimelineModal').modal('show');

        $.get('/getShareTimeDuration', { id: code }, function (shares) {
            $nodes.empty();
            if (!Array.isArray(shares) || !shares.length) {
                $nodes.html('<div class="text-muted p-3">No time logs recorded for this item yet.</div>');
                return;
            }
            shares.forEach(s => {
                const secs = Math.round((Number(s.time_spent_milliseconds) || 0) / 1000);
                $nodes.append(`
                    <div class="timeline-node">
                        <span class="badge badge-info mb-2">${s.duration_share_percentage ?? 0}% SHARE</span>
                        <div class="font-weight-bold">${s.user_name}</div>
                        <div class="small text-primary mt-1">Tracked: <strong>${formatHMS(secs)}</strong></div>
                    </div>
                `);
            });
        });
    });

    // Header clock
    function updateClock() {
        const now = new Date();
        $('#live-time').text(now.toLocaleTimeString('en-US', {
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
        }));
        $('#live-date').text(now.toLocaleDateString('en-US', {
            weekday: 'long', month: 'long', day: 'numeric', year: 'numeric'
        }));
    }
    updateClock();
    setInterval(updateClock, 1000);

    renderQueue();
    renderWorkload();
});
</script>
@endsection
@extends('adminlte::page')

@section('title', 'DashBoard')

@section('plugins.Sweetalert2', true)
@section('plugins.Datatables', true)
@section('plugins.DatatablesPlugins', true)

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between">
        <div class="d-flex align-items-center mb-2 mb-md-0">
            <div class="d-flex align-items-center justify-content-center rounded bg-primary text-white shadow-sm mr-3"
                 style="width: 42px; height: 42px; font-size: 1.1rem; flex-shrink: 0;">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <h1 class="m-0 font-weight-bold text-dark" style="font-size: 1.35rem; line-height: 1.2;">
                    DashBoard
                </h1>
                {{-- <small class="text-muted">Artwork Workflow &amp; Real-Time Artist Tracking</small> --}}
                <small class="text-muted">Artwork Workflow </small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center">
            <span class="badge badge-light border px-3 py-2 text-success mr-2 mb-1" style="border-radius: 999px;">
                <i class="fas fa-circle mr-1 small"></i>
                Mon–Fri, 8:00 AM – 6:00 PM
            </span>
            <span class="badge badge-light border px-3 py-2 text-dark mb-1" style="border-radius: 999px;">
                <i class="far fa-clock mr-1 text-primary"></i>
                <span id="live-date"></span> &bull; <strong id="live-time"></strong>
            </span>
        </div>
    </div>
@stop

@section('content')
    <style>
        .pcc-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top-width: 4px;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            height: 100%;
        }
        .pcc-kpi-top    { border-top-color: #2563eb; }
        .pcc-kpi-green  { border-top-color: #10b981; }
        .pcc-kpi-purple { border-top-color: #6366f1; }
        .pcc-kpi-amber  { border-top-color: #f59e0b; }

        .pcc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .pcc-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .item-code-link:hover {
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
        }

        #liveArtworkQueueTable th,
        #liveArtworkQueueTable td {
            vertical-align: middle;
        }

        .live-timer {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 700;
            font-size: 0.92rem;
            color: #0f172a;
            white-space: nowrap;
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

    <div class="container-fluid pb-4">
        {{-- Top KPI Row --}}
        <div class="row mb-2">
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="pcc-kpi-card pcc-kpi-top d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-uppercase font-weight-bold text-muted small">In Progress Now</div>
                        <div class="d-flex align-items-center mt-2">
                            <h3 class="m-0 font-weight-bold text-dark mr-2" id="kpi-in-progress">0</h3>
                            {{-- <span class="badge badge-success px-2 py-1" style="border-radius: 999px;">
                                <i class="fas fa-circle mr-1 small"></i>Live
                            </span> --}}
                        </div>
                        <small class="text-muted d-block mt-1">Active timers running</small>
                    </div>
                    <div class="pcc-icon-box text-primary" style="background: #eff6ff;">
                        <i class="fas fa-stopwatch"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="pcc-kpi-card pcc-kpi-green d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-uppercase font-weight-bold text-muted small">Artists Working</div>
                        <div class="d-flex align-items-baseline mt-2">
                            <h3 class="m-0 font-weight-bold text-dark mr-1" id="kpi-artists-working">0</h3>
                            {{-- <span class="text-muted small" id="kpi-artists-total">/ 0 total</span> --}}
                        </div>
                        <small class="text-muted d-block mt-1">Active sessions today</small>
                    </div>
                    <div class="pcc-icon-box text-success" style="background: #ecfdf5;">
                        <i class="fas fa-palette"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="pcc-kpi-card pcc-kpi-purple d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-uppercase font-weight-bold text-muted small">Files Opened / Sent</div>
                        <div class="d-flex align-items-center mt-2">
                            {{-- <h3 class="m-0 font-weight-bold text-dark mr-2">{{ $totalOpenFile ?? 0 }}</h3> --}}
                            <h3 class="m-0 font-weight-bold text-dark mr-2">{{ $totalSentFileLink ?? 0 }}</h3>
                            {{-- <span class="badge badge-light text-primary border px-2 py-1" style="border-radius: 999px;"> --}}
                                {{-- Sent: {{ $totalSentFileLink ?? 0 }} --}}
                            </span>
                        </div>
                        {{-- <small class="text-muted d-block mt-1">AO file link tracking</small> --}}
                        <small class="text-muted d-block mt-1">AO file links Sent</small>
                    </div>
                    <div class="pcc-icon-box" style="background: #eef2ff; color: #4f46e5;">
                        <i class="fas fa-folder-open"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="pcc-kpi-card pcc-kpi-amber d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-uppercase font-weight-bold text-muted small">Queue</div>
                        <div class="d-flex align-items-center mt-2">
                            <h3 class="m-0 font-weight-bold text-dark mr-2" id="kpi-queue-paused">0</h3>
                            {{-- <span class="badge badge-warning px-2 py-1" style="border-radius: 999px;">
                                {{ $totalque ?? 0 }}
                            </span> --}}
                        </div>
                        <small class="text-muted d-block mt-1" id="kpi-queue-breakdown">0 unassigned, 0 paused</small>
                    </div>
                    <div class="pcc-icon-box text-warning" style="background: #fffbeb;">
                        <i class="fas fa-inbox"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Live Queue & Artist Workload --}}
        <div class="row">
            <div class="col-xl-12 col-lg-12 mb-4">
                <div class="pcc-card p-3 p-md-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-list-ul text-primary mr-2"></i>
                            Live Artwork Queue &amp; Artist Sessions
                        </h5>
                        {{-- <small class="text-muted">Click an <strong>Item Code</strong> to inspect time share</small> --}}
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="liveArtworkQueueTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Artwork / Client</th>
                                    <th>Artist &amp; Companions</th>
                                    <th>Artwork Status</th>
                                    <th>Tracked Time</th>
                                </tr>
                            </thead>
                            <tbody id="liveArtworkQueueBody"></tbody>
                        </table>
                    </div>
                </div>

                      {{-- Recent Workflow & Artist Activity Feed --}}
                      <br>
        <div class="row">
            <div class="col-12 mb-4">
                <div class="pcc-card p-3 p-md-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="m-0 font-weight-bold text-dark">
                                <i class="fas fa-stream text-primary mr-2"></i>
                                Recent Workflow &amp;  Activity 
                            </h5>
                            <small class="text-muted">
                               <span>activity_logs</span> 
                            </small>
                        </div>
                        <span class="badge badge-light border px-3 py-2 text-muted mt-2 mt-sm-0"
                              id="activity-feed-count" style="border-radius: 999px;">
                            0 recent events
                        </span>
                    </div>

                    <div id="activityFeedList"></div>

                    <div class="table-responsive">
    <table class="table table-hover mb-0 w-100" id="activityFeedTable">
        <thead class="thead-light">
            <tr>
                <th>Item Reference No.</th>
                <th>Event &amp; Status</th>
                <th>Actor</th>
                <th>Activity Details</th>
                <th class="text-right">When</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
                </div>
            </div>
        </div>
            </div>

            {{-- <div class="col-xl-4 col-lg-12 mb-4">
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
            </div> --}}

            
        </div>

  

        

        @if (View::exists('partials.modal.item_search'))
            @include('partials.modal.item_search')
        @endif
    </div>

    {{-- Time Share Modal --}}
    <div class="modal fade" id="itemTimelineModal" tabindex="-1" role="dialog" aria-labelledby="itemTimelineModalTitle" aria-hidden="true">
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
    let recentActivityLogs = @json($recentActivityLogs ?? []);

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

    function renderQueue() {
        const $tbody = $('#liveArtworkQueueBody').empty();

        if (!queueItems.length) {
            $tbody.append('<tr><td colspan="5" class="text-center text-muted py-4">No artwork items found.</td></tr>');
        } else {
            queueItems.forEach(item => {
                const companionsHtml = (item.companions || [])
                    .map(c => `<span class="badge badge-light border text-primary ml-1">+ ${c}</span>`)
                    .join('');

                const artistHtml = item.artist
                    ? `<span class="font-weight-bold text-dark">${item.artist}</span>${companionsHtml}`
                    : `<span class="text-muted font-italic">No artist assigned</span>`;

                const rawArtworkStatus = item.artwork_status ?? item.ao_status ?? 'Pending';

                $tbody.append(`
                    <tr>
                        <td>
                           <!-- <button type="button" class="btn btn-link p-0 item-code-link btn-inspect-item" data-code="${item.code}" data-ref="${item.rfa_reference}">
                             -->   ${item.code}
                         <!--</button> -->
                        </td>
                        <td><div class="font-weight-bold text-dark">${item.title}</div></td>
                        <td>${artistHtml}</td>
                        <td>${artworkStatusBadgeHtml(rawArtworkStatus)}</td>
                        <td>
                            <span class="live-timer ${item.is_running ? 'is-running' : ''}" data-timer-code="${item.code}">
                                ${formatHMS(item.elapsedSeconds)}
                            </span>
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

    function eventBadgeHtml(eventName) {
        const ev = String(eventName || '').toLowerCase();
        if (ev.includes('start') || ev.includes('resume')) {
            return '<span class="badge badge-success" style="border-radius:8px;">Timer Active</span>';
        }
        if (ev.includes('pause')) {
            return '<span class="badge badge-warning" style="border-radius:8px;">Paused</span>';
        }
        if (ev.includes('finish') || ev.includes('stop') || ev.includes('complet')) {
            return '<span class="badge badge-primary" style="border-radius:8px;">Completed</span>';
        }
        if (ev.includes('assign') || ev.includes('companion')) {
            return '<span class="badge badge-info" style="border-radius:8px;">Assignment</span>';
        }
        return `<span class="badge badge-light border text-dark" style="border-radius:8px;">${eventName || 'Activity'}</span>`;
    }

    // function renderActivityFeed() {
    //     const $list = $('#activityFeedList');
    //     const items = Array.isArray(recentActivityLogs) ? recentActivityLogs : [];
    //     console.log(items);
    //     $('#activity-feed-count').text(`${items.length} recent events`);

    //     if (!items.length) {
    //         $list.append('<div class="text-center text-muted py-4">No recent workflow activity found.</div>');
    //         return;
    //     }

    //     items.forEach(log => {
    //         const codeBadge = log.item_code
    //             ? `<button type="button" class="btn btn-link p-0 item-code-link btn-inspect-item mr-2" data-code="${log.item_code}">${log.item_code}</button>`
    //             : '';
    //         const statusBadge = log.status
    //             ? `<span class="badge badge-light border text-muted ml-1" style="border-radius:8px;">${log.status}</span>`
    //             : '';
    //         const refText = log.rfa_reference
    //             ? `<span class="text-muted small mr-2"><i class="fas fa-hashtag mr-1"></i>${log.rfa_reference}</span>`
    //             : '';
    //         const remarksHtml = log.remarks
    //             ? `<div class="small text-muted mt-1"><i class="far fa-comment-alt mr-1"></i>${log.remarks}</div>`
    //             : '';

    //         $list.append(`
    //             <div class="list-group-item px-0 py-3">
    //                 <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap: 8px;">
    //                     <div class="pr-2" style="min-width: 0;">
    //                         <div class="mb-1">
    //                             ${codeBadge}
    //                             ${eventBadgeHtml(log.event)}
    //                             ${statusBadge}
    //                             <strong class="text-dark ml-1">${log.actor_name || 'System'}</strong>
    //                         </div>
    //                         <div class="text-dark" style="font-size: 0.92rem;">${log.description || ''}</div>
    //                         ${remarksHtml}
    //                     </div>
    //                     <div class="text-right small text-muted" style="white-space: nowrap;">
    //                         <div><i class="far fa-clock mr-1"></i>${log.time_ago || ''}</div>
    //                         <div style="font-size: 0.75rem;">${log.timestamp || ''}</div>
    //                     </div>
    //                 </div>
    //                 <div class="mt-1">${refText}</div>
    //             </div>
    //         `);
    //     });
    // }

    // Tick every running row's timer + working artists' hours every 1 second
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

    // Inspect artist time share via getShareTimeDuration
    $(document).on('click', '.btn-inspect-item', function () {
        const code = String($(this).data('code'));
        const item = queueItems.find(q => String(q.code) === code);
        const title = item ? `${item.code} (${item.title})` : code;
          const ref = ref ? `${item.rfa_reference} (${item.rfa_reference})` : rfa_reference;

        $('#itemTimelineModalTitle').text(`Time Share — ${title}`);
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
    // renderActivityFeed();
});


const activityTable = $('#activityFeedTable').DataTable({
    processing: true,
    serverSide: true,
    pageLength: 10,
    order: [],
    ajax: {
        url: "{{ route('dashboard.activityLogs.data') }}",
        error: function (xhr, thrown, error) {
            console.error('activityFeedTable Ajax failed:', xhr.status, error, xhr.responseText);
        }
    },
    columns: [
        { data: 'item_badge', name: 'activity_logs.rfa_reference', orderable: false },
        { data: 'event_badge', name: 'activity_logs.event', orderable: false },
        { data: 'actor_name', name: 'actor_name', orderable: false },
        { data: 'description', name: 'activity_logs.description', orderable: false },
        { data: 'created_at', name: 'activity_logs.created_at', className: 'text-right', orderable: false }
    ],
    drawCallback: function (settings) {
        const total = settings.json ? settings.json.recordsTotal : 0;
        $('#activity-feed-count').text(`${total} total events`);
    }
});

// Auto-refresh activity logs every 8 seconds without resetting page position
setInterval(function () {
    activityTable.ajax.reload(null, false);
}, 8000);

</script>
@endsection
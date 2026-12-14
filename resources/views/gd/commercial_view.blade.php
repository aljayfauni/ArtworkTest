@extends('adminlte::page')

@section('title', 'Artwork | ' . $artwork->item_code)

@section('plugins.Sweetalert2', true)

@section('content_header')
@endsection

@section('content')
@php
    $logs = $artwork->timeLogs
        ->sortBy('id')
        ->values();

    $totalSeconds = 0;
    $activeStart = null;
    $lastActionTaken = optional($logs->last())->action_taken
        ?? ($artwork->action_taken ?? '');

    foreach ($logs as $log) {
        if (in_array($log->action, ['start', 'resume'], true)) {
            // Defensive: close a previous active interval if logs contain
            // consecutive start/resume events.
            if ($activeStart) {
                $totalSeconds += max(
                    0,
                    $activeStart->diffInSeconds($log->recorded_at, false)
                );
            }

            $activeStart = $log->recorded_at;
        } elseif (in_array($log->action, ['pause', 'finish'], true) && $activeStart) {
            $totalSeconds += max(
                0,
                $activeStart->diffInSeconds($log->recorded_at, false)
            );
            $activeStart = null;
        }
    }

    $isRunning = $activeStart !== null;
    $isFinished = $logs->last()?->action === 'finish';
    $startTime = $isRunning ? $activeStart->toIso8601String() : '';
@endphp
    <br>
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-palette mr-1"></i>
                        Artwork Details
                    </h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="text-primary">{{ $artwork->item_code }}</h3>
                            <p>
                                <strong>Item Description:</strong><br>
                                <span class="text-muted">{{ $artwork->description ?? 'N/A' }}</span>
                            </p>
                            <p>
                                <strong>Client:</strong><br>
                                <span class="text-muted">{{ $artwork->client_name ?? 'N/A' }}</span>
                            </p>
                            <p>
                                <strong>RFA Reference:</strong><br>
                                <span class="text-muted">{{ $artwork->rfa_reference ?? 'N/A' }}</span>
                            </p>
                              <p>
                                <strong>Status:</strong><br>
                                <span class="text-muted">{{ $artwork->status ?? 'N/A' }}</span>
                            </p>
                        </div>

                        <div class="col-md-3">
                            <p>
                                <strong>Status:</strong><br>
                         <span id="taskStatusBadge" class="badge
                                {{ $isRunning ? 'badge-success' : ($isFinished ? 'badge-secondary' : 'badge-warning') }}"
                                style="font-size: 1rem">
                                {{ $isRunning ? 'RUNNING' : ($isFinished ? 'STOPPED' : 'Ready?') }}
                            </span>
                            </p>

                            <p>
                                <strong>Assigned To:</strong><br>
                                <span class="text-muted">
                                    {{ $artwork->artist_name ?? $artwork->ao_name ?? 'Unassigned' }}
                                </span>
                            </p>

                            <p>
                                <strong>Action Taken:</strong><br>
                                <span id="selectedActionLabel" class="text-muted">
                                    {{ $lastActionTaken ?: 'Not selected' }}
                                </span>
                            </p>

                            <p>
                                <strong>Elapsed Time:</strong><br>
                                <h2
                                    id="sessionTimerDisplay"
                                    class="text-primary mb-0"
                                    data-total-seconds="{{ $totalSeconds }}"
                                    data-running="{{ $isRunning ? '1' : '0' }}"
                                    data-start-time="{{ $startTime }}"
                                >00:00:00</h2>
                            </p>
                        </div>

                          <div class="col-md-3">
                       <p>
                        <strong>Total Hrs:</strong><br>
                        <span id="total-hrs-value" class="text-muted" data-artwork-id="{{ $artwork->item_code ?? '' }}">
                            Loading...
                        </span>
                    </p>

                            
                        </div>
                    </div>
                    
                    <hr>

                    <div class="form-group">
                        @cannot('is-traffic')
                        <label for="action_taken">
                            Action Taken <span class="text-danger">*</span>
                        </label>

                        <select id="action_taken" class="form-control" required>
                            <option value="">-- Select an action --</option>
                            <option value="Re-touching" {{ $lastActionTaken === 'Re-touching' ? 'selected' : '' }}>
                                Re-touching
                            </option>
                            <option value="Revision" {{ $lastActionTaken === 'Revision' ? 'selected' : '' }}>
                                Revision
                            </option>
                            <option value="Redesign" {{ $lastActionTaken === 'Redesign' ? 'selected' : '' }}>
                                Redesign
                            </option>
                            <option value="For Profreading" {{ $lastActionTaken === 'For Profreading' ? 'selected' : '' }}>
                                For Proofreading
                            </option>
                        </select>

                        <small id="actionMessage" class="form-text text-muted">
                            Select an action before using the timer.
                        </small>
                        @endcannot
                    </div>

                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        @cannot('is-traffic')
                        <button id="btnStart" type="button" class="btn btn-success timer-action" data-action="start">
                            <i class="fas fa-play mr-1"></i> Start
                        </button>

                        <button id="btnPause" type="button" class="btn btn-warning timer-action" data-action="pause">
                            <i class="fas fa-pause mr-1"></i> Pause
                        </button>

                         <button id="btnOnHold" type="button" class="btn btn-warning timer-action" data-action="pause">
                            <i class="fas fa-pause mr-1"></i> On Hold
                        </button>

                        <button id="btnResume" type="button" class="btn btn-info timer-action" data-action="resume">
                            <i class="fas fa-redo mr-1"></i> Resume
                        </button>

                        <button id="btnFinish" type="button" class="btn btn-success timer-action" data-action="finish">
                            <i class="fas fa-check mr-1"></i> Finish Task
                        </button>
                        @endcannot
                    @can('is-supervisor')
                        <button type="button" 
                        class="btn btn-success btn-sm btn-supervisor-submit-to-ao"
                        data-id="{{ $artwork->rfa_reference }}"
                        data-item-code="{{ $artwork->item_code }}"
                        data-rfa-reference="{{ $artwork->rfa_reference }}"
                        data-item-desc="{{ $artwork->file_info }}"
                        data-client-name="{{ $artwork->client_name }}">
                    <i class="fas fa-paper-plane mr-1"></i> Submit Artwork To Ao
                </button>
                    @endcan
                    </div>
           
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-1"></i>
                        User Time Consumption
                    </h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Time Spent</th>
                            </tr>
                        </thead>
                        <tbody id="timeSpentDuration">
                            <tr>
                                <td colspan="3" class="text-center text-muted">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-friends mr-1"></i>
                        Companions
                    </h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Time Spent</th>
                            </tr>
                        </thead>
                        <tbody id="timeSpentDuration_companion">
                            <tr>
                                <td colspan="3" class="text-center text-muted">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-paperclip mr-1"></i>
                        Item &amp; File Link
                    </h3>
                </div>

                <div class="card-body">
                    <p class="text-muted">{{ $artwork->file_info ?? 'No file details available.' }}</p>

                    @if ($artwork->file_link)
                        <a
                            href="{{ $artwork->file_link }}"
                            class="btn btn-sm btn-info"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="fas fa-external-link-alt mr-1"></i>
                            View Link
                        </a>
                    @endif
                </div>
            </div>

            {{-- <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Activity Logs
                    </h3>
                    <span id="activity-log-count" class="badge badge-secondary float-right">0 events</span>
                </div>
  <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    <div id="activity-logs-container">
                        <p class="text-muted text-center">Loading activity logs...</p>
                    </div>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    <div id="activity-logs-container">
                        <p class="text-muted text-center">Loading activity logs...</p>
                    </div>
                </div>
            </div> --}}

            <div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title">
      <i class="fas fa-history mr-1"></i> Activity Logs
    </h3>
    <span id="activity-log-count" class="badge badge-secondary float-right">0 events</span>
  </div>

  <!-- Custom Log / Remark Form -->
  <div class="card-body border-bottom bg-light">
    <form id="custom-log-form" action="{{ route('saveCustomlog.save') }}" method="POST">
      @csrf
      <div class="form-group mb-2">
        <label for="custom-log-input" class="sr-only">Add Remark /Note</label>
        <input type="text" name="rfa_ref" id="rfa_ref" value = {{ $artwork->rfa_reference ?? '' }} hidden>
        <textarea 
          id="custom-log-input" 
          name="remark" 
          class="form-control form-control-sm" 
          rows="2" 
          placeholder="Write a custom remark or diary entry..." 
          required></textarea>
      </div>
      <div class="d-flex justify-content-end">
        <button type="submit" id="save-log-btn" class="btn btn-primary btn-sm">
          <i class="fas fa-plus mr-1"></i> Add Log
        </button>
      </div>
    </form>
  </div>

  <!-- Activity Logs List -->
  <div class="card-body" style="max-height: 500px; overflow-y: auto;">
    <div id="activity-logs-container">
      <p class="text-muted text-center">Loading activity logs...</p>
    </div>
  </div>
</div>

        </div>
    </div>

    <div class="modal fade" id="pauseRemarksModal" tabindex="-1" role="dialog" aria-labelledby="pauseRemarksModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form
                id="pauseRemarksForm"
                data-url="{{ route('pauseRemark', ['ref' => $artwork->rfa_reference]) }}"
            >
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="pauseRemarksModalLabel">Pause Task</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <label for="pauseRemarks">Remarks <span class="text-danger">*</span></label>
                        <textarea
                            id="pauseRemarks"
                            class="form-control"
                            rows="4"
                            maxlength="2000"
                            required
                            placeholder="Enter why this task is being paused..."
                        ></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" id="confirmPauseBtn" class="btn btn-warning">
                            Confirm Pause
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @include('partials.modal.supplied_file_verification')
    @include('partials.modal.specifications')
@endsection

{{-- @section('js')
    <script>
        const artworkCode = @json($artwork->item_code ?? request()->route('id'));
        const timerUrl = @json(url('artwork') . '/' . ($artwork->item_code ?? request()->route('id')) . '/timer');
        const activityLogsUrl = @json(route('artwork.activity_logs'));
        const csrfToken = @json(csrf_token());

        const initialTimerState = {
            running: @json((bool) $artwork->is_running),
            accumulated: @json((int) $artwork->total_seconds),
            startedAt: @json($startTime),
            action: @json($lastLog->action ?? '')
        };

        let timerInterval = null;
        let requestInProgress = false;

        function escapeHtml(value) {
            return $('<div>').text(value ?? '').html();
        }

                // ---------------------------------------------------------
        // LIVE CLOCK
        // ---------------------------------------------------------
        const $timeEl = $('#live-time');
        const $dateEl = $('#live-date');

        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
            const dateString = now.toLocaleDateString('en-US', {
                weekday: 'long',
                month: 'long',
                day: 'numeric',
                year: 'numeric'
            });

            $timeEl.text(timeString);
            $dateEl.text(dateString);
        }

        updateClock();
        setInterval(updateClock, 1000);
$(document).ready(function () {
    const $timer = $('#sessionTimerDisplay');
    if (!$timer.length) return;

    const totalSeconds = Number($timer.data('total-seconds')) || 0;
    const isRunning = String($timer.data('running')) === '1';
    const startTimeValue = $timer.data('start-time');
    const startTime = startTimeValue
        ? new Date(startTimeValue).getTime()
        : null;

    function format(seconds) {
        seconds = Math.max(0, Math.floor(seconds));

        const hours = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const secs = String(seconds % 60).padStart(2, '0');

        return `${hours}:${minutes}:${secs}`;
    }

    function update() {
        let seconds = totalSeconds;

        if (isRunning && startTime) {
            seconds += Math.floor((Date.now() - startTime) / 1000);
        }

        $timer.text(format(seconds));
    }

    update();

    if (isRunning) {
        setInterval(update, 1000);
    }
});
        function formatTime(seconds) {
            seconds = Math.max(0, Number(seconds) || 0);

            const hours = String(Math.floor(seconds / 3600)).padStart(2, '0');
            const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
            const remainingSeconds = String(seconds % 60).padStart(2, '0');

            return `${hours}:${minutes}:${remainingSeconds}`;
        }

        function formatMilliseconds(milliseconds) {
            milliseconds = Math.max(0, Number(milliseconds) || 0);

            const hours = String(Math.floor(milliseconds / 3600000)).padStart(2, '0');
            const minutes = String(Math.floor((milliseconds % 3600000) / 60000)).padStart(2, '0');
            const seconds = String(Math.floor((milliseconds % 60000) / 1000)).padStart(2, '0');
            const remainder = String(milliseconds % 1000).padStart(3, '0');

            return `${hours}:${minutes}:${seconds}.${remainder}`;
        }

        function getSelectedAction() {
            return $('#action_taken').val();
        }

        function setStatus(text, className) {
            $('#taskStatusBadge')
                .removeClass('badge-success badge-warning badge-secondary badge-danger')
                .addClass(className)
                .text(text);
        }

        function updateActionMessage() {
            const action = getSelectedAction();
            const label = action === 'For Profreading' ? 'For Proofreading' : action;

            $('#selectedActionLabel').text(label || 'Not selected');

            if (action) {
                $('#actionMessage')
                    .removeClass('text-muted text-warning')
                    .addClass('text-success')
                    .text(`Ready to track: ${label}`);
            } else {
                $('#actionMessage')
                    .removeClass('text-success')
                    .addClass('text-muted')
                    .text('Select an action before using the timer.');
            }

            updateButtons();
        }

        function updateButtons() {
            const running = initialTimerState.running;
            const hasAction = Boolean(getSelectedAction());

            $('.timer-action')
                .prop('disabled', !hasAction || requestInProgress)
                .addClass('d-none');

            if (running) {
                $('#btnPause, #btnFinish').removeClass('d-none');
            } else if (initialTimerState.action === 'finish') {
                // Task is finished: leave all timer controls hidden.
            } else if (initialTimerState.accumulated > 0) {
                $('#btnResume, #btnFinish').removeClass('d-none');
            } else {
                $('#btnStart').removeClass('d-none');
            }

            if (!hasAction) {
                $('.timer-action').prop('disabled', true);
            }
        }

        function stopTimer() {
            clearInterval(timerInterval);
            timerInterval = null;
        }

        function startTimer() {
            stopTimer();

            const startValue = initialTimerState.startedAt;
            const startTime = startValue ? new Date(startValue).getTime() : Date.now();
            const validStartTime = Number.isNaN(startTime) ? Date.now() : startTime;

            function updateDisplay() {
                const elapsedSeconds = Math.floor((Date.now() - validStartTime) / 1000);
                $('#sessionTimerDisplay').text(
                    formatTime(initialTimerState.accumulated + elapsedSeconds)
                );
            }

            updateDisplay();
            timerInterval = setInterval(updateDisplay, 1000);
        }

        function loadTimeBreakdown(url, selector, isCompanion = false) {
            const currentUserId = @json(auth()->id());

            $.ajax({
                url,
                type: 'GET',
                dataType: 'json',

                success(response) {
                    if (!Array.isArray(response) || response.length === 0) {
                        $(selector).html(
                            '<tr><td colspan="3" class="text-center text-muted">No tracking logs found.</td></tr>'
                        );
                        return;
                    }

                    const rows = response.map(item => {
                        const isYou = String(item.user_id) === String(currentUserId);
                        const role = Number(item.role) === 4 ? 'Artist' : (item.role || '-');
                        const displayedRole = isCompanion ? `Companion - ${role}` : role;

                        return `
                            <tr>
                                <td>
                                    ${escapeHtml(item.user_name || 'Unknown User')}
                                    ${isYou ? '<small class="text-primary">(You)</small>' : ''}
                                </td>
                                <td>${escapeHtml(displayedRole)}</td>
                                <td>${formatMilliseconds(item.time_spent_milliseconds)}</td>
                            </tr>
                        `;
                    }).join('');

                    $(selector).html(rows);
                },

                error(xhr) {
                    console.error('Could not load time breakdown:', xhr);
                    $(selector).html(
                        '<tr><td colspan="3" class="text-center text-danger">Could not load time records.</td></tr>'
                    );
                }
            });
        }

        function loadActivityLogs() {
            fetch(`${activityLogsUrl}?id=${encodeURIComponent(artworkCode)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Request failed (${response.status})`);
                    }

                    return response.json();
                })
                .then(logs => {
                    $('#activity-log-count').text(
                        `${logs.length} event${logs.length === 1 ? '' : 's'}`
                    );

                    if (!logs.length) {
                        $('#activity-logs-container').html(
                            '<p class="text-muted text-center">No activity recorded.</p>'
                        );
                        return;
                    }

                    const icons = {
                        timer_start: 'fa-play text-success',
                        timer_resume: 'fa-redo text-success',
                        timer_pause: 'fa-pause text-warning',
                        timer_finish: 'fa-check text-danger',
                        artist_assigned: 'fa-user-plus text-primary',
                        artist_reassigned: 'fa-exchange-alt text-info'
                    };

                    const items = logs.map(log => {
                        const icon = icons[log.event] || 'fa-info text-secondary';
                        const action = log.action_taken === 'For Profreading'
                            ? 'For Proofreading'
                            : log.action_taken;

                        return `
                            <div class="post">
                                <div class="user-block">
                                    <span class="username">${escapeHtml(log.description)}</span>
                                    <span class="description">
                                        <i class="far fa-clock"></i>
                                        ${escapeHtml(log.date)} ${escapeHtml(log.time)}
                                    </span>
                                </div>
                                <p>
                                    <i class="fas ${icon} mr-1"></i>
                                    ${action ? `<strong>${escapeHtml(action)}</strong><br>` : ''}
                                    ${escapeHtml(log.remarks)}
                                    <br>
                                    <small class="text-muted">By ${escapeHtml(log.actor_name)}</small>
                                </p>
                            </div>
                        `;
                    }).join('');

                    $('#activity-logs-container').html(items);
                })
                .catch(error => {
                    console.error('Could not load activity logs:', error);
                    $('#activity-logs-container').html(
                        '<p class="text-danger">Could not load activity logs.</p>'
                    );
                });
        }

        function updateTimerFromResponse(action, response) {
            const startsTimer = action === 'start' || action === 'resume';
            const serverStart = response.start_time
                ?? response.startTime
                ?? response.recorded_at;

            if (serverStart) {
                initialTimerState.startedAt = serverStart;
            } else {
                initialTimerState.startedAt = startsTimer ? new Date().toISOString() : '';
            }

            const serverAccumulated = response.accumulated
                ?? response.total_seconds
                ?? response.totalSeconds;

            if (serverAccumulated !== undefined && serverAccumulated !== null) {
                initialTimerState.accumulated = Number(serverAccumulated) || 0;
            } else if (!startsTimer) {
                const parts = $('#sessionTimerDisplay').text().split(':').map(Number);

                if (parts.length === 3 && parts.every(Number.isFinite)) {
                    initialTimerState.accumulated =
                        parts[0] * 3600 + parts[1] * 60 + parts[2];
                }
            }

            initialTimerState.running = response.is_running !== undefined
                ? Boolean(response.is_running)
                : startsTimer;

            initialTimerState.action = action;

            if (initialTimerState.running) {
                setStatus('RUNNING', 'badge-success');
                startTimer();
            } else {
                stopTimer();
                $('#sessionTimerDisplay').text(formatTime(initialTimerState.accumulated));

                if (action === 'finish') {
                    setStatus('STOPPED', 'badge-secondary');
                } else {
                    setStatus('PAUSED', 'badge-warning');
                }
            }

            updateButtons();
        }

        function sendTimerAction(action) {
            const actionTaken = getSelectedAction();

            if (!actionTaken && action !== 'auto-shift-end') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Action Required',
                    text: 'Select an action before using the timer.'
                });
                return;
            }

            if (requestInProgress) return;

            requestInProgress = true;
            updateButtons();

            $.ajax({
                url: timerUrl,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    action,
                    action_taken: actionTaken
                },

                success(response) {
                    updateTimerFromResponse(action, response);

                    loadTimeBreakdown(
                        `/getTimeShareDuration/${encodeURIComponent(artworkCode)}`,
                        '#timeSpentDuration'
                    );

                    loadActivityLogs();
                },

                error(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Timer Error',
                        text: xhr.responseJSON?.message || 'Unable to process timer action.'
                    });
                },

                complete() {
                    requestInProgress = false;
                    updateButtons();
                }
            });
        }

        function confirmFinish() {
            const action = getSelectedAction();
            const label = action === 'For Profreading' ? 'For Proofreading' : action;

            Swal.fire({
                title: 'Finish Task?',
                text: `This will finish the task under "${label}".`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Finish Task',
                cancelButtonText: 'Cancel'
            }).then(result => {
                if (result.isConfirmed) {
                    sendTimerAction('finish');
                }
            });
        }

        $(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $('#action_taken').on('change', updateActionMessage);

            $('.timer-action').on('click', function () {
                const action = $(this).data('action');

                if (action === 'pause') {
                    $('#pauseRemarks').val('');
                    $('#pauseRemarksModal').modal('show');
                    return;
                }

                if (action === 'finish') {
                    confirmFinish();
                    return;
                }

                sendTimerAction(action);
            });

            $('#pauseRemarksForm').on('submit', function (event) {
                event.preventDefault();

                const remarks = $('#pauseRemarks').val().trim();

                if (!remarks) {
                    $('#pauseRemarks').focus();
                    return;
                }

                const $button = $('#confirmPauseBtn');
                $button.prop('disabled', true);

                $.ajax({
                    url: $(this).data('url'),
                    type: 'POST',
                    data: {
                        _token: csrfToken,
                        remarks
                    },

                    success() {
                        $('#pauseRemarksModal').modal('hide');
                        sendTimerAction('pause');
                    },

                    error(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Could not save remarks',
                            text: xhr.responseJSON?.message || 'Please try again.'
                        });
                    },

                    complete() {
                        $button.prop('disabled', false);
                    }
                });
            });

            loadTimeBreakdown(
                `/getTimeShareDuration/${encodeURIComponent(artworkCode)}`,
                '#timeSpentDuration'
            );

            loadTimeBreakdown(
                `/getTimeShareDurationCompanion/${encodeURIComponent(artworkCode)}`,
                '#timeSpentDuration_companion',
                true
            );

            loadActivityLogs();

            if (initialTimerState.running) {
                setStatus('RUNNING', 'badge-success');
                startTimer();
            } else {
                $('#sessionTimerDisplay').text(formatTime(initialTimerState.accumulated));
            }

            updateActionMessage();
        });

            // 1. Check Working Hours (Mon-Fri, 8 AM to 6 PM, excluding holidays)
    function isWorkingHours() {
        const now = new Date();
        const day = now.getDay(), hour = now.getHours();
        const today = now.toISOString().split('T')[0];
        const holidays = ['2026-11-05', '2026-12-25'];

        if (day === 0 || day === 6 || holidays.includes(today)) return false;
        return hour >= 8 && hour < 18;
    }

    // 2. Format Seconds -> HH:MM:SS (Main Top Running Session Display UI Element Only)
    function formatTime(s) {
        return new Date(Math.max(0, s) * 1000).toISOString().substr(11, 8);
    }

    //  UI Badge Helper
    function setBadge(type, text, icon) {
        $badge.attr('class', `badge badge-${type}`).html(`<i class="fas fa-${icon} mr-1"></i> ${text}`);
    }

    //  Update Header UI Controls Display values
    function renderUI() {
        const isRunning = $wrap.data('running') == true;
        const state = $wrap.data('action-state');
        const accumulated = parseInt($wrap.data('accumulated')) || 0;
        const isOpen = isWorkingHours();

        $('#btnStart, #btnPause, #btnResume, #btnFinish').addClass('d-none').prop('disabled', !isOpen);
        if (accumulated > 0 || isRunning) $('#btnFinish').removeClass('d-none');

        if (isRunning) {
            if (!isOpen) return sendTimerAction('auto-shift-end');
            $('#btnPause').removeClass('d-none');
            setBadge('success pulse-live', 'Running', 'play-circle');
            startTimer();
        } else {
            $timer.text(formatTime(accumulated));
            
            if (accumulated === 0 && !state) {
                $('#btnStart').removeClass('d-none');
                $('#btnFinish').addClass('d-none');
                setBadge('warning', 'Ready', 'clock');
            } else {
                $('#btnResume').removeClass('d-none');
                if (state === 'finish') setBadge('secondary', 'Stopped', 'check-circle');
                else if (state === 'auto-shift-end') setBadge('danger', 'Shift Ended', 'history');
                else setBadge('warning', 'Paused', 'pause-circle');
            }

            startMonitoring();
        }

        if (!isOpen) {
            if (state !== 'finish' && state !== 'auto-shift-end') {
                setBadge('danger', 'Locked (Off-hours)', 'lock');
            }
        }
    }
    </script> --}}

    @section('js')
<script>
    const artworkCode = @json($artwork->item_code ?? request()->route('id'));
    const timerUrl = @json(url('artwork') . '/' . ($artwork->item_code ?? request()->route('id')) . '/timer');
    const activityLogsUrl = @json(route('artwork.activity_logs'));
    const csrfToken = @json(csrf_token());

    const initialTimerState = {
        running: @json((bool) $artwork->is_running),
        accumulated: @json((int) $artwork->total_seconds),
        startedAt: @json($startTime),
        action: @json($lastLog->action ?? '')
    };

    let timerInterval = null;
    let requestInProgress = false;

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    // Live clock
    const $timeEl = $('#live-time');
    const $dateEl = $('#live-date');

    function updateClock() {
        const now = new Date();

        $timeEl.text(now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        }));

        $dateEl.text(now.toLocaleDateString('en-US', {
            weekday: 'long',
            month: 'long',
            day: 'numeric',
            year: 'numeric'
        }));
    }

    updateClock();
    setInterval(updateClock, 1000);

    function formatTime(seconds) {
        seconds = Math.max(0, Number(seconds) || 0);

        const hours = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const remainingSeconds = String(seconds % 60).padStart(2, '0');

        return `${hours}:${minutes}:${remainingSeconds}`;
    }

    // function formatMilliseconds(milliseconds) {
    //     milliseconds = Math.max(0, Number(milliseconds) || 0);

    //     const hours = String(Math.floor(milliseconds / 3600000)).padStart(2, '0');
    //     const minutes = String(Math.floor((milliseconds % 3600000) / 60000)).padStart(2, '0');
    //     const seconds = String(Math.floor((milliseconds % 60000) / 1000)).padStart(2, '0');
    //     const remainder = String(milliseconds % 1000).padStart(3, '0');

    //     return `${hours}:${minutes}:${seconds}.${remainder}`;
    // }

    function formatMilliseconds(value) {
    if (typeof value === 'string' && value.includes(':')) {
        // For values like "00:00:12.345", remove the fractional seconds.
        return value.split('.')[0];
    }

    const totalSeconds = Math.floor(
        Math.max(0, Number(value) || 0) / 1000
    );

    return formatTime(totalSeconds);
}

    function getSelectedAction() {
        return $('#action_taken').val();
    }

    function setStatus(text, className) {
        $('#taskStatusBadge')
            .removeClass('badge-success badge-warning badge-secondary badge-danger')
            .addClass(className)
            .text(text);
    }

    function updateActionMessage() {
        const action = getSelectedAction();
        const label = action === 'For Profreading' ? 'For Proofreading' : action;

        $('#selectedActionLabel').text(label || 'Not selected');

        if (action) {
            $('#actionMessage')
                .removeClass('text-muted text-warning')
                .addClass('text-success')
                .text(`Ready to track: ${label}`);
        } else {
            $('#actionMessage')
                .removeClass('text-success')
                .addClass('text-muted')
                .text('Select an action before using the timer.');
        }

        updateButtons();
    }

    function updateButtons() {
        const running = initialTimerState.running;
        const hasAction = Boolean(getSelectedAction());

        $('.timer-action')
            .prop('disabled', !hasAction || requestInProgress)
            .addClass('d-none');

        if (running) {
            $('#btnPause, #btnFinish').removeClass('d-none');
        } else if (initialTimerState.action === 'finish') {
            // Finished tasks have no timer controls.
        } else if (initialTimerState.accumulated > 0) {
            $('#btnResume, #btnFinish').removeClass('d-none');
        } else {
            $('#btnStart').removeClass('d-none');
        }

        if (!hasAction) {
            $('.timer-action').prop('disabled', true);
        }
    }

    function stopTimer() {
        clearInterval(timerInterval);
        timerInterval = null;
    }

    function startTimer() {
        stopTimer();

        const startValue = initialTimerState.startedAt;
        const parsedStartTime = startValue ? new Date(startValue).getTime() : Date.now();
        const validStartTime = Number.isNaN(parsedStartTime) ? Date.now() : parsedStartTime;

        function updateDisplay() {
            const elapsedSeconds = Math.floor((Date.now() - validStartTime) / 1000);

            $('#sessionTimerDisplay').text(
                formatTime(initialTimerState.accumulated + elapsedSeconds)
            );
        }

        updateDisplay();
        timerInterval = setInterval(updateDisplay, 1000);
    }

    function loadTimeBreakdown(url, selector, isCompanion = false) {
        const currentUserId = @json(auth()->id());

        $.ajax({
            url,
            type: 'GET',
            dataType: 'json',

            success(response) {
                if (!Array.isArray(response) || response.length === 0) {
                    $(selector).html(
                        '<tr><td colspan="3" class="text-center text-muted">No tracking logs found.</td></tr>'
                    );
                    return;
                }

                const rows = response.map(item => {
                    const isYou = String(item.user_id) === String(currentUserId);
                    const role = Number(item.role) === 4 ? 'Artist' : (item.role || '-');
                    const displayedRole = isCompanion ? `Companion - ${role}` : role;

                    return `
                        <tr>
                            <td>
                                ${escapeHtml(item.user_name || 'Unknown User')}
                                ${isYou ? '<small class="text-primary">(You)</small>' : ''}
                            </td>
                            <td>${escapeHtml(displayedRole)}</td>
                            <td>${formatMilliseconds(item.time_spent_milliseconds)}</td>
                        </tr>
                    `;
                }).join('');

                $(selector).html(rows);
            },

            error(xhr) {
                console.error('Could not load time breakdown:', xhr);
                $(selector).html(
                    '<tr><td colspan="3" class="text-center text-danger">Could not load time records.</td></tr>'
                );
            }
        });
    }

    // function loadActivityLogs() {
    //     fetch(`${activityLogsUrl}?id=${encodeURIComponent(artworkCode)}`, {
    //         headers: {
    //             'Accept': 'application/json',
    //             'X-Requested-With': 'XMLHttpRequest'
    //         }
    //     })
    //         .then(response => {
    //             if (!response.ok) {
    //                 throw new Error(`Request failed (${response.status})`);
    //             }

    //             return response.json();
    //         })
    //         .then(logs => {
    //             $('#activity-log-count').text(
    //                 `${logs.length} event${logs.length === 1 ? '' : 's'}`
    //             );

    //             if (!logs.length) {
    //                 $('#activity-logs-container').html(
    //                     '<p class="text-muted text-center">No activity recorded.</p>'
    //                 );
    //                 return;
    //             }

    //             const icons = {
    //                 timer_start: 'fa-play text-success',
    //                 timer_resume: 'fa-redo text-success',
    //                 timer_pause: 'fa-pause text-warning',
    //                 timer_finish: 'fa-check text-danger',
    //                 timer_auto_shift_end: 'fa-history text-danger',
    //                 artist_assigned: 'fa-user-plus text-primary',
    //                 artist_reassigned: 'fa-exchange-alt text-info'
    //             };

    //             const items = logs.map(log => {
    //                 const icon = icons[log.event] || 'fa-info text-secondary';
    //                 const action = log.action_taken === 'For Profreading'
    //                     ? 'For Proofreading'
    //                     : log.action_taken;

    //                 return `
    //                     <div class="post">
    //                         <div class="user-block">
    //                             <span class="username"> ${escapeHtml(log.description)}</span>
    //                             <span class="description">
    //                                 <i class="far fa-clock"></i>
    //                                 ${escapeHtml(log.date)} ${escapeHtml(log.time)}
    //                             </span>
    //                         </div>
    //                         <p>
    //                             <i class="fas ${icon} mr-1"></i>
    //                             ${action ? `<strong>${escapeHtml(action)}</strong><br>` : ''}
    //                             ${escapeHtml(log.remarks)}
    //                             <br>
    //                             <small class="text-muted">By ${escapeHtml(log.actor_name)}</small>
    //                         </p>
    //                     </div>
    //                 `;
    //             }).join('');

    //             $('#activity-logs-container').html(items);
    //         })
    //         .catch(error => {
    //             console.error('Could not load activity logs:', error);
    //             $('#activity-logs-container').html(
    //                 '<p class="text-danger">Could not load activity logs.</p>'
    //             );
    //         });
    // }

        function loadActivityLogs() {
        fetch(`${activityLogsUrl}?id=${encodeURIComponent(artworkCode)}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Request failed (${response.status})`);
                }

                return response.json();
            })
            .then(logs => {
                $('#activity-log-count').text(
                    `${logs.length} event${logs.length === 1 ? '' : 's'}`
                );

                if (!logs.length) {
                    $('#activity-logs-container').html(
                        '<p class="text-muted text-center py-4 mb-0">No activity recorded.</p>'
                    );
                    return;
                }

                const icons = {
                    timer_start: 'fa-play text-success',
                    timer_resume: 'fa-redo text-success',
                    timer_pause: 'fa-pause text-warning',
                    timer_finish: 'fa-check text-danger',
                    timer_auto_shift_end: 'fa-history text-danger',
                    artist_assigned: 'fa-user-plus text-primary',
                    artist_reassigned: 'fa-exchange-alt text-info'
                };

                const items = logs.map((log, index) => {
                    const icon = icons[log.event] || 'fa-comment-alt text-muted';
                    const action = log.action_taken === 'For Profreading'
                        ? 'For Proofreading'
                        : log.action_taken;
                    const isLast = index === logs.length - 1;

                    return `
                        <div class="d-flex align-items-start ${isLast ? '' : 'pb-3 mb-3 border-bottom'}">
                            <i class="fas ${icon} mr-3 mt-1" style="width: 16px; text-align: center;"></i>

                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <span class="text-dark">
                                        <strong>${escapeHtml(log.actor_name)}</strong>
                                        <span class="text-muted">${escapeHtml(log.description)}</span>
                                        ${action ? `<span class="badge badge-light border ml-1">${escapeHtml(action)}</span>` : ''}
                                    </span>
                                    <span class="text-muted text-nowrap ml-2">
                                        ${escapeHtml(log.date)} ${escapeHtml(log.time)}
                                    </span>
                                </div>

                                ${log.remarks ? `
                                    <p class="mb-0 mt-1 text-dark" style="white-space: pre-line;">${escapeHtml(log.remarks)}</p>
                                ` : ''}
                            </div>
                        </div>
                    `;
                }).join('');

                $('#activity-logs-container').html(items);
            })
            .catch(error => {
                console.error('Could not load activity logs:', error);
                $('#activity-logs-container').html(
                    '<p class="text-danger text-center py-3 mb-0">Could not load activity logs.</p>'
                );
            });
    }


    // function updateTimerFromResponse(action, response) {
    //     const startsTimer = action === 'start' || action === 'resume';
    //     const serverStart = response.start_time
    //         ?? response.startTime
    //         ?? response.recorded_at;

    //     initialTimerState.startedAt = serverStart
    //         || (startsTimer ? new Date().toISOString() : '');

    //     const serverAccumulated = response.accumulated
    //         ?? response.total_seconds
    //         ?? response.totalSeconds;

    //     if (serverAccumulated !== undefined && serverAccumulated !== null) {
    //         initialTimerState.accumulated = Number(serverAccumulated) || 0;
    //     } else if (!startsTimer) {
    //         const parts = $('#sessionTimerDisplay').text().split(':').map(Number);

    //         if (parts.length === 3 && parts.every(Number.isFinite)) {
    //             initialTimerState.accumulated =
    //                 parts[0] * 3600 + parts[1] * 60 + parts[2];
    //         }
    //     }

    //     initialTimerState.running = response.is_running !== undefined
    //         ? Boolean(response.is_running)
    //         : startsTimer;

    //     initialTimerState.action = action;

    //     if (initialTimerState.running) {
    //         setStatus('RUNNING', 'badge-success');
    //         startTimer();
    //     } else {
    //         stopTimer();
    //         $('#sessionTimerDisplay').text(formatTime(initialTimerState.accumulated));

    //         if (action === 'finish') {
    //             setStatus('STOPPED', 'badge-secondary');
    //         } else if (action === 'auto-shift-end') {
    //             setStatus('SHIFT ENDED', 'badge-danger');
    //         } else {
    //             setStatus('PAUSED', 'badge-warning');
    //         }
    //     }

    //     updateButtons();
    // }
    function updateTimerFromResponse(action, response) {
        const startsTimer = action === 'start' || action === 'resume';
        const serverStart =
            response.start_time ??
            response.startTime ??
            response.recorded_at;

        initialTimerState.startedAt = serverStart
            || (startsTimer ? new Date().toISOString() : '');

        const serverAccumulated =
            response.accumulated ??
            response.total_seconds ??
            response.totalSeconds;

        if (serverAccumulated !== undefined && serverAccumulated !== null) {
            let seconds = Number(serverAccumulated) || 0;

            // If the server returns milliseconds, convert to seconds.
            if (seconds > 86400) {
                seconds = Math.floor(seconds / 1000);
            }

            initialTimerState.accumulated = Math.floor(seconds);
        } else if (!startsTimer) {
            const parts = $('#sessionTimerDisplay').text().split(':').map(Number);

            if (parts.length === 3 && parts.every(Number.isFinite)) {
                initialTimerState.accumulated =
                    parts[0] * 3600 + parts[1] * 60 + parts[2];
            }
        }

        initialTimerState.running = response.is_running !== undefined
            ? Boolean(response.is_running)
            : startsTimer;

        initialTimerState.action = action;

        if (initialTimerState.running) {
            setStatus('RUNNING', 'badge-success');
            startTimer();
        } else {
            stopTimer();
            $('#sessionTimerDisplay').text(
                formatTime(initialTimerState.accumulated)
            );

            setStatus(
                action === 'finish' ? 'STOPPED' :
                action === 'auto-shift-end' ? 'SHIFT ENDED' : 'PAUSED',
                action === 'finish' ? 'badge-secondary' :
                action === 'auto-shift-end' ? 'badge-danger' : 'badge-warning'
            );
        }

        updateButtons();
    }
    function sendTimerAction(action) {
        const actionTaken = getSelectedAction();

        if (!actionTaken && action !== 'auto-shift-end') {
            Swal.fire({
                icon: 'warning',
                title: 'Action Required',
                text: 'Select an action before using the timer.'
            });
            return;
        }

        if (requestInProgress) return;

        requestInProgress = true;
        updateButtons();

        $.ajax({
            url: timerUrl,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                action,
                action_taken: actionTaken
            },

            success(response) {
                updateTimerFromResponse(action, response);

                loadTimeBreakdown(
                    `/getTimeShareDuration/${encodeURIComponent(artworkCode)}`,
                    '#timeSpentDuration'
                );

                loadActivityLogs();
            },

            error(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Timer Error',
                    text: xhr.responseJSON?.message || 'Unable to process timer action.'
                });
            },

            complete() {
                requestInProgress = false;
                updateButtons();
            }
        });
    }

    // Monday-Friday, 8 AM to 6 PM, excluding configured holidays.
    function isWorkingHours(date = new Date()) {
        const day = date.getDay();
        const dateKey = [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0')
        ].join('-');

        const holidays = ['2026-11-05', '2026-12-25'];

        return day !== 0 &&
            day !== 6 &&
            !holidays.includes(dateKey) &&
            date.getHours() >= 8 &&
            date.getHours() < 18;
    }

    function checkWorkingHours() {
        if (initialTimerState.running && !isWorkingHours()) {
            sendTimerAction('auto-shift-end');
        }
    }

    function confirmFinish() {
        const action = getSelectedAction();
        const label = action === 'For Profreading' ? 'For Proofreading' : action;

        Swal.fire({
            title: 'Finish Task?',
            text: `This will finish the task under "${label}".`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Finish Task',
            cancelButtonText: 'Cancel'
        }).then(result => {
            if (result.isConfirmed) {
                sendTimerAction('finish');
            }
        });
    }

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });

        $('#action_taken').on('change', updateActionMessage);

        $('.timer-action').on('click', function () {
            const action = $(this).data('action');

            if (action === 'pause') {
                $('#pauseRemarks').val('');
                $('#pauseRemarksModal').modal('show');
                return;
            }

                if (action === 'OnHold') {
                $('#pauseRemarks').val('');
                $('#pauseRemarksModal').modal('show');
                return;
            }

            if (action === 'finish') {
                confirmFinish();
                return;
            }

            sendTimerAction(action);
        });

        $('#pauseRemarksForm').on('submit', function (event) {
            event.preventDefault();

            const remarks = $('#pauseRemarks').val().trim();

            if (!remarks) {
                $('#pauseRemarks').focus();
                return;
            }

            const $button = $('#confirmPauseBtn');
            $button.prop('disabled', true);

            $.ajax({
                url: $(this).data('url'),
                type: 'POST',
                data: {
                    _token: csrfToken,
                    remarks
                },

                success() {
                    $('#pauseRemarksModal').modal('hide');
                    sendTimerAction('pause');
                },

                error(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Could not save remarks',
                        text: xhr.responseJSON?.message || 'Please try again.'
                    });
                },

                complete() {
                    $button.prop('disabled', false);
                }
            });
        });

                $('#onHoldRemarksForm').on('submit', function (event) {
            event.preventDefault();

            const remarks = $('#pauseRemarks').val().trim();

            if (!remarks) {
                $('#pauseRemarks').focus();
                return;
            }

            const $button = $('#confirmPauseBtn');
            $button.prop('disabled', true);

            $.ajax({
                url: $(this).data('url'),
                type: 'POST',
                data: {
                    _token: csrfToken,
                    remarks
                },

                success() {
                    $('#pauseRemarksModal').modal('hide');
                    sendTimerAction('onhold');
                },

                error(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Could not save remarks',
                        text: xhr.responseJSON?.message || 'Please try again.'
                    });
                },

                complete() {
                    $button.prop('disabled', false);
                }
            });
        });

        loadTimeBreakdown(
            `/getTimeShareDuration/${encodeURIComponent(artworkCode)}`,
            '#timeSpentDuration'
        );

        loadTimeBreakdown(
            `/getTimeShareDurationCompanion/${encodeURIComponent(artworkCode)}`,
            '#timeSpentDuration_companion',
            true
        );

        loadActivityLogs();

        if (initialTimerState.running) {
            setStatus('RUNNING', 'badge-success');
            startTimer();
        } else {
            $('#sessionTimerDisplay').text(formatTime(initialTimerState.accumulated));
        }

        updateActionMessage();

        // Stop a running timer when outside working hours.
        checkWorkingHours();
        setInterval(checkWorkingHours, 30 * 1000);
    });


    //update status submit to ao
    $(document).on('click', '.btn-supervisor-submit-to-ao', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'Submit To Ao',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Submit to Ao',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/gd_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Proof Reading.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Submit Artwork to Ao');
            });
        }
    });
});
</script>
<script>
$(document).ready(function () {
    const $totalHrsEl = $('#total-hrs-value');
    const artworkId = $totalHrsEl.data('artwork-id');

    if (!artworkId) {
        $totalHrsEl.text('0 hrs');
        return;
    }

//     $.ajax({
//         url: `/artwork/getTotalHoursSpent/${artworkId}`,
//         type: 'GET',
//         success: function (response) {
//             // Displays e.g. "3 hrs" (or "3 hrs (Artist: 2h, Companion: 1h)" if you want details)
//             const totalHours = response.total_hours ?? 0;
//             $totalHrsEl.text(`${totalHours} hrs`);
//         },
//         error: function () {
//             $totalHrsEl.text('N/A');
//         }
//     });
// });

$.ajax({
    url: `/artwork/getTotalHoursSpent/${encodeURIComponent(artworkId)}`,
    type: 'GET',
    success: function (response) {
        const formattedTime = response.total_formatted ?? formatMsToHms(response.total_milliseconds);
        const totalHours = response.total_hours ?? 0;

        // Example: "01:10:20 (1.17 hrs)" or just formattedTime
        $totalHrsEl.text(`${formattedTime} (${totalHours} hrs)`);
    },
    error: function () {
        $totalHrsEl.text('N/A');
    }
});
});

function formatMsToHms(ms) {
    const totalSeconds = Math.max(0, Math.floor((Number(ms) || 0) / 1000));
    const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
    const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
    const seconds = String(totalSeconds % 60).padStart(2, '0');

    return `${hours}:${minutes}:${seconds}`;
}


</script>

<script>
$('#custom-log-form').on('submit', function(e) {
    e.preventDefault();

    let form = $(this);

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(), // Automatically sends _token and remark
        success: function(response) {
            // Clear textarea
            $('#custom-log-input').val('');
            
            // Reload or append your logs here
            // Example: loadActivityLogs(); 
        },
        error: function(xhr) {
            alert('Error saving log.');
        }
    });
      loadActivityLogs();
});
</script>


@endsection
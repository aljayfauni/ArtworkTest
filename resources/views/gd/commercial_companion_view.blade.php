@extends('adminlte::page')

@section('title', 'Artwork | ' . $artwork->item_code)

@section('plugins.Sweetalert2', true)

@section('content_header')
@endsection

@section('content')
@php
    $startTime = $isRunning
        ? $activeStart?->toIso8601String()
        : '';

    $lastActionTaken = $lastActionTaken ?? '';
    $isFinished = $isFinished ?? false;
@endphp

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
                            <strong>Artwork Status:</strong><br>
                            <span class="text-muted">{{ $artwork->status ?? 'N/A' }}</span>
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p>
                            <strong>Your Timer:</strong><br>
                            <span
                                id="taskStatusBadge"
                                class="badge {{ $isRunning ? 'badge-success' : ($isFinished ? 'badge-secondary' : 'badge-warning') }}"
                                style="font-size: 1rem"
                            >
                                {{ $isRunning ? 'RUNNING' : ($isFinished ? 'FINISHED' : 'READY') }}
                            </span>
                        </p>

                        <p>
                            <strong>Artist:</strong><br>
                            <span class="text-muted">
                                {{ $artwork->artist_name ?? $artwork->ao_name ?? 'Unassigned' }}
                            </span>
                        </p>

                        <p>
                            <strong>Your Action:</strong><br>
                            <span id="selectedActionLabel" class="text-muted">
                                {{ $lastActionTaken ?: 'Not selected' }}
                            </span>
                        </p>

                        <div>
                            <strong>Your Elapsed Time:</strong>
                            <h4
                                id="sessionTimerDisplay"
                                class="text-primary mb-0"
                                data-total-seconds="{{ (int) $totalSeconds }}"
                                data-running="{{ $isRunning ? '1' : '0' }}"
                                data-start-time="{{ $startTime }}"
                            >00:00:00</h4>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="form-group">
                    <label for="action_taken">
                        Action Taken <span class="text-danger">*</span>
                    </label>

                    <select id="action_taken" class="form-control" {{ $isFinished ? 'disabled' : '' }}>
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
                        Select an action before using your timer.
                    </small>
                </div>

                <div class="d-flex flex-wrap" style="gap: 8px;">
                    <button
                        id="btnStart"
                        type="button"
                        class="btn btn-success timer-action"
                        data-action="start"
                    >
                        <i class="fas fa-play mr-1"></i> Start
                    </button>

                    <button
                        id="btnPause"
                        type="button"
                        class="btn btn-warning timer-action"
                        data-action="pause"
                    >
                        <i class="fas fa-pause mr-1"></i> Pause
                    </button>

                    <button
                        id="btnResume"
                        type="button"
                        class="btn btn-info timer-action"
                        data-action="resume"
                    >
                        <i class="fas fa-redo mr-1"></i> Resume
                    </button>

                    <button
                        id="btnFinish"
                        type="button"
                        class="btn btn-success timer-action"
                        data-action="finish"
                    >
                        <i class="fas fa-check mr-1"></i> Finish
                    </button>
                </div>
            </div>
        </div>

        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-friends mr-1"></i>
                    Companion Time Consumption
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

        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-1"></i>
                    Artwork Activity Logs
                </h3>
                <span id="activity-log-count" class="badge badge-secondary float-right">0 events</span>
            </div>

            <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                <div id="activity-logs-container">
                    <p class="text-muted text-center">Loading activity logs...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(function () {
    const artworkCode = @json($artwork->item_code);
    const timerUrl = @json(route('artwork.companion.timer', ['item_code' => $artwork->item_code]));
    const activityLogsUrl = @json(route('artwork.activity_logs'));
    const companionBreakdownUrl = @json(url('/getTimeShareDurationCompanion/' . rawurlencode($artwork->item_code)));
    const csrfToken = @json(csrf_token());
    const currentUserId = @json(auth()->id());

    const timer = {
        running: String($('#sessionTimerDisplay').data('running')) === '1',
        totalSeconds: Number($('#sessionTimerDisplay').data('total-seconds')) || 0,
        startedAt: $('#sessionTimerDisplay').data('start-time') || null,
        lastAction: @json(optional(collect($logs ?? [])->last())->action),
        finished: @json((bool) $isFinished),
        busy: false
    };

    let clockInterval = null;

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function formatTime(seconds) {
        seconds = Math.max(0, Math.floor(Number(seconds) || 0));

        const hours = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const secs = String(seconds % 60).padStart(2, '0');

        return `${hours}:${minutes}:${secs}`;
    }

    function displaySeconds() {
        let seconds = timer.totalSeconds;

        if (timer.running && timer.startedAt) {
            const startMs = new Date(timer.startedAt).getTime();

            if (!Number.isNaN(startMs)) {
                seconds += Math.max(0, Math.floor((Date.now() - startMs) / 1000));
            }
        }

        $('#sessionTimerDisplay').text(formatTime(seconds));
    }

    function setStatus() {
        const $badge = $('#taskStatusBadge');

        $badge.removeClass('badge-success badge-warning badge-secondary');

        if (timer.finished) {
            $badge.addClass('badge-secondary').text('FINISHED');
        } else if (timer.running) {
            $badge.addClass('badge-success').text('RUNNING');
        } else if (timer.totalSeconds > 0) {
            $badge.addClass('badge-warning').text('PAUSED');
        } else {
            $badge.addClass('badge-warning').text('READY');
        }
    }

    function updateButtons() {
        $('.timer-action').addClass('d-none');

        if (timer.finished) {
            $('.timer-action').prop('disabled', true);
            return;
        }

        const hasAction = Boolean($('#action_taken').val());
        $('.timer-action').prop('disabled', timer.busy || !hasAction);

        if (timer.running) {
            $('#btnPause, #btnFinish').removeClass('d-none');
        } else if (timer.totalSeconds > 0) {
            $('#btnResume, #btnFinish').removeClass('d-none');
        } else {
            $('#btnStart').removeClass('d-none');
        }
    }

    function updateActionMessage() {
        const action = $('#action_taken').val();
        const label = action === 'For Profreading' ? 'For Proofreading' : action;

        $('#selectedActionLabel').text(label || 'Not selected');

        if (action) {
            $('#actionMessage')
                .removeClass('text-muted')
                .addClass('text-success')
                .text(`Ready to track: ${label}`);
        } else {
            $('#actionMessage')
                .removeClass('text-success')
                .addClass('text-muted')
                .text('Select an action before using your timer.');
        }

        updateButtons();
    }

    function render() {
        displaySeconds();
        setStatus();
        updateButtons();
    }

    function loadCompanionBreakdown() {
        $.ajax({
            url: companionBreakdownUrl,
            type: 'GET',
            dataType: 'json',
            success(response) {
                if (!Array.isArray(response) || response.length === 0) {
                    $('#timeSpentDuration_companion').html(
                        '<tr><td colspan="3" class="text-center text-muted">No companion tracking logs found.</td></tr>'
                    );
                    return;
                }

                const rows = response.map(item => {
                    const isYou = String(item.user_id) === String(currentUserId);

                    return `
                        <tr>
                            <td>
                                ${escapeHtml(item.user_name || 'Unknown User')}
                                ${isYou ? '<small class="text-primary">(You)</small>' : ''}
                            </td>
                            <td>${escapeHtml(item.role || 'Companion')}</td>
                            <td>${escapeHtml(item.time_spent || item.time_spent_milliseconds || '-')}</td>
                        </tr>
                    `;
                }).join('');

                $('#timeSpentDuration_companion').html(rows);
            },
            error(xhr) {
                console.error('Could not load companion time breakdown:', xhr);
                $('#timeSpentDuration_companion').html(
                    '<tr><td colspan="3" class="text-center text-danger">Could not load companion time records.</td></tr>'
                );
            }
        });
    }

    function loadActivityLogs() {
        $.ajax({
            url: activityLogsUrl,
            type: 'GET',
            data: { id: artworkCode },
            dataType: 'json',
            success(logs) {
                logs = Array.isArray(logs) ? logs : [];

                $('#activity-log-count').text(
                    `${logs.length} event${logs.length === 1 ? '' : 's'}`
                );

                if (!logs.length) {
                    $('#activity-logs-container').html(
                        '<p class="text-muted text-center">No activity recorded.</p>'
                    );
                    return;
                }

                const items = logs.map(log => `
                    <div class="post">
                        <div class="user-block">
                            <span class="username">${escapeHtml(log.description)}</span>
                            <span class="description">
                                <i class="far fa-clock"></i>
                                ${escapeHtml(log.date)} ${escapeHtml(log.time)}
                            </span>
                        </div>
                        <p>
                            ${escapeHtml(log.remarks)}
                            <br>
                            <small class="text-muted">By ${escapeHtml(log.actor_name)}</small>
                        </p>
                    </div>
                `).join('');

                $('#activity-logs-container').html(items);
            },
            error(xhr) {
                console.error('Could not load activity logs:', xhr);
                $('#activity-logs-container').html(
                    '<p class="text-danger">Could not load activity logs.</p>'
                );
            }
        });
    }

    function sendTimerAction(action) {
        if (timer.busy || timer.finished) return;

        const actionTaken = $('#action_taken').val();

        if (!actionTaken) {
            Swal.fire({
                icon: 'warning',
                title: 'Action Required',
                text: 'Select an action before using your timer.'
            });
            return;
        }

        timer.busy = true;
        updateButtons();

        $.ajax({
            url: timerUrl,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            data: {
                action: action,
                action_taken: actionTaken
            },
            success(response) {
                timer.running = Boolean(response.is_running);
                timer.totalSeconds = Number(response.total_seconds) || 0;
                timer.startedAt = response.started_at || null;
                timer.lastAction = response.last_action || action;
                timer.finished = response.last_action === 'finish';

                render();
                loadCompanionBreakdown();
                loadActivityLogs();
            },
            error(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Timer Error',
                    text: xhr.responseJSON?.message || 'Unable to process your companion timer.'
                });
            },
            complete() {
                timer.busy = false;
                updateButtons();
            }
        });
    }

    $('#action_taken').on('change', updateActionMessage);

    $('.timer-action').on('click', function () {
        const action = $(this).data('action');

        if (action === 'finish') {
            Swal.fire({
                title: 'Finish your timer?',
                text: 'You will not be able to resume this timer after finishing.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Finish',
                cancelButtonText: 'Cancel'
            }).then(result => {
                if (result.isConfirmed) sendTimerAction('finish');
            });

            return;
        }

        sendTimerAction(action);
    });

    render();
    updateActionMessage();

    clockInterval = setInterval(displaySeconds, 1000);

    loadCompanionBreakdown();
    loadActivityLogs();
});
</script>
@endsection
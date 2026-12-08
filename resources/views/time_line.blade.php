@extends('adminlte::page')

@section('title', 'Artwork Workflow')

@section('content_header')
    <div class="d-flex align-items-center mb-3">
        <div class="page-icon mr-3">
            <i class="fas fa-project-diagram"></i>
        </div>

        <div>
            <h1 class="mb-1">Artwork Workflow</h1>
            <p class="text-muted mb-0">Project details and activity history</p>
        </div>
    </div>
@stop

@section('content')
    @php
        $activityCount = count($activityLogs ?? []);
    @endphp

    <div class="container-fluid px-0">

        {{-- Project details --}}
        <div class="card details-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Project details</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-lg-3 detail-item">
                        <span class="detail-label">Client / Project</span>
                        <strong>{{ $artwork->client_name ?? 'Workflow Routing Progress' }}</strong>
                    </div>

                    <div class="col-md-6 col-lg-3 detail-item">
                        <span class="detail-label">Item description</span>
                        <strong>{{ $artwork->file_info ?? 'N/A' }}</strong>
                    </div>

                    <div class="col-md-6 col-lg-3 detail-item">
                        <span class="detail-label">Item code</span>
                        <strong>{{ $artwork->item_code ?? 'N/A' }}</strong>
                    </div>

                    <div class="col-md-6 col-lg-3 detail-item">
                        <span class="detail-label">RFA reference</span>
                        <strong>{{ $artwork->rfa_reference ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Activity timeline --}}
        <div class="card timeline-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">Activity timeline</h5>
                    <small class="text-muted">Artwork routing and production updates</small>
                </div>

                <span class="activity-count">
                    {{ $activityCount }} {{ $activityCount === 1 ? 'activity' : 'activities' }}
                </span>
            </div>

            <div class="card-body">
                @if($activityCount > 0)
                    <div class="timeline-wrapper">
                        <button
                            type="button"
                            class="timeline-arrow timeline-arrow-left"
                            id="timelineLeft"
                            aria-label="Scroll timeline left">
                            <i class="fas fa-chevron-left"></i>
                        </button>

                        <div class="timeline-scroll" id="timelineScroll">
                            <div class="timeline">

                                {{-- Artwork created --}}
                                <div class="timeline-item">
                                    <div class="timeline-marker marker-start">
                                        <i class="fas fa-flag"></i>
                                    </div>

                                    <div class="timeline-content">
                                        <span class="event-label label-start">START</span>
                                        <h6>Artwork created</h6>
                                        <p class="text-muted mb-0">
                                            The artwork entered the workflow.
                                        </p>

                                        @if($artwork->created_at)
                                            <div class="activity-footer">
                                                <span>
                                                    <i class="far fa-calendar-alt mr-1"></i>
                                                    {{ $artwork->created_at->format('M d, Y · g:i A') }}
                                                </span>
                                                <span>{{ $artwork->created_at->diffForHumans() }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Account Officer routing --}}
                                <div class="timeline-item">
                                    <div class="timeline-marker marker-routing">
                                        <i class="fas fa-user-tie"></i>
                                    </div>

                                    <div class="timeline-content">
                                        <span class="event-label label-routing">INITIAL ROUTING</span>
                                        <h6>Account Officer entry</h6>
                                        <p class="text-muted mb-2">
                                            Artwork entered the production pipeline.
                                        </p>

                                        <div class="detail-box">
                                            <span class="detail-label">Account Officer</span>
                                            <strong>{{ $artwork->ao_name ?? 'Not assigned' }}</strong>
                                        </div>
                                    </div>
                                </div>

                                {{-- Activity entries --}}
                                @foreach($activityLogs as $index => $log)
                                    @php
                                        $eventName = $log->event ?? 'activity';

                                        $eventLabel = 'ACTIVITY';
                                        $eventClass = 'marker-default';
                                        $labelClass = 'label-default';
                                        $eventIcon = 'fa-history';

                                        if (in_array($eventName, ['timer_started', 'status_initialized'])) {
                                            $eventLabel = 'STARTED';
                                            $eventClass = 'marker-start';
                                            $labelClass = 'label-start';
                                            $eventIcon = 'fa-play';
                                        } elseif ($eventName === 'timer_paused') {
                                            $eventLabel = 'PAUSED';
                                            $eventClass = 'marker-paused';
                                            $labelClass = 'label-paused';
                                            $eventIcon = 'fa-pause';
                                        } elseif ($eventName === 'status_changed') {
                                            $eventLabel = 'STATUS CHANGED';
                                            $eventClass = 'marker-status';
                                            $labelClass = 'label-status';
                                            $eventIcon = 'fa-exchange-alt';
                                        } elseif ($eventName === 'sent_back_to_ao') {
                                            $eventLabel = 'RETURNED';
                                            $eventClass = 'marker-returned';
                                            $labelClass = 'label-returned';
                                            $eventIcon = 'fa-reply';
                                        } elseif (str_contains($eventName, 'assigned')) {
                                            $eventLabel = 'ASSIGNED';
                                            $eventClass = 'marker-assigned';
                                            $labelClass = 'label-assigned';
                                            $eventIcon = 'fa-palette';
                                        }

                                        $actorName = $log->user->name ?? 'System Process';
                                        $roleName = $log->user->role->name ?? 'Staff';

                                        $properties = $log->properties ?? [];

                                        if (is_string($properties)) {
                                            $properties = json_decode($properties, true) ?? [];
                                        }

                                        if (!is_array($properties)) {
                                            $properties = [];
                                        }

                                        $assignedBy = data_get($properties, 'assigned_by_name', $actorName);
                                        $artistName = data_get($properties, 'commercial_artist_name')
                                            ?? data_get($properties, 'artist_name');

                                        $isAssignment = str_contains($eventName, 'assigned')
                                            || isset($properties['gd_supervisor_name'])
                                            || isset($properties['assigned_to_role_id'])
                                            || isset($properties['commercial_artist_name'])
                                            || isset($properties['artist_name']);

                                        $timestamp = $log->created_at;
                                    @endphp

                                    <div class="timeline-item">
                                        <div class="timeline-marker {{ $eventClass }}">
                                            <i class="fas {{ $eventIcon }}"></i>
                                        </div>

                                        <div class="timeline-content">
                                            <div class="event-heading">
                                                <span class="event-label {{ $labelClass }}">
                                                    {{ $eventLabel }}
                                                </span>

                                                <span class="step-number">
                                                    #{{ $index + 1 }}
                                                </span>
                                            </div>

                                            <h6>{{ $log->description ?? 'Activity recorded' }}</h6>

                                            {{-- Assignment details --}}
                                            @if($isAssignment)
                                                <div class="detail-box">
                                                    <div class="row">
                                                        <div class="col-sm-6 mb-2 mb-sm-0">
                                                            <span class="detail-label">Assigned by</span>
                                                            <strong>{{ $assignedBy ?: 'Not recorded' }}</strong>
                                                        </div>

                                                        <div class="col-sm-6">
                                                            <span class="detail-label">Commercial artist</span>
                                                            <strong>{{ $artistName ?: 'Pending assignment' }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- Artist note --}}
                                            @if($log->log_type === 'action_taken' && data_get($properties, 'artist_notes'))
                                                <div class="note-box">
                                                    <strong>
                                                        <i class="fas fa-comment-dots mr-1"></i>
                                                        Artist note
                                                    </strong>
                                                    <p class="mb-0">
                                                        {{ data_get($properties, 'artist_notes') }}
                                                    </p>
                                                </div>
                                            @endif

                                            {{-- Time spent --}}
                                            @if(data_get($properties, 'time_spent'))
                                                <div class="detail-box mt-2">
                                                    <span class="detail-label">Time spent</span>
                                                    <strong>{{ data_get($properties, 'time_spent') }}</strong>
                                                </div>
                                            @endif

                                            {{-- Activity date and actor --}}
                                            <div class="activity-footer">
                                                <span>
                                                    <i class="fas fa-user mr-1"></i>
                                                    {{ $actorName }}
                                                    <span class="text-muted">({{ $roleName }})</span>
                                                </span>

                                                @if($timestamp)
                                                    <span title="{{ $timestamp->format('M d, Y g:i A') }}">
                                                        <i class="far fa-clock mr-1"></i>
                                                        {{ $timestamp->format('M d, Y · g:i A') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Current state --}}
                                <div class="timeline-item timeline-last">
                                    <div class="timeline-marker marker-current">
                                        <i class="fas fa-flag-checkered"></i>
                                    </div>

                                    <div class="timeline-content">
                                        <span class="event-label label-current">CURRENT</span>
                                        <h6 class="mb-0">Latest workflow state</h6>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <button
                            type="button"
                            class="timeline-arrow timeline-arrow-right"
                            id="timelineRight"
                            aria-label="Scroll timeline right">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-history"></i>
                        </div>

                        <h6>No workflow activities yet</h6>
                        <p class="text-muted mb-0">
                            Activity will appear here once the artwork is routed or assigned.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .page-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 20px;
        }

        .page-icon + div h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .details-card,
        .timeline-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        }

        .details-card .card-header,
        .timeline-card .card-header {
            padding: 16px 20px;
            background: #fff;
            border-bottom: 1px solid #eef0f3;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            margin-bottom: 12px;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            display: block;
            margin-bottom: 4px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .detail-item strong,
        .detail-box strong {
            color: #1f2937;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .activity-count {
            padding: 5px 10px;
            border-radius: 20px;
            background: #f3f4f6;
            color: #4b5563;
            font-size: 12px;
            font-weight: 600;
        }

        /* Horizontal timeline and scrollbar */
        .timeline-wrapper {
            position: relative;
        }

        .timeline-scroll {
            overflow-x: auto;
            padding: 16px 10px 24px;
            scroll-behavior: smooth;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }

        .timeline-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .timeline-scroll::-webkit-scrollbar-track {
            border-radius: 10px;
            background: #f1f5f9;
        }

        .timeline-scroll::-webkit-scrollbar-thumb {
            border-radius: 10px;
            background: #cbd5e1;
        }

        .timeline {
            display: flex;
            align-items: flex-start;
            width: max-content;
            min-width: 100%;
        }

        .timeline-item {
            position: relative;
            display: flex;
            flex: 0 0 300px;
            flex-direction: column;
            align-items: center;
            padding: 0 14px;
        }

        /* Connector line between timeline markers */
        .timeline-item:not(.timeline-last)::after {
            position: absolute;
            top: 17px;
            left: calc(50% + 18px);
            width: calc(100% - 36px);
            height: 2px;
            background: #dbe2ea;
            content: "";
        }

        .timeline-marker {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 3px solid #fff;
            border-radius: 50%;
            background: #eef2ff;
            color: #4f46e5;
            box-shadow: 0 0 0 1px #e5e7eb;
            font-size: 13px;
        }

        .timeline-content {
            width: 100%;
            min-height: 150px;
            margin-top: 14px;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }

        .timeline-content h6 {
            margin: 10px 0 6px;
            color: #1f2937;
            font-size: 15px;
            font-weight: 700;
        }

        .event-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .event-label {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .step-number {
            color: #9ca3af;
            font-size: 12px;
        }

        .marker-start,
        .label-start {
            background: #ecfdf5;
            color: #047857;
        }

        .marker-routing,
        .label-routing,
        .marker-status,
        .label-status {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .marker-paused,
        .label-paused {
            background: #fffbeb;
            color: #b45309;
        }

        .marker-returned,
        .label-returned {
            background: #fff1f2;
            color: #be123c;
        }

        .marker-assigned,
        .label-assigned {
            background: #faf5ff;
            color: #7e22ce;
        }

        .marker-default,
        .label-default {
            background: #f3f4f6;
            color: #4b5563;
        }

        .marker-current,
        .label-current {
            background: #eef2ff;
            color: #4f46e5;
        }

        .detail-box {
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #f9fafb;
        }

        .note-box {
            margin-top: 10px;
            padding: 10px 12px;
            border-left: 3px solid #06b6d4;
            border-radius: 4px;
            background: #f0f9ff;
            color: #374151;
            font-size: 13px;
        }

        .note-box strong {
            display: block;
            margin-bottom: 4px;
            color: #0e7490;
        }

        .activity-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid #f0f0f0;
            color: #6b7280;
            font-size: 12px;
        }

        .timeline-last {
            flex-basis: 220px;
        }

        /* Scroll arrows */
        .timeline-arrow {
            position: absolute;
            top: 110px;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 1px solid #e5e7eb;
            border-radius: 50%;
            background: #fff;
            color: #374151;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
            cursor: pointer;
        }

        .timeline-arrow:hover {
            background: #f3f4f6;
        }

        .timeline-arrow-left {
            left: 4px;
        }

        .timeline-arrow-right {
            right: 4px;
        }

        .empty-state {
            padding: 48px 16px;
            text-align: center;
        }

        .empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: #f3f4f6;
            color: #6b7280;
            font-size: 22px;
        }

        .empty-state h6 {
            color: #1f2937;
            font-weight: 700;
        }

        @media (max-width: 576px) {
            .timeline-item {
                flex-basis: 270px;
            }

            .timeline-arrow {
                top: 100px;
            }
        }
    </style>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const timeline = document.getElementById('timelineScroll');
            const leftButton = document.getElementById('timelineLeft');
            const rightButton = document.getElementById('timelineRight');

            if (!timeline || !leftButton || !rightButton) {
                return;
            }

            leftButton.addEventListener('click', function () {
                timeline.scrollBy({
                    left: -320,
                    behavior: 'smooth'
                });
            });

            rightButton.addEventListener('click', function () {
                timeline.scrollBy({
                    left: 320,
                    behavior: 'smooth'
                });
            });
        });
    </script>
@stop
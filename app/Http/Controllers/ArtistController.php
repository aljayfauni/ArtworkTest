<?php

namespace App\Http\Controllers;

use App\Models\AoModel;
use App\Models\CommercialArtist;
use App\Models\Companion;
use App\Models\CompanionTimeLog;
use App\Models\FileVerification;
use App\Models\TimeLog;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArtistController extends Controller
{
    //
    public function gdArtistPage(){
    
     // Use leftJoin so the artwork is still found even if no artist is assigned yet
        // $myArtwork = AoModel::where('ao_file_links.item_code', $id)
        // ->leftJoin('commercial_artist', 'commercial_artist.item_code', '=', 'ao_file_links.item_code')
        // ->leftJoin('users', 'users.emp_id', '=', 'commercial_artist.user_id')
        // ->select(
        //     'ao_file_links.*', 
        //     'users.name as artist_name', 
        //     'users.email as artist_email', 
        //     'users.emp_id as artist_emp_id',
        //     'users.role_id as artist_role_id'
        // )
        // ->first();


        $myArtwork = CommercialArtist::leftJoin('ao_file_links', 'ao_file_links.item_code', '=', 'commercial_artist.item_code')
            ->leftJoin('users', 'users.emp_id', '=', 'commercial_artist.user_id')
            ->select(
                'commercial_artist.*', // It is highly recommended to select the main table columns too
                'ao_file_links.*',
                'users.name as artist_name',
                'users.email as artist_email',
                'users.emp_id as artist_emp_id',
                'users.role_id as artist_role_id'
            )
            ->get();
          
          return view('gd.commercial_artist', [
            'artwork' => $myArtwork,
        ]);

    }

    public function getAllMyArtworkList()
{
    try {
        // Fetch AoModel records via your helper function
        // $fileRecieved = geFileRecievedLinkById() 
        //     ->orderBy('created_at', 'desc')
        //     ->get();

        $myArtwork = CommercialArtist::leftJoin('ao_file_links', 'ao_file_links.item_code', '=', 'commercial_artist.item_code')
            ->leftJoin('users', 'users.emp_id', '=', 'commercial_artist.user_id')
            ->where('commercial_artist.user_id',Auth::user()->emp_id)
            ->where('users.role_id',4)
            ->where('commercial_artist.status','!=','Reassigned')
            ->select(
                'commercial_artist.*', // It is highly recommended to select the main table columns too
                // 'ao_file_links.*',
                'ao_file_links.file_link',
                'ao_file_links.item_code',
                'ao_file_links.ao_name',
                'ao_file_links.file_info',
                'ao_file_links.client_name',
                'ao_file_links.status',
                'ao_file_links.rfa_reference',
                'users.name as artist_name',
                'users.email as artist_email',
                'users.emp_id as artist_emp_id',
                'users.role_id as artist_role_id'
            )
            // ->where('users.emp_id','commercial_artist.user_id')
            
            ->get();
        
            return datatables()->of($myArtwork)
           
                ->addColumn('item_code', function($data) {
                    return strtoupper($data->item_code);
                })
                ->addColumn('client_name', function($data) {
                    return strtoupper($data->client_name);
                })
                ->addColumn('ao_name', function($data) {
                    return $data->ao_name;
                })  
                ->addColumn('file_link', function($data) {
                    return $data->file_link;
                })    
                ->addColumn('item_description', function($data) {
                    return $data->file_info;
                })   
                ->addColumn('status', function($data) {
                    return strtoupper($data->status);
                })   

                 ->addColumn('rfa_reference', function($data) {
                    return strtoupper($data->rfa_reference);
                })   

             ->addColumn('artwork_details', function($data) {
                return strtoupper($data->rfa_reference); //show action button using rfa_reference number
                })
                // ->addColumn('created_at', function($data) {
                //     return strtoupper($data->created_at);
                // })
                ->make(true);
        } catch(Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

        public function getAllMyArtworkCompanion()
{
    try {
        // Fetch AoModel records via your helper function
        // $fileRecieved = geFileRecievedLinkById() 
        //     ->orderBy('created_at', 'desc')
        //     ->get();

      $companionArtwork = CommercialArtist::join('companion', 'companion.item_code', '=', 'commercial_artist.item_code')
    ->leftJoin('ao_file_links', 'ao_file_links.item_code', '=', 'commercial_artist.item_code')
    ->leftJoin('users as lead_artist', 'lead_artist.emp_id', '=', 'commercial_artist.user_id')
    ->where('companion.user_id', Auth::user()->emp_id)
    // ->where('companion.status', '!=', 'Reassigned') // optional: remove if you want all statuses
    // ->where('commercial_artist.status', '!=', 'Reassigned')
    ->select(
        'commercial_artist.*',
        'ao_file_links.file_link',
        'ao_file_links.item_code as ao_item_code',
        'ao_file_links.ao_name',
        'ao_file_links.file_info',
        'ao_file_links.client_name',
        'ao_file_links.status as ao_status',
        'lead_artist.name as lead_artist_name',
        'lead_artist.email as lead_artist_email',
        'lead_artist.emp_id as lead_artist_emp_id',
        'companion.id as companion_id',
        'companion.item_code as companion_item_code',
        'companion.rfa_reference as companion_rfa_reference',
        'companion.user_id as companion_user_id',
        'companion.status as companion_status',
        'companion.added_by as companion_added_by'
    )
            // ->where('users.emp_id','commercial_artist.user_id')
            
            ->get();
        
            return datatables()->of($companionArtwork)
           
                ->addColumn('item_code', function($data) {
                    return strtoupper($data->item_code);
                })
               
                ->addColumn('client_name', function($data) {
                    return strtoupper($data->client_name);
                })
                 ->addColumn('rfa_reference', function($data) {
                    return strtoupper($data->rfa_reference);
                })
                ->addColumn('ao_name', function($data) {
                    return $data->ao_name;
                })  
                ->addColumn('file_link', function($data) {
                    return $data->file_link;
                })    
                ->addColumn('item_description', function($data) {
                    return $data->file_info;
                })   
                ->addColumn('status', function($data) {
                    return strtoupper($data->status);
                })   
                // ->addColumn('created_at', function($data) {
                //     return strtoupper($data->created_at);
                // })
                ->make(true);
        } catch(Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function getAllArtist()
    {
        $artistLists = User::where('role_id', 4)->get();

        return view('partials.modal.gd.assign_to_artist', compact('artistLists'));
    }

//     public function getViewArtworkById($id = null)
//     {
//     // 1. Check if the ID parameter is missing or null
//     if (empty($id)) {
//         return redirect()->back()->with('error', 'Invalid artwork ID provided.');
//     }

//     // Use leftJoin so the artwork is still found even if no artist is assigned yet
//     $artwork = AoModel::where('ao_file_links.item_code', $id)
//         ->leftJoin('commercial_artist', 'commercial_artist.item_code', '=', 'ao_file_links.item_code')
//         ->leftJoin('users', 'users.emp_id', '=', 'commercial_artist.user_id')
//         ->select(
//             'ao_file_links.*', 
//             'users.name as artist_name', 
//             'users.email as artist_email', 
//             'users.emp_id as artist_emp_id',
//             'users.role_id as artist_role_id'
//         )
//         ->first();

//     // 2. Check if the artwork itself does not exist
//     if (!$artwork) {
//         return redirect()->back()->with('error', 'Artwork not found.');
//     }

//     // 3. Check if the artwork exists but has no artist assigned yet
//     if (empty($artwork->artist_emp_id)) {
//         return redirect()->back()->with('error', 'No artist assigned to this artwork yet!');
//     }

//     return view('gd.commercial_view', [
//         'artwork' => $artwork,
//     ]);
// }

public function getViewArtworkById($id = null)
{
    // 1. Check if the ID parameter is missing or null
    if (empty($id)) {
        return redirect()->back()->with('error', 'Invalid artwork ID provided.');
    }

    // Join ONLY the currently active artist row (unassigned_at IS NULL)
    $artwork = AoModel::where('ao_file_links.item_code', $id)
        ->leftJoin('commercial_artist', function ($join) {
            $join->on('commercial_artist.item_code', '=', 'ao_file_links.item_code')
                 ->whereNull('commercial_artist.unassigned_at');
        })
        ->leftJoin('users', 'users.emp_id', '=', 'commercial_artist.user_id')
        ->select(
            'ao_file_links.*',
            'commercial_artist.assigned_at',
            'commercial_artist.status as assignment_status',
            'users.name as artist_name',
            'users.email as artist_email',
            'users.emp_id as artist_emp_id',
            'users.role_id as artist_role_id'
        )
        ->orderBy('commercial_artist.id', 'desc')
        ->first();

    // 2. Check if the artwork itself does not exist
    if (!$artwork) {
        return redirect()->back()->with('error', 'Artwork not found.');
    }

    // 3. Check if the artwork exists but has no artist assigned yet
    if (empty($artwork->artist_emp_id)) {
        return redirect()->back()->with('error', 'No artist assigned to this artwork yet!');
    }

    return view('gd.commercial_view', [
        'artwork' => $artwork,
    ]);
}
public function getViewArtworkByIdCompanion(string $id)
{
    $artwork = AoModel::where('item_code', $id)
        ->orWhere('rfa_reference', $id)
        ->firstOrFail();

    $user = auth()->user();

    // Confirm the current user is an assigned companion.
    // Adjust this condition if Companion.user_id stores emp_id instead of users.id.
    $isCompanion = Companion::where('rfa_reference', $artwork->rfa_reference)
        ->where('user_id', $user->emp_id)
        ->exists();
    

    abort_unless($isCompanion, 403, 'You are not assigned as a companion to this artwork.');

    $logs = CompanionTimeLog::where('artwork_id', $artwork->id)
        ->where('user_id', $user->id)
        ->orderBy('recorded_at')
        ->orderBy('id')
        ->get();

    $totalSeconds = 0;
    $activeStart = null;

    foreach ($logs as $log) {
        if (in_array($log->action, ['start', 'resume'], true)) {
            // Close a previous open interval defensively.
            if ($activeStart) {
                $totalSeconds += max(0, $activeStart->diffInSeconds($log->recorded_at, false));
            }

            $activeStart = $log->recorded_at;
        } elseif (in_array($log->action, ['pause', 'finish'], true) && $activeStart) {
            $totalSeconds += max(0, $activeStart->diffInSeconds($log->recorded_at, false));
            $activeStart = null;
        }
    }

    $latestLog = $logs->last();
    $isRunning = $activeStart !== null;
    $isFinished = $latestLog?->action === 'finish';

    // This is this companion's action, not the artist's action.
    $lastActionTaken = $latestLog?->action_taken ?? '';

    return view('gd.commercial_companion_view', compact(
        'artwork',
        'logs',
        'totalSeconds',
        'activeStart',
        'isRunning',
        'isFinished',
        'lastActionTaken'
    ));
}


public function toggleCompanionTimer(Request $request, string $item_code)
{
    $validated = $request->validate([
        'action' => 'required|in:start,pause,resume,finish',
        'action_taken' => 'nullable|string|max:255',
    ]);

    $user = $request->user();

    $result = DB::transaction(function () use ($validated, $item_code, $user) {
        $artwork = AoModel::where('item_code', $item_code)
            ->lockForUpdate()
            ->firstOrFail();

        $isCompanion = Companion::where('item_code', $artwork->item_code)
            ->where('user_id', $user->emp_id)
            ->exists();

        if (!$isCompanion) {
            return ['error' => 'You are not assigned as a companion to this artwork.', 'code' => 403];
        }

        $latestLog = CompanionTimeLog::where('artwork_id', $artwork->id)
            ->where('user_id', $user->id)
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();

        $currentlyRunning = $latestLog
            && in_array($latestLog->action, ['start', 'resume'], true);

        $action = $validated['action'];

        if ($latestLog?->action === 'finish') {
            return ['error' => 'Your companion timer is already finished.'];
        }

        if (in_array($action, ['start', 'resume'], true) && $currentlyRunning) {
            return ['error' => 'Your companion timer is already running.'];
        }

        // if (in_array($action, ['pause', 'finish'], true) && !$currentlyRunning) {
        //     return ['error' => 'Your companion timer is not running.'];
        // }
         if (in_array($action, ['pause'], true) && !$currentlyRunning) {
            return ['error' => 'Your companion timer is not running.'];
        }

        if (
            in_array($action, ['start', 'resume'], true)
            && $artwork->isCompanyOffTime()
        ) {
            return [
                'error' => 'Tracking is locked outside operational hours.',
                'code' => 403,
            ];
        }

        $now = Carbon::now();

        // Do not inherit action_taken from artist or another companion.
        $actionTaken = $validated['action_taken']
            ?? $latestLog?->action_taken
            ?? 'Re-touching';

        CompanionTimeLog::create([
            'artwork_id' => $artwork->id,
            'item_code' => $artwork->item_code,
            'user_id' => $user->id,
            'action' => $action,
            'action_taken' => $actionTaken,
            'recorded_at' => $now,
            'rfa_reference' => $artwork->rfa_reference,
        ]);

        // Deliberately do not change AoModel status/is_running,
        // artist timer logs, or the artist's action_taken field.

        return ['success' => true];
    });

    if (isset($result['error'])) {
        return response()->json([
            'status' => 'error',
            'message' => $result['error'],
        ], $result['code'] ?? 409);
    }

    return $this->companionTimerStatus($item_code);
}

public function companionTimerStatus(string $item_code)
{
    $artwork = AoModel::where('item_code', $item_code)->firstOrFail();
    $user = auth()->user();

    $logs = CompanionTimeLog::where('artwork_id', $artwork->id)
        ->where('user_id', $user->id)
        ->orderBy('recorded_at')
        ->orderBy('id')
        ->get();

    $latestLog = $logs->last();
    $activeStart = null;
    $totalSeconds = 0;

    foreach ($logs as $log) {
        if (in_array($log->action, ['start', 'resume'], true)) {
            if ($activeStart) {
                $totalSeconds += max(0, $activeStart->diffInSeconds($log->recorded_at, false));
            }

            $activeStart = $log->recorded_at;
        } elseif (in_array($log->action, ['pause', 'finish'], true) && $activeStart) {
            $totalSeconds += max(0, $activeStart->diffInSeconds($log->recorded_at, false));
            $activeStart = null;
        }
    }

    $isRunning = $activeStart !== null;

    if ($isRunning) {
        $totalSeconds += max(0, $activeStart->diffInSeconds(now(), false));
    }

    return response()->json([
        'status' => 'success',
        'item_code' => $artwork->item_code,
        'is_running' => $isRunning,
        'last_action' => $latestLog?->action,
        'started_at' => $isRunning ? $activeStart?->toIso8601String() : null,
        'total_seconds' => $totalSeconds,
    ]);
}
// public function getShareTimeDuration(Request $request)
// {
//     $artwork_id = $request->id;

//     $userTimeConsumption = TimeLog::query()
//         ->select('sub.user_id', 'users.name as user_name', 'users.role_id as role') 
//         // 🟢 Return raw cumulative milliseconds
//         ->selectRaw("
//             SUM(
//                 CASE WHEN action IN ('start', 'resume') THEN DATEDIFF_BIG(ms, recorded_at, next_recorded_at) ELSE 0 END
//             ) as time_spent_milliseconds
//         ")
//         ->selectRaw("
//             ROUND(
//                 (CAST(SUM(CASE WHEN action IN ('start', 'resume') THEN DATEDIFF_BIG(ms, recorded_at, next_recorded_at) ELSE 0 END) AS FLOAT) / 
//                 NULLIF(SUM(SUM(CASE WHEN action IN ('start', 'resume') THEN DATEDIFF_BIG(ms, recorded_at, next_recorded_at) ELSE 0 END)) OVER(), 0)) * 100, 
//                 2
//             ) as duration_share_percentage
//         ")
//         ->fromSub(function ($query) use ($artwork_id) {
//             $query->from((new TimeLog)->getTable())
//                 ->select('user_id', 'action', 'recorded_at', 'ao_file_link_id')
//                 ->selectRaw("LEAD(recorded_at) OVER (PARTITION BY ao_file_link_id ORDER BY recorded_at) as next_recorded_at")
//                 ->where('item_code', $artwork_id);
//         }, 'sub')
//         ->leftJoin('users', 'sub.user_id', '=', 'users.id') 
//         ->groupBy('sub.user_id', 'users.name', 'users.role_id')
//         ->get();

//     return response()->json($userTimeConsumption);
// }


public function getShareTimeDuration(Request $request)
{
    $artwork_id = $request->id;
    $timeLogTable = (new TimeLog)->getTable();

    // 1. Collect distinct users.id across time_logs, commercial_artist, and companion
    $participantIds = DB::query()
        ->fromSub(function ($query) use ($artwork_id, $timeLogTable) {
            // Users from time_logs (already stores users.id)
            $query->from($timeLogTable)
                ->select('user_id as uid')
                ->where('item_code', $artwork_id)
                ->whereNotNull('user_id')
                // Main artists (convert emp_id -> users.id)
                ->union(
                    DB::table('commercial_artist')
                        ->join('users', 'users.emp_id', '=', 'commercial_artist.user_id')
                        ->select('users.id as uid')
                        ->where('commercial_artist.item_code', $artwork_id)
                );
                // Companions (convert emp_id -> users.id)
                // ->union(
                //     DB::table('companion')
                //         ->join('users', 'users.emp_id', '=', 'companion.user_id')
                //         ->select('users.id as uid')
                //         ->where('companion.item_code', $artwork_id)
                // );
        }, 'u')
        ->distinct()
        ->pluck('uid');

    // 2. Query users once by primary key and join their time logs
    $userTimeConsumption = DB::table('users')
        ->whereIn('users.id', $participantIds)
        ->leftJoinSub(function ($query) use ($artwork_id, $timeLogTable) {
            $query->from($timeLogTable)
                ->select('user_id', 'action', 'recorded_at')
                ->selectRaw("LEAD(recorded_at) OVER (PARTITION BY ao_file_link_id ORDER BY recorded_at) as next_recorded_at")
                ->where('item_code', $artwork_id);
        }, 'sub', 'sub.user_id', '=', 'users.id')
        ->select(
            'users.id as user_id',
            'users.name as user_name',
            'users.role_id as role'
        )
        ->selectRaw("
            COALESCE(SUM(
                CASE 
                    WHEN sub.action IN ('start', 'resume') 
                    THEN DATEDIFF_BIG(ms, sub.recorded_at, COALESCE(sub.next_recorded_at, GETDATE())) 
                    ELSE 0 
                END
            ), 0) as time_spent_milliseconds
        ")
        ->selectRaw("
            COALESCE(ROUND(
                (CAST(SUM(
                    CASE 
                        WHEN sub.action IN ('start', 'resume') 
                        THEN DATEDIFF_BIG(ms, sub.recorded_at, COALESCE(sub.next_recorded_at, GETDATE())) 
                        ELSE 0 
                    END
                ) AS FLOAT) / 
                NULLIF(SUM(SUM(
                    CASE 
                        WHEN sub.action IN ('start', 'resume') 
                        THEN DATEDIFF_BIG(ms, sub.recorded_at, COALESCE(sub.next_recorded_at, GETDATE())) 
                        ELSE 0 
                    END
                )) OVER(), 0)) * 100, 
                2
            ), 0) as duration_share_percentage
        ")
        ->groupBy('users.id', 'users.name', 'users.role_id')
        ->get();

    return response()->json($userTimeConsumption);
}

public function getShareTimeDurationCompanion(Request $request, $id)
{
    $timeLogTable = (new CompanionTimeLog())->getTable();

    // 1. Get companion user IDs
    $companionUserIds = DB::table('companion')
        ->join('users', 'users.emp_id', '=', 'companion.user_id')
        ->where('companion.item_code', $id)
        ->pluck('users.id');

    if ($companionUserIds->isEmpty()) {
        return response()->json([]);
    }

    // 2. Pre-aggregate time per user (with proper 'join' binding)
    $userTimesSub = DB::table(DB::raw("(
        SELECT 
            user_id,
            CASE 
                WHEN action IN ('start', 'resume') 
                THEN DATEDIFF_BIG(ms, recorded_at, COALESCE(next_recorded_at, GETDATE()))
                ELSE 0 
            END AS duration_ms
        FROM (
            SELECT 
                user_id,
                action, 
                recorded_at,
                LEAD(recorded_at) OVER (PARTITION BY artwork_id ORDER BY recorded_at) AS next_recorded_at
            FROM {$timeLogTable}
            WHERE item_code = ?
        ) raw_logs
    ) calc"))
    ->select('user_id', DB::raw('SUM(duration_ms) as total_user_ms'))
    ->groupBy('user_id')
    ->setBindings([$id], 'from');

    // 3. Calculate grand total across ALL participants
    $grandTotalRow = DB::selectOne("
        SELECT COALESCE(SUM(
            CASE 
                WHEN action IN ('start', 'resume') 
                THEN DATEDIFF_BIG(ms, recorded_at, COALESCE(next_recorded_at, GETDATE()))
                ELSE 0 
            END
        ), 0) AS total_ms
        FROM (
            SELECT action, recorded_at,
                   LEAD(recorded_at) OVER (PARTITION BY artwork_id ORDER BY recorded_at) AS next_recorded_at
            FROM {$timeLogTable}
            WHERE item_code = ?
        ) sub
    ", [$id]);

    $grandTotalMs = (float) ($grandTotalRow->total_ms ?? 0);

    // 4. Join pre-aggregated user totals to companions
    $companions = DB::table('users')
        ->whereIn('users.id', $companionUserIds)
        ->leftJoinSub($userTimesSub, 'ut', 'ut.user_id', '=', 'users.id')
        ->select(
            'users.id as user_id',
            'users.name as user_name',
            'users.role_id as role',
            DB::raw('COALESCE(ut.total_user_ms, 0) as time_spent_milliseconds')
        )
        ->get()
        ->map(function ($row) use ($grandTotalMs) {
            $ms = (float) $row->time_spent_milliseconds;
            $row->duration_share_percentage = $grandTotalMs > 0
                ? round(($ms / $grandTotalMs) * 100, 2)
                : 0;
            return $row;
        });

    return response()->json($companions);
} 



// getTotalHoursSpent time spent
public function getTotalHoursSpentByArtist_Companion(Request $request, $id = null)
{
    // Get the item/artwork ID from the route or request
    $artworkId = $id ?? $request->item_code;




    // Get table names from the models
    $mainTable = (new TimeLog)->getTable();
    $companionTable = (new CompanionTimeLog)->getTable();

    // Calculate milliseconds from main time logs
    $mainLogs = DB::table($mainTable)
        ->select(
            'action',
            'recorded_at',
            DB::raw('LEAD(recorded_at) OVER (PARTITION BY ao_file_link_id ORDER BY recorded_at) AS next_recorded_at')
        )
        ->where('item_code', $artworkId)
        ->get();

    $mainMs = $this->sumMilliseconds($mainLogs);

    // Calculate milliseconds from companion time logs
    $companionLogs = DB::table($companionTable)
        ->select(
            'action',
            'recorded_at',
            DB::raw('LEAD(recorded_at) OVER (PARTITION BY artwork_id ORDER BY recorded_at) AS next_recorded_at')
        )
        ->where('item_code', $artworkId)
        ->get();

    $companionMs = $this->sumMilliseconds($companionLogs);

    // Combine both millisecond totals and convert to hours
    $artistMs = $mainMs + $companionMs;
      $totalMs = $mainMs + $companionMs;
    $totalHours = round($totalMs / 3600000, 2);

    // return response()->json([
    //     'item_code' => $artworkId,
    //     'total_milliseconds' => $totalMs,
    //     'total_hours' => $totalHours,
    // ]);
    return response()->json([
    'item_code' => $artworkId,
    'artist' => [
        'milliseconds' => $artistMs,
        'hours' => round($artistMs / 3600000, 2),
        'formatted' => $this->formatMillisecondsToHms($artistMs),
    ],
    'companion' => [
        'milliseconds' => $companionMs,
        'hours' => round($companionMs / 3600000, 2),
        'formatted' => $this->formatMillisecondsToHms($companionMs),
    ],
    'total_milliseconds' => $totalMs,
    'total_hours' => round($totalMs / 3600000, 2),
    'total_formatted' => $this->formatMillisecondsToHms($totalMs),
]);
}

private function formatMillisecondsToHms(float $milliseconds): string
{
    $totalSeconds = (int) floor(max(0, $milliseconds) / 1000);

    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);
    $seconds = $totalSeconds % 60;

    return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
}
private function sumMilliseconds($logs): float
{
    $totalMs = 0;
    $now = now();

    foreach ($logs as $log) {
        // Only count active work sessions
        if (!in_array($log->action, ['start', 'resume'])) {
            continue;
        }

        // Use the next log's time if available, otherwise use current time
        $endTime = $log->next_recorded_at
            ? \Carbon\Carbon::parse($log->next_recorded_at)
            : $now;

        $startTime = \Carbon\Carbon::parse($log->recorded_at);

        // Add difference in milliseconds
        $totalMs += $startTime->diffInMilliseconds($endTime, false);
    }

    return (float) max(0, $totalMs);
}


// public function toggleTimer(Request $request, $item_code)
// {
    
//     // $artwork = AoModel::where('item_code', $item_code)->firstOrFail();
    
//     $artwork = AoModel::query()
//         ->select([
//             'ao_file_links.id',        // Only select columns you actually need
//             'ao_file_links.item_code', // instead of ao_file_links.*
       
//             'commercial_artist.user_id as artist_emp_id'
//         ])
//         ->leftJoin('commercial_artist', 'commercial_artist.item_code', '=', 'ao_file_links.item_code')
//         ->where('ao_file_links.item_code', $item_code) 
//         ->first();


//     $action = $request->input('action'); 
//     $now = Carbon::now();

//     // 💡 BLOCK ATTEMPTS OUTSIDE WORKING HOURS
//     if (in_array($action, ['start', 'resume']) && $artwork->isCompanyOffTime()) {
//         return response()->json([
//             'status' => 'error',
//             'message' => 'Tracking is locked. Operational hours are Monday to Friday, 8:00 AM - 6:00 PM.'
//         ], 403);
//     }

//     // Handle incoming actions normally...
//     TimeLog::create([
//         'ao_file_link_id' => $artwork->id,
//         'item_code' => $artwork->item_code, 
        
//         // 💡 FIX: Change from emp_id to the actual primary key id column to satisfy the foreign key constraint
//         'user_id' => $artwork->artist_emp_id, 
        
//         'action' => $action,
//         'recorded_at' => $now,
//     ]);

//     $isRunning = in_array($action, ['start', 'resume']);

//     return response()->json([
//         'status' => 'success',
//         'is_running' => $isRunning, 
//         'started_at' => $isRunning ? $now->toIso8601String() : null,
//         'total_seconds' => $artwork->total_seconds 
//     ]);
// }

// public function toggleTimer(Request $request, $item_code)
// {
//     $artwork = AoModel::where('item_code', $item_code)->firstOrFail();

//     $action = $request->input('action');
//     $now = Carbon::now();

//     // Block attempts outside working hours
//     if (in_array($action, ['start', 'resume']) && $artwork->isCompanyOffTime()) {
//         return response()->json([
//             'status'  => 'error',
//             'message' => 'Tracking is locked. Operational hours are Monday to Friday, 8:00 AM - 6:00 PM.'
//         ], 403);
//     }

//     $logUserId = auth()->id();

//     if (!$logUserId) {
//         return response()->json([
//             'status'  => 'error',
//             'message' => 'User is not authenticated.'
//         ], 422);
//     }

//     TimeLog::create([
//         'ao_file_link_id' => $artwork->id,
//         'item_code'       => $artwork->item_code,
//         'user_id'         => $logUserId, // Always logs the actual logged-in user (e.g., Vegeta)
//         'action'          => $action,
//         'recorded_at'     => $now,
//     ]);

//     $isRunning = in_array($action, ['start', 'resume']);

//     return response()->json([
//         'status'        => 'success',
//         'is_running'    => $isRunning,
//         'started_at'    => $isRunning ? $now->toIso8601String() : null,
//         'total_seconds' => $artwork->total_seconds,
//     ]);
// }

// app/Http/Controllers/ArtistController.php

// public function toggleTimer(Request $request, $item_code)
// {
// //    dd('test');
//     $artwork = AoModel::where('item_code', $item_code)->firstOrFail();

//     $action = $request->input('action'); // 'start', 'pause', 'resume', 'finish'
//     $actionTaken = $request->input('action_taken')
//         ?? $artwork->timeLogs()->latest('recorded_at')->value('action_taken');// 'Re-touching', 'Revision', 'Redesign', 'For Profreading'
  
//         $now = Carbon::now();

//     // Block attempts outside working hours
//     if (in_array($action, ['start', 'resume']) && $artwork->isCompanyOffTime()) {
//         return response()->json([
//             'status'  => 'error',
//             'message' => 'Tracking is locked. Operational hours are Monday to Friday, 8:00 AM - 6:00 PM.'
//         ], 403);
//     }

//     $logUserId = auth()->id();
//     $userName  = auth()->user()?->name ?? 'Artist';

//     if (!$logUserId) {
//         return response()->json([
//             'status'  => 'error',
//             'message' => 'User is not authenticated.'
//         ], 422);
//     }

//     // 1. Create TimeLog (existing logic)
//     TimeLog::create([
//         'ao_file_link_id' => $artwork->id,
//         'item_code'       => $artwork->item_code,
//         'user_id'         => $logUserId,
//         'action'          => $action,
//         'action_taken'    => $actionTaken,
//         'recorded_at'     => $now,
//     ]);

//     // 2. Create ActivityLog entry so it appears in the Artwork timeline
//     $actionLabels = [
//         'start'  => "{$userName} started working on item [{$item_code}].",
//         'pause'  => "{$userName} paused the timer.",
//         'resume' => "{$userName} resumed working on item [{$item_code}].",
//         'finish' => "{$userName} finished the task.",
//     ];

//     $artwork->activityLogs()->create([
//         'user_id'     => $logUserId,
//         'log_type'    => 'history',
//         'event'       => "timer_{$action}",
//         'description' => $actionLabels[$action] ?? "{$userName} triggered {$action}.",
//         'properties'  => [
//             'item_code'   => $item_code,
//             'action'      => $action,
//             'recorded_at' => $now->toDateTimeString(),
//         ],
//     ]);

//     $isRunning = in_array($action, ['start', 'resume']);

//     return response()->json([
//         'status'        => 'success',
//         'is_running'    => $isRunning,
//         'started_at'    => $isRunning ? $now->toIso8601String() : null,
//         'total_seconds' => $artwork->total_seconds,
//     ]);
// }

 public function toggleTimer(Request $request, string $item_code)
    {
     
        $validated = $request->validate([
            'action'       => 'required|in:start,pause,resume,finish',
            'action_taken' => 'nullable|string|max:255',
        ]);

        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User is not authenticated.',
            ], 401);
        }

        $result = DB::transaction(function () use ($validated, $item_code, $user) {
            $artwork = AoModel::where('item_code', $item_code)
                ->lockForUpdate()
                ->firstOrFail();

            $latestLog = TimeLog::where('ao_file_link_id', $artwork->id)
                ->orderByDesc('recorded_at')
                ->orderByDesc('id')
                ->first();

            $currentlyRunning = $latestLog
                && in_array($latestLog->action, ['start', 'resume'], true);

            $action = $validated['action'];
            $actionTaken = $validated['action_taken'];

            if (in_array($action, ['start', 'resume'], true) && $currentlyRunning) {
                return ['error' => 'The shared timer is already running.'];
            }

            if (in_array($action, ['pause', 'finish'], true) && !$currentlyRunning) {
                return ['error' => 'The shared timer is not running.'];
            }

            if (
                in_array($action, ['start', 'resume'], true)
                && $artwork->isCompanyOffTime()
            ) {
                return ['error' => 'Tracking is locked. Operational hours are Monday to Friday, 8:00 AM - 6:00 PM.', 'code' => 403];
            }

            $now = Carbon::now();

            $actionTaken = $validated['action_taken']
                ?? $latestLog?->action_taken
                ?? 'Re-touching';

                 $AoModel = AoModel::where('item_code', $item_code);
                    $AoModel->update([
                        'status' => $action,
                        'action_taken' => $actionTaken
                    ]);

                    if ($action !== 'start' && $action !== 'resume') {
                        AoModel::where('item_code', $item_code)->update([
                            'is_running' => 0
                        ]);
                    } else {
                        AoModel::where('item_code', $item_code)->update([
                            'is_running' => 1
                        ]);
                    }

                FileVerification::where('item_code', $item_code)
      
            ->update(['status' =>$action ]);

            $getRef =    AoModel::select('rfa_reference','id')->where('item_code',$item_code)->first();
         
             CommercialArtist::where('item_code', $item_code)
          
            ->update(['action_status' =>$action,
                        'action_taken'=>$actionTaken,
                        'rfa_reference'=>$getRef->rfa_reference,
                        'artwork_id'=>$getRef->id]);
            
            TimeLog::create([
                'ao_file_link_id' => $artwork->id,
                'item_code'       => $artwork->item_code,
                'user_id'         => $user->id,
                'action'          => $action,
                'action_taken'    => $actionTaken,
                'recorded_at'     => $now,
            ]);

            $labels = [
                'start'  => "{$user->name} started working on item [{$item_code}].",
                'pause'  => "{$user->name} paused the timer.",
                'resume' => "{$user->name} resumed working on item [{$item_code}].",
                'finish' => "{$user->name} finished the task.",
            ];

            $artwork->activityLogs()->create([
                'user_id'     => $user->id,
                'log_type'    => 'history',
                'event'       => "timer_{$action}",
                'description' => $labels[$action],
                'properties'  => [
                    'item_code'   => $item_code,
                    'action'      => $action,
                    'recorded_at' => $now->toDateTimeString(),
                ],
            ]);

            return ['success' => true];
        });

        if (isset($result['error'])) {
            return response()->json([
                'status'  => 'error',
                'message' => $result['error'],
            ], $result['code'] ?? 409);
        }

        return $this->timerStatus($item_code);
    }

    /**
     * Return shared timer status. This intentionally does not filter by user_id.
     */
    public function timerStatus(string $item_code)
    {
        $artwork = AoModel::where('item_code', $item_code)->firstOrFail();

        $logs = TimeLog::where('ao_file_link_id', $artwork->id)
            ->orderBy('recorded_at')
            ->orderBy('id')
            ->get();

        $latestLog = $logs->last();

        $isRunning = $latestLog
            && in_array($latestLog->action, ['start', 'resume'], true);

        // Sum completed running intervals, then add the current interval if running.
        $totalSeconds = 0;
        $activeStart = null;

        foreach ($logs as $log) {
            if (in_array($log->action, ['start', 'resume'], true)) {
                $activeStart = Carbon::parse($log->recorded_at);
            } elseif (
                in_array($log->action, ['pause', 'finish'], true)
                && $activeStart
            ) {
                $end = Carbon::parse($log->recorded_at);

                if ($end->greaterThan($activeStart)) {
                    $totalSeconds += $activeStart->diffInSeconds($end);
                }

                $activeStart = null;
            }
        }

        if ($isRunning && $activeStart) {
            $totalSeconds += $activeStart->diffInSeconds(now());
        }

        return response()->json([
            'status'        => 'success',
            'item_code'     => $artwork->item_code,
            'is_running'    => (bool) $isRunning,
            'last_action'   => $latestLog?->action,
            'started_at'    => $isRunning ? $activeStart?->toIso8601String() : null,
            'total_seconds' => $totalSeconds,
        ]);
    }

/**
 * Fetch combined assignment & timer activity logs for an item_code
 */
// public function getActivityLogs(Request $request)
// {
//     $itemCode = $request->id; // Matches how getShareTimeDuration receives $request->id
//     $artwork = AoModel::where('item_code', $itemCode)->firstOrFail();

//     $logs = $artwork->activityLogs()
//         ->with('user:id,name')
//         ->orderBy('created_at', 'desc')
//         ->get()
//         ->map(function ($log) {
//             return [
//                 'id'          => $log->id,
//                 'event'       => $log->event,
//                 'description' => $log->description,
//                 'actor_name'  => $log->user->name ?? 'System',
//                 'properties'  => $log->properties,
//                 'time'        => $log->created_at->format('h:i:s A'),
//                 'date'        => $log->created_at->format('M d, Y'),
//             ];
//         });

//     return response()->json($logs);
// }

// app/Http/Controllers/ArtistController.php

// public function getActivityLogs(Request $request)
// {
//     $itemCode = $request->id;
//     $artwork = AoModel::where('item_code', $itemCode)->first();

//     if (!$artwork) {
//         return response()->json([]);
//     }

//     $logs = $artwork->activityLogs()
//         ->reorder() // Clears any default ORDER BY defined on the AoModel relationship
//         ->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
//         ->select(
//             'activity_logs.id',
//             'activity_logs.event',
//             'activity_logs.description',
//             'activity_logs.properties',
//             'activity_logs.created_at',
//             'users.name as actor_name'
//         )
//         ->orderBy('activity_logs.created_at', 'desc')
//         ->get()
//         ->map(function ($log) {
//             return [
//                 'id'          => $log->id,
//                 'event'       => $log->event,
//                 'description' => $log->description,
//                 'actor_name'  => $log->actor_name ?? 'System',
//                 'properties'  => $log->properties,
//                 'time'        => \Carbon\Carbon::parse($log->created_at)->format('h:i:s A'),
//                 'date'        => \Carbon\Carbon::parse($log->created_at)->format('M d, Y'),
//             ];
//         });

//     return response()->json($logs);
// }

// app/Http/Controllers/ArtistController.php

// public function getActivityLogs(Request $request)
// {
//     $itemCode = $request->id;
//     $artwork = AoModel::where('item_code', $itemCode)->first();

//     if (!$artwork) {
//         return response()->json([]);
//     }

//     // 1. Start query for this specific artwork only
//     $query = $artwork->activityLogs()
//         ->reorder()
//         ->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
//         ->select(
//             'activity_logs.id',
//             'activity_logs.event',
//             'activity_logs.description',
//             'activity_logs.properties',
//             'activity_logs.created_at',
//             'users.name as actor_name'
//         );

//     // 2. Filter: ONLY show artist timer actions, reassignments, or added companions
//     $query->where(function ($q) {
//         // Match by event name (if your logs save event names)
//         $q->whereIn('activity_logs.event', [
//             'timer_start',
//             'timer_pause',
//             'timer_resume',
//             'timer_finish',
//             'artist_reassigned',
//             'companion_added',
//         ])
//         // OR match by keywords in the description text
//         ->orWhere('activity_logs.description', 'like', '%work tracking%')
//         ->orWhere('activity_logs.description', 'like', '%active work session%')
//         ->orWhere('activity_logs.description', 'like', '%finished%')
//         ->orWhere('activity_logs.description', 'like', '%reassign%')
//         ->orWhere('activity_logs.description', 'like', '%companion%');
//     });

//     // 3. Get newest logs first and format for the timeline UI
//     $logs = $query->orderBy('activity_logs.created_at', 'desc')
//         ->get()
//         ->map(function ($log) {
//             return [
//                 'id'          => $log->id,
//                 'event'       => $log->event,
//                 'description' => $log->description,
//                 'action_taken' => $log->action_taken,      // <-- Sends 'Re-touching', 'Revision', etc.
//                 'actor_name'  => $log->actor_name ?? 'System',
//                 'properties'  => $log->properties,
//                 'time'        => \Carbon\Carbon::parse($log->created_at)->format('h:i:s A'),
//                 'date'        => \Carbon\Carbon::parse($log->created_at)->format('M d, Y'),
//             ];
//         });

//     return response()->json($logs);
// }


// public function getActivityLogs(Request $request)
// {
//     $itemCode = $request->id;
//     $artwork = AoModel::where('item_code', $itemCode)->first();

//     if (!$artwork) {
//         return response()->json([]);
//     }

//     // 1. Start query for this specific artwork only
//     $query = $artwork->activityLogs()
//         ->reorder()
//         ->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
//         ->select(
//             'activity_logs.id',
//             'activity_logs.event',
//             'activity_logs.description',
//             'activity_logs.properties',
//             'activity_logs.created_at',
//             'users.name as actor_name'
//         );

//     // 2. Filter: ONLY show artist timer actions, reassignments, or added companions
//  $query
//     // ->where('log_type', '!=', 'history')
//     ->where(function ($q) {
//         $q->whereIn('activity_logs.event', [
//             'timer_start',
//             'timer_pause',
//             'timer_resume',
//             'timer_finish',
//             'artist_reassigned',
//             'companion_added',
//         ])
//         ->orWhere('activity_logs.description', 'like', '%work tracking%')
//         ->orWhere('activity_logs.description', 'like', '%active work session%')
//         ->orWhere('activity_logs.description', 'like', '%finished%')
//         ->orWhere('activity_logs.description', 'like', '%reassign%')
//         ->orWhere('activity_logs.description', 'like', '%companion%');
//     });


//     // Get time_logs for this item to grab action_taken
//     $timeLogs = TimeLog::where('item_code', $itemCode)->get();

//     // 3. Get newest logs first and format for the timeline UI
//     $logs = $query->orderBy('activity_logs.created_at', 'desc')
//         ->get()
//         ->map(function ($log) use ($timeLogs) {
//             $props = is_string($log->properties) ? json_decode($log->properties, true) : ($log->properties ?? []);

//             // Check properties first, otherwise match with time_logs by timestamp
//             $actionTaken = $props['action_taken'] ?? null;

//             if (!$actionTaken && str_starts_with((string) $log->event, 'timer_')) {
//                 $action = str_replace('timer_', '', $log->event);
//                 $matched = $timeLogs->first(function ($t) use ($action, $log) {
//                     return $t->action === $action
//                         && abs(\Carbon\Carbon::parse($t->recorded_at)->diffInSeconds($log->created_at)) <= 5;
//                 });
//                 $actionTaken = $matched->action_taken ?? null;
//             }

//             return [
//                 'id'           => $log->id,
//                 'event'        => $log->event,
//                 'description'  => $log->description,
//                 'action_taken' => $actionTaken, // <-- Sends 'Re-touching', 'Revision', etc.
//                 'actor_name'   => $log->actor_name ?? 'System',
//                 'properties'   => $log->properties,
//                 'time'         => \Carbon\Carbon::parse($log->created_at)->format('h:i:s A'),
//                 'date'         => \Carbon\Carbon::parse($log->created_at)->format('M d, Y'),
//             ];
//         });

//     return response()->json($logs);
// }

public function getActivityLogs(Request $request)
{
    $itemCode = $request->id;
    $artwork = AoModel::where('item_code', $itemCode)->first();

    if (!$artwork) {
        return response()->json([]);
    }

    // 1. Start query
    $query = $artwork->activityLogs()
        ->reorder()
        ->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
        ->select(
            'activity_logs.id',
            'activity_logs.event',
            'activity_logs.description',
            'activity_logs.created_at',
            'activity_logs.remarks',
            'users.name as actor_name'
        );

    // 2. Filter: ONLY show artist timer actions, reassignments, or added companions
    $query->where(function ($q) {
        $q->whereIn('activity_logs.event', [
            'timer_start',
            'timer_resume',
            'timer_finish',
            'artist_reassigned',
            'companion_added',
            'added_custom_log'
        ])
        // Only include 'timer_pause' if remarks is NOT null and NOT empty
        ->orWhere(function ($pauseQuery) {
            $pauseQuery->where('activity_logs.event', 'timer_pause')
                ->whereNotNull('activity_logs.remarks')
                ->where('activity_logs.remarks', '!=', '');
        })
        // Note: Ensure description fallbacks don't accidentally pull in remark-less pauses
        ->orWhere(function ($descQuery) {
            $descQuery->where(function ($sub) {
                $sub->where('activity_logs.description', 'like', '%work tracking%')
                    ->orWhere('activity_logs.description', 'like', '%active work session%')
                    ->orWhere('activity_logs.description', 'like', '%finished%')
                    ->orWhere('activity_logs.description', 'like', '%reassign%')
                    ->orWhere('activity_logs.description', 'like', '%companion%');
            })
            ->where('activity_logs.event', '!=', 'timer_pause');
        });
    });

    // Get time_logs for this item to grab action_taken
    $timeLogs = TimeLog::where('item_code', $itemCode)->get();

    // 3. Get newest logs first and format for the timeline UI
    $logs = $query->orderBy('activity_logs.created_at', 'desc')
        ->get()
        ->map(function ($log) use ($timeLogs) {
            $actionTaken = null;

            // Match with time_logs by timestamp
            if (str_starts_with((string) $log->event, 'timer_')) {
                $action = str_replace('timer_', '', $log->event);
                $matched = $timeLogs->first(function ($t) use ($action, $log) {
                    return $t->action === $action 
                        && abs(\Carbon\Carbon::parse($t->recorded_at)->diffInSeconds($log->created_at)) <= 5;
                });
                $actionTaken = $matched->action_taken ?? null;
            }

            return [
                'id'           => $log->id,
                'event'        => $log->event,
                'description'  => $log->description,
                'action_taken' => $actionTaken,
                'actor_name'   => $log->actor_name ?? 'System',
                'remarks'      => $log->remarks ?? '',
                'time'         => \Carbon\Carbon::parse($log->created_at)->format('h:i:s A'),
                'date'         => \Carbon\Carbon::parse($log->created_at)->format('M d, Y'),
            ];
        });

    return response()->json($logs);
}

//check if its holiday or weekend 8am to 6pm 




// pause Remark reason
public function pauseRemark(Request $request, string $ref)
{

// dd($request);
    $validated = $request->validate([
        'remarks' => ['required', 'string', 'max:2000'],
    ]);

    $artwork = AoModel::where('rfa_reference', $ref)->firstOrFail();

    DB::table('activity_logs')->insert([
        'user_id'        => auth()->id(),
        'event'          => 'timer_pause',
        'description'    => Auth::user()->name . 'Artwork paused',
        'ip_address'     => $request->ip(),
        'user_agent'     => $request->userAgent(),
        'rfa_reference'  => $artwork->rfa_reference,
        'status'         => 'paused',
        'artwork_id'     => $artwork->id,
        'remarks'        => $validated['remarks'],
        'created_at'     => now(),
        'updated_at'     => now(),
    ]);

    return response()->json(['message' => 'Pause remarks saved.']);
}
}

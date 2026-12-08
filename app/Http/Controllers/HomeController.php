<?php

namespace App\Http\Controllers;

use App\Enums\StatusEnum;
use App\Models\ActivityLog;
use App\Models\AoModel;
use App\Models\ArtworkLog;
use App\Models\ItemList;
use App\Models\TimeLine;
use App\Models\TimeLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
//     public function index()
//     {

//     $totalUsers = User::count(); 
//     $timeLineList = ItemList::get();
//     // $totalStart = TimeLine::where('status', 'started')->count();
//     $totalAvailable = $totalAvailable = DB::selectOne("
//     SELECT COUNT(*) as count 
//     FROM item_lists 
//     WHERE item_code NOT IN (
//         SELECT item_code 
//         FROM time_lines 
//         WHERE status IS NOT NULL AND status != ''
//     )
// ")->count;


//     $totalStart = DB::select("SELECT COUNT(*) as count FROM time_lines WHERE status = 'started'")[0]->count;// using raw
//     $totalStop = DB::select("SELECT COUNT(*) as count FROM time_lines WHERE status = 'stopped'")[0]->count;// using raw
//     // return view('home')->with('totalUsers', $totalUsers); 
//         return view('home')->with([
//             'totalUsers' => $totalUsers,
//             'totalAvailable' => $totalAvailable,
//             'totalStart' => $totalStart,
//             'totalStop' => $totalStop,

//             'timeLineList' => $timeLineList
//         ]); 
//     }

// public function index()
// {
//     $totalUsers = User::count(); 
    
//     // 1. Fetch available item counts
//     $totalAvailable = DB::selectOne("
//         SELECT COUNT(*) as count 
//         FROM item_lists 
//         WHERE item_code NOT IN (
//             SELECT item_code 
//             FROM time_lines 
//             WHERE status IS NOT NULL AND status != ''
//         )
//     ")->count;

//     // 2. Fetch tracking status counter aggregations
//     $totalStart = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'started'")->count;
//     $totalStop  = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'stopped'")->count;

//     // 3. FIX: Join tables together so you get a flat list with item_name available!
//     $timeLineList = DB::table('time_lines')
//         ->leftJoin('item_lists', 'time_lines.item_code', '=', 'item_lists.item_code')
//         ->select(
//             'time_lines.*', 
//             'item_lists.item_name'
//         )
//         ->orderBy('time_lines.item_code')
//         ->orderBy('time_lines.start_time', 'asc')
//         ->get(); // Keeping it as a flat collection avoids the collection property error!

//     return view('home', [
//         'totalUsers'     => $totalUsers,
//         'totalAvailable' => $totalAvailable,
//         'totalStart'     => $totalStart,
//         'totalStop'      => $totalStop,
//         'timeLineList'   => $timeLineList
//     ]); 
// }

// public function index(Request $request)
// {
//     $totalUsers = User::count(); 
//     $users= User::whereNotNull('email')->get();

// // Fetch both counts in a single database query
//     $counts = AoModel::selectRaw("
//         COUNT(*) as total_sent,
//         COUNT(CASE WHEN status = 'Opened' THEN 1 END) as total_open
//     ")->first();

//     $totalSentFileLink = $counts->total_sent ?? 0;
//     $totalOpenFile     = $counts->total_open ?? 0;
        
//         // 1. Fetch available item counts
//         $totalAvailable = DB::selectOne("
//             SELECT COUNT(*) as count 
//             FROM item_lists 
//             WHERE item_code NOT IN (
//                 SELECT item_code 
//                 FROM time_lines 
//                 WHERE status IS NOT NULL AND status != ''
//             )
//         ")->count;

//         // 2. Fetch tracking status counter aggregations
//         $totalStart = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'started'")->count;
//         $totalStop  = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'stopped'")->count;

//         // Fetch items that are NOT YET inserted into the time_lines table
//         $availableItemsForSelect = DB::table('item_lists')
//             ->whereNotExists(function ($query) {
//                 $query->select(DB::raw(1))
//                     ->from('time_lines')
//                     ->whereColumn('time_lines.item_code', 'item_lists.item_code');
//             })
//             ->select('item_code')
//             ->get();

//         // 3. JOIN both item_lists AND users tables to get all required metadata
//         $timeLineList = DB::table('time_lines')
//             ->leftJoin('item_lists', 'time_lines.item_code', '=', 'item_lists.item_code')
//             ->leftJoin('users', 'time_lines.user_id', '=', 'users.id') // Joins the user accounts
//             ->select(
//                 'time_lines.*', 
//                 'item_lists.item_name',
//                 'users.name as user_name' // Aliased to prevent naming conflicts
//             )
//             ->orderBy('time_lines.item_code')
//             ->orderBy('time_lines.start_time', 'asc')
//             ->get(); 

//         // return view('dashboard', [
//         //     'totalUsers'              => $totalUsers,
//         //     'totalAvailable'          => $totalAvailable,
//         //     'totalStart'              => $totalStart,
//         //     'totalStop'               => $totalStop,
//         //     'timeLineList'            => $timeLineList,
//         //     'availableItemsForSelect' => $availableItemsForSelect, // Added variable
//         //       'users'                   => $users,
//         // ]); 

//    $user= Auth::user();
// // dd($user->role->access);


//         // ao 
//         $ao_records_links = AoModel::where('ao_user_id', Auth::user()->emp_id)
//                     ->orderBy('created_at', 'desc')
//                     ->get();
                
        
//         // get all artworklogs
//         //  $getAtworkLogs =  ArtworkLog::where('user_id',Auth::user()->id);

//         $getAtworkLogs = ArtworkLog::with(['user', 'file'])
//                 ->latest()
//                 ->take(15)
//                 ->get();
//         $logs = $getAtworkLogs;
//         // $unreadCount = ArtworkLog::where('status', NULL)->count(); //

//         // Filter the collection based on the nested 'file' relationship status
//         $unreadCount = $logs->filter(function ($log) {
//             return $log->file && is_null($log->file->status);
//         })->count();

//         // 3. If AJAX submission, return JSON response with rendered partial HTML
//         if ($request->ajax()) {
//             // $html = view('partials.artwork_logs', compact('logs', 'unreadCount'))->render();

//             return response()->json([
//                 'success'     => 'RFA Link sent successfully!',
//                 'html'        => $html,
//                 'unreadCount' => $unreadCount,
//             ]);
//         }


// // Query to pull all user tables from SQL Server
// // Query to find tables containing 'FG' anywhere in their name
// // $mo_sql = "
// //     SELECT TABLE_NAME 
// //     FROM INFORMATION_SCHEMA.TABLES 
// //     WHERE TABLE_TYPE = 'BASE TABLE'
// //       AND TABLE_NAME LIKE '%FG%'
// // ";







//         // Pass the records to your blade file
//             return view('dashboard', [
//             'totalUsers'              => $totalUsers,
//             'totalAvailable'          => $totalAvailable,
//             'totalStart'              => $totalStart,
//             'totalStop'               => $totalStop,
//             'timeLineList'            => $timeLineList,
//             'availableItemsForSelect' => $availableItemsForSelect, // Added variable
//             'users'                   => $users,

//             'ao_records_links'        =>$ao_records_links,
//             'totalSentFileLink'       => $totalSentFileLink,
//             'totalOpenFile'           => $totalOpenFile,
//             // 'logs'                    =>$logs, //show logs and activity
//             'unreadCount'             =>$unreadCount,
            
//         ]); 
// }


public function index()
    {
        $artworks = AoModel::whereNotNull('rfa_reference')
            ->latest('id')
            ->take(25)
            ->get();

        $itemCodes = $artworks->pluck('item_code')->filter()->unique()->values();

        $logsByItem = TimeLog::whereIn('item_code', $itemCodes)
            ->orderBy('recorded_at')
            ->orderBy('id')
            ->get()
            ->groupBy('item_code');

        // Active primary artists (unassigned_at IS NULL)
        $activeAssignments = DB::table('commercial_artist')
            ->leftJoin('users', 'users.emp_id', '=', 'commercial_artist.user_id')
            ->whereIn('commercial_artist.item_code', $itemCodes)
            ->whereNull('commercial_artist.unassigned_at')
            ->select(
                'commercial_artist.item_code',
                'commercial_artist.user_id as emp_id',
                'users.id as user_id',
                'users.name as artist_name'
            )
            ->get()
            ->groupBy('item_code');

        // Companions per item_code
        $companionsByItem = DB::table('companion')
            ->leftJoin('users', 'users.emp_id', '=', 'companion.user_id')
            ->whereIn('companion.item_code', $itemCodes)
            ->select(
                'companion.item_code',
                'companion.user_id as emp_id',
                'users.id as user_id',
                'users.name as companion_name'
            )
            ->get()
            ->groupBy('item_code');

        $queueItems = $artworks->map(function ($artwork) use ($logsByItem, $activeAssignments, $companionsByItem) {
            $code = $artwork->item_code;
            $logs = $logsByItem->get($code, collect());
            $latestLog = $logs->last();

            $isRunning = $latestLog && in_array($latestLog->action, ['start', 'resume'], true);

            $totalSeconds = 0;
            $activeStart = null;

            foreach ($logs as $log) {
                if (in_array($log->action, ['start', 'resume'], true)) {
                    $activeStart = Carbon::parse($log->recorded_at);
                } elseif (in_array($log->action, ['pause', 'stop', 'finish'], true) && $activeStart) {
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

            $primary = $activeAssignments->get($code)?->first();
            $companions = ($companionsByItem->get($code) ?? collect())
                ->pluck('companion_name')
                ->filter()
                ->unique()
                ->values()
                ->all();

            $status = 'Unassigned';
            if ($isRunning) {
                $status = 'Working';
            } elseif ($latestLog && $latestLog->action === 'pause') {
                $status = 'Paused';
            } elseif ($latestLog && in_array($latestLog->action, ['stop', 'finish'], true)) {
                $status = 'Finished';
            } elseif ($primary?->artist_name) {
                $status = 'Paused';
            }

            $artworkStatus = $artwork->status ?: 'Pending';

            $displayTitle = $artwork->ao_name
                ?: ($artwork->client_name ? "{$artwork->client_name} ({$artwork->rfa_reference})" : $artwork->rfa_reference);

            return [
                'id'             => $artwork->id,
                'code'           => $code,
                'title'          => $displayTitle,
                'client_name'    => $artwork->client_name,
                'rfa_reference'  => $artwork->rfa_reference,
                'artwork_status' => $artworkStatus,
                'artist'         => $primary?->artist_name,
                'companions'     => $companions,
                'status'         => $status,
                'is_running'     => (bool) $isRunning,
                'last_action'    => $latestLog?->action,
                'elapsedSeconds' => (int) $totalSeconds,
                'lastTickAt'     => now()->getTimestampMs(),
            ];
        })->values();

        // Today's tracked seconds per user_id from time_logs
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();

        $todayLogs = TimeLog::whereBetween('recorded_at', [$todayStart, $todayEnd])
            ->orderBy('recorded_at')
            ->orderBy('id')
            ->get()
            ->groupBy('user_id');

        $artistUsers = User::whereNotNull('emp_id')
            ->orderBy('name')
            ->get();

        $artistWorkloads = $artistUsers->map(function ($u) use ($todayLogs) {
            $uLogs = $todayLogs->get($u->id, collect());
            $seconds = 0;
            $startAt = null;
            $currentlyWorking = false;

            foreach ($uLogs as $log) {
                if (in_array($log->action, ['start', 'resume'], true)) {
                    $startAt = Carbon::parse($log->recorded_at);
                    $currentlyWorking = true;
                } elseif (in_array($log->action, ['pause', 'stop', 'finish'], true) && $startAt) {
                    $endAt = Carbon::parse($log->recorded_at);
                    if ($endAt->greaterThan($startAt)) {
                        $seconds += $startAt->diffInSeconds($endAt);
                    }
                    $startAt = null;
                    $currentlyWorking = false;
                }
            }

            if ($currentlyWorking && $startAt) {
                $seconds += $startAt->diffInSeconds(now());
            }

            $activeCount = DB::table('commercial_artist')
                ->where('user_id', $u->emp_id)
                ->whereNull('unassigned_at')
                ->count();

            $hours = round($seconds / 3600, 1);
            $pct = min(100, (int) round(($hours / 8.0) * 100));

            return [
                'name'       => $u->name,
                'role'       => $u->role ?? 'Artist',
                'hours'      => $hours,
                'seconds'    => $seconds,
                'pct'        => $pct,
                'active'     => $activeCount,
                'is_working' => $currentlyWorking,
            ];
        })->values();

       // Recent workflow & artist activity feed across items
        $recentActivityLogs = ActivityLog::with('user')
            ->leftJoin('ao_file_links', function ($join) {
                $join->on('ao_file_links.rfa_reference', '=', 'activity_logs.artwork_id')
                    ->orOn('ao_file_links.rfa_reference', '=', 'activity_logs.rfa_reference');
            })
            ->select(
                'activity_logs.id',
                'activity_logs.user_id',
                'activity_logs.artwork_id',
                'activity_logs.rfa_reference',
                'activity_logs.event',
                'activity_logs.description',
                'activity_logs.status',
                'activity_logs.remarks',
                'activity_logs.created_at',
                'ao_file_links.item_code'
            )
            ->orderByDesc('activity_logs.created_at')
            ->orderByDesc('activity_logs.id')
            ->take(15)
            ->get()
            ->map(function ($log) {
                $created = $log->created_at ? Carbon::parse($log->created_at) : null;

                return [
                    'id'            => $log->id,
                    'actor_name'    => $log->user?->name ?? 'System',
                    'artwork_id'    => $log->artwork_id,
                    'item_code'     => $log->item_code,
                    'rfa_reference' => $log->rfa_reference,
                    'event'         => $log->event,
                    'status'        => $log->status,
                    'description'   => $log->description,
                    'remarks'       => $log->remarks,
                    'time_ago'      => $created ? $created->diffForHumans() : '',
                    'timestamp'     => $created ? $created->format('M d, Y h:i:s A') : '',
                ];
            })
            ->values();

        return view('dashboard', [
            'queueItems'         => $queueItems,
            'artistWorkloads'    => $artistWorkloads,
            'recentActivityLogs' => $recentActivityLogs,
            'totalSentFileLink'  => AoModel::where('is_sent', 1)->count(),
            'totalOpenFile'      => AoModel::where('is_opened', 1)->count(),
            'totalStop'          => TimeLog::whereIn('action', ['stop', 'finish'])->count(),
        ]);
    }


public function timeline(Request $request)
{
    $totalUsers = User::count(); 
    $users= User::whereNotNull('email')->get();

// Fetch both counts in a single database query
    $counts = AoModel::selectRaw("
        COUNT(*) as total_sent,
        COUNT(CASE WHEN status = 'Opened' THEN 1 END) as total_open
    ")->first();

    $totalSentFileLink = $counts->total_sent ?? 0;
    $totalOpenFile     = $counts->total_open ?? 0;
        
        // 1. Fetch available item counts
        $totalAvailable = DB::selectOne("
            SELECT COUNT(*) as count 
            FROM item_lists 
            WHERE item_code NOT IN (
                SELECT item_code 
                FROM time_lines 
                WHERE status IS NOT NULL AND status != ''
            )
        ")->count;

        // 2. Fetch tracking status counter aggregations
        $totalStart = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'started'")->count;
        $totalStop  = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'stopped'")->count;

        // Fetch items that are NOT YET inserted into the time_lines table
        $availableItemsForSelect = DB::table('item_lists')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('time_lines')
                    ->whereColumn('time_lines.item_code', 'item_lists.item_code');
            })
            ->select('item_code')
            ->get();

        // 3. JOIN both item_lists AND users tables to get all required metadata
        $timeLineList = DB::table('time_lines')
            ->leftJoin('item_lists', 'time_lines.item_code', '=', 'item_lists.item_code')
            ->leftJoin('users', 'time_lines.user_id', '=', 'users.id') // Joins the user accounts
            ->select(
                'time_lines.*', 
                'item_lists.item_name',
                'users.name as user_name' // Aliased to prevent naming conflicts
            )
            ->orderBy('time_lines.item_code')
            ->orderBy('time_lines.start_time', 'asc')
            ->get(); 

        // return view('dashboard', [
        //     'totalUsers'              => $totalUsers,
        //     'totalAvailable'          => $totalAvailable,
        //     'totalStart'              => $totalStart,
        //     'totalStop'               => $totalStop,
        //     'timeLineList'            => $timeLineList,
        //     'availableItemsForSelect' => $availableItemsForSelect, // Added variable
        //       'users'                   => $users,
        // ]); 

   $user= Auth::user();
// dd($user->role->access);


        // ao 
        $ao_records_links = AoModel::where('ao_user_id', Auth::user()->emp_id)
                    ->orderBy('created_at', 'desc')
                    ->get();
                
        
        // get all artworklogs
        //  $getAtworkLogs =  ArtworkLog::where('user_id',Auth::user()->id);

        $getAtworkLogs = ArtworkLog::with(['user', 'file'])
                ->latest()
                ->take(15)
                ->get();
        $logs = $getAtworkLogs;
        // $unreadCount = ArtworkLog::where('status', NULL)->count(); //

        // Filter the collection based on the nested 'file' relationship status
        $unreadCount = $logs->filter(function ($log) {
            return $log->file && is_null($log->file->status);
        })->count();

        // 3. If AJAX submission, return JSON response with rendered partial HTML
        if ($request->ajax()) {
            // $html = view('partials.artwork_logs', compact('logs', 'unreadCount'))->render();

            return response()->json([
                'success'     => 'RFA Link sent successfully!',
                'html'        => $html,
                'unreadCount' => $unreadCount,
            ]);
        }


// Query to pull all user tables from SQL Server
// Query to find tables containing 'FG' anywhere in their name
// $mo_sql = "
//     SELECT TABLE_NAME 
//     FROM INFORMATION_SCHEMA.TABLES 
//     WHERE TABLE_TYPE = 'BASE TABLE'
//       AND TABLE_NAME LIKE '%FG%'
// ";







        // Pass the records to your blade file
            return view('dashboard', [
            'totalUsers'              => $totalUsers,
            'totalAvailable'          => $totalAvailable,
            'totalStart'              => $totalStart,
            'totalStop'               => $totalStop,
            'timeLineList'            => $timeLineList,
            'availableItemsForSelect' => $availableItemsForSelect, // Added variable
            'users'                   => $users,

            'ao_records_links'        =>$ao_records_links,
            'totalSentFileLink'       => $totalSentFileLink,
            'totalOpenFile'           => $totalOpenFile,
            // 'logs'                    =>$logs, //show logs and activity
            'unreadCount'             =>$unreadCount,
            
        ]); 
}
public function searchFACTItem(Request $request, $item_code = null)
    {
        $searchTerm = $item_code ?? $request->input('q');

        // $sql = "
        //     SELECT TOP 10
        //         TRIM(p.PRODCODE) as id,
        //         CONCAT(
        //             TRIM(p.PRODCODE) COLLATE SQL_Latin1_General_CP1_CI_AS,
        //             ' - ',
        //             TRIM(p.DESCRIPT) COLLATE SQL_Latin1_General_CP1_CI_AS
        //         ) as text,
        //         TRIM(p.PRODCODE) as item_code,
        //         CONCAT(
        //             TRIM(p.DESCRIPT) COLLATE SQL_Latin1_General_CP1_CI_AS,
        //             ' ',
        //             TRIM(pe.F27) COLLATE SQL_Latin1_General_CP1_CI_AS
        //         ) as item_desc,
        //         TRIM(SUBSTRING(p.UOM_STK, 2, LEN(p.UOM_STK))) as fact_uom,
        //         TRIM(pe.F6) as production_type,
        //         TRIM(pe.F19) as formed,
        //         TRIM(pe.F20) as color,
        //         TRIM(pe.F21) as stock,
        //         TRIM(pe.F23) as other_specs1,
        //         TRIM(pe.F38) as other_specs2,
        //         TRIM(pe.F42) as other_specs3,
        //         CASE WHEN UPPER(TRIM(pe.F29)) = 'N/A' THEN '' ELSE TRIM(pe.F29) END as spread_l,
        //         CASE WHEN UPPER(TRIM(pe.F30)) = 'N/A' THEN '' ELSE TRIM(pe.F30) END as spread_w,
        //         CASE WHEN UPPER(TRIM(pe.F31)) = 'N/A' THEN '' ELSE TRIM(pe.F31) END as spread_h,
        //         CASE WHEN UPPER(TRIM(pe.F32)) = 'N/A' THEN '' ELSE TRIM(pe.F32) END as folded_l,
        //         CASE WHEN UPPER(TRIM(pe.F18)) = 'N/A' THEN '' ELSE TRIM(pe.F18) END as folded_w,
        //         CASE WHEN UPPER(TRIM(pe.F33)) = 'N/A' THEN '' ELSE TRIM(pe.F33) END as folded_h,
        //         TRIM(pe.F34) as packing_specs,
        //         TRIM(pe.F35) as other_dimension,
        //         TRIM(pe.F36) as fact_process,
        //         TRIM(pe.F41) as fact_cylinder_type,
        //         TRIM(pe.F43) as winding_direction,
        //         TRIM(pe.F27) as additional_desc,
        //         TRIM(pe.F5) as product_class,
        //         TRIM(pe.F9) as sap_code
        //     FROM PRODUCT p
        //     LEFT JOIN PRODEXTN pe ON pe.PRODCODE = p.PRODCODE
        //     WHERE p.DORMANT=0 AND p.SERVICE=0 AND p.PRODCODE LIKE '100%'
        //     AND p.PRODCODE LIKE ?
        // ";

            $sql ="SELECT TOP 10
    TRIM(p.PRODCODE) as id,
    CONCAT(
        TRIM(p.PRODCODE) COLLATE SQL_Latin1_General_CP1_CI_AS,
        ' - ',
        TRIM(p.DESCRIPT) COLLATE SQL_Latin1_General_CP1_CI_AS
    ) as text,
    TRIM(p.PRODCODE) as item_code,
    CONCAT(
        TRIM(p.DESCRIPT) COLLATE SQL_Latin1_General_CP1_CI_AS,
        ' ',
        TRIM(pe.F27) COLLATE SQL_Latin1_General_CP1_CI_AS
    ) as item_desc,
    TRIM(SUBSTRING(p.UOM_STK, 2, LEN(p.UOM_STK))) as fact_uom,
    TRIM(pe.F6) as production_type,
    TRIM(pe.F19) as formed,
    TRIM(pe.F20) as color,
    TRIM(pe.F21) as stock,
    TRIM(pe.F23) as other_specs1,
    TRIM(pe.F38) as other_specs2,
    TRIM(pe.F42) as other_specs3,
    CASE WHEN UPPER(TRIM(pe.F29)) = 'N/A' THEN '' ELSE TRIM(pe.F29) END as spread_l,
    CASE WHEN UPPER(TRIM(pe.F30)) = 'N/A' THEN '' ELSE TRIM(pe.F30) END as spread_w,
    CASE WHEN UPPER(TRIM(pe.F31)) = 'N/A' THEN '' ELSE TRIM(pe.F31) END as spread_h,
    CASE WHEN UPPER(TRIM(pe.F32)) = 'N/A' THEN '' ELSE TRIM(pe.F32) END as folded_l,
    CASE WHEN UPPER(TRIM(pe.F18)) = 'N/A' THEN '' ELSE TRIM(pe.F18) END as folded_w,
    CASE WHEN UPPER(TRIM(pe.F33)) = 'N/A' THEN '' ELSE TRIM(pe.F33) END as folded_h,
    TRIM(pe.F34) as packing_specs,
    TRIM(pe.F35) as other_dimension,
    TRIM(pe.F36) as fact_process,
    TRIM(pe.F41) as fact_cylinder_type,
    TRIM(pe.F43) as winding_direction,
    TRIM(pe.F27) as additional_desc,
    TRIM(pe.F5) as product_class,
    TRIM(pe.F2) as customer_code,
    TRIM(pe.F1) as customer_name
FROM PRODUCT p
LEFT JOIN PRODEXTN pe ON pe.PRODCODE = p.PRODCODE
WHERE p.DORMANT=0 AND p.SERVICE=0 AND p.PRODCODE LIKE '100%'
AND p.PRODCODE LIKE ?";

        $items = DB::connection('sqlsrv_fact')->select($sql, ["%{$searchTerm}%"]);

        return $items;
    }


public function ao_page(Request $request)
{
    $totalUsers = User::count(); 
    $users= User::whereNotNull('email')->get();

// Fetch both counts in a single database query
    $counts = AoModel::selectRaw("
        COUNT(*) as total_sent,
        COUNT(CASE WHEN status = 'Opened' THEN 1 END) as total_open
    ")->first();

    $totalSentFileLink = $counts->total_sent ?? 0;
    $totalOpenFile     = $counts->total_open ?? 0;
        
        // 1. Fetch available item counts
        $totalAvailable = DB::selectOne("
            SELECT COUNT(*) as count 
            FROM item_lists 
            WHERE item_code NOT IN (
                SELECT item_code 
                FROM time_lines 
                WHERE status IS NOT NULL AND status != ''
            )
        ")->count;

        // 2. Fetch tracking status counter aggregations
        $totalStart = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'started'")->count;
        $totalStop  = DB::selectOne("SELECT COUNT(*) as count FROM time_lines WHERE status = 'stopped'")->count;

        // Fetch items that are NOT YET inserted into the time_lines table
        $availableItemsForSelect = DB::table('item_lists')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('time_lines')
                    ->whereColumn('time_lines.item_code', 'item_lists.item_code');
            })
            ->select('item_code')
            ->get();

        // 3. JOIN both item_lists AND users tables to get all required metadata
        $timeLineList = DB::table('time_lines')
            ->leftJoin('item_lists', 'time_lines.item_code', '=', 'item_lists.item_code')
            ->leftJoin('users', 'time_lines.user_id', '=', 'users.id') // Joins the user accounts
            ->select(
                'time_lines.*', 
                'item_lists.item_name',
                'users.name as user_name' // Aliased to prevent naming conflicts
            )
            ->orderBy('time_lines.item_code')
            ->orderBy('time_lines.start_time', 'asc')
            ->get(); 

        // return view('home', [
        //     'totalUsers'              => $totalUsers,
        //     'totalAvailable'          => $totalAvailable,
        //     'totalStart'              => $totalStart,
        //     'totalStop'               => $totalStop,
        //     'timeLineList'            => $timeLineList,
        //     'availableItemsForSelect' => $availableItemsForSelect // Added variable
        // ]); 

        //     return view('home1', [
        //     'totalUsers'              => $totalUsers,
        //     'totalAvailable'          => $totalAvailable,
        //     'totalStart'              => $totalStart,
        //     'totalStop'               => $totalStop,
        //     'timeLineList'            => $timeLineList,
        //     'availableItemsForSelect' => $availableItemsForSelect // Added variable
        // ]); 



        // ao 
        $ao_records_links = AoModel::where('ao_user_id', Auth::user()->emp_id)
                    ->orderBy('created_at', 'desc')
                    ->get();
                
        
        // get all artworklogs
        //  $getAtworkLogs =  ArtworkLog::where('user_id',Auth::user()->id);

        $getAtworkLogs = ArtworkLog::with(['user', 'file'])
                ->latest()
                ->take(15)
                ->get();
        $logs = $getAtworkLogs;
        // $unreadCount = ArtworkLog::where('status', NULL)->count(); //

        // Filter the collection based on the nested 'file' relationship status
        $unreadCount = $logs->filter(function ($log) {
            return $log->file && is_null($log->file->status);
        })->count();

        // 3. If AJAX submission, return JSON response with rendered partial HTML
        if ($request->ajax()) {
            $html = view('partials.artwork_logs', compact('logs', 'unreadCount'))->render();

            return response()->json([
                'success'     => 'RFA Link sent successfully!',
                'html'        => $html,
                'unreadCount' => $unreadCount,
            ]);
        }

        // Pass the records to your blade file
            return view('ao.sendFileLink', [
            'totalUsers'              => $totalUsers,
            'totalAvailable'          => $totalAvailable,
            'totalStart'              => $totalStart,
            'totalStop'               => $totalStop,
            'timeLineList'            => $timeLineList,
            'availableItemsForSelect' => $availableItemsForSelect, // Added variable
            'users'                   => $users,

            'ao_records_links'        =>$ao_records_links,
            'totalSentFileLink'       => $totalSentFileLink,
            'totalOpenFile'           => $totalOpenFile,
            'logs'                    =>$logs, //show logs and activity
            'unreadCount'             =>$unreadCount,
            
        ]); 
}

    //time_line
    public function timelineSave(Request $request) 
    {
       

        //  $selectedItem = TimeLine::find($request->id); 
        $currentDateTimeString = now()->format('Y-m-d H:i:s'); 
     
        $time = new TimeLine();//time_line model
        
        $time->user_id = Auth::user()->id;
    
        $time->status = 'started';
        $time->item_code = $request->id;
        
        $time->start_time = $currentDateTimeString ?? ''; 
        $time->stop_time ='';
    
        $time->save();

        return response()->json(['success' => 'User started successfully!']);
    }


    public function timeStop(Request $request) 
    {
        // 1. Validate that the Select2 ID was sent over
        $request->validate([
            'id' => 'required'
        ]);

        // 2. Look up the specific item record that the user chose in the dropdown
        // (Assuming $timeLineList elements are stored in a lookup table or the same table)
        $selectedItem = TimeLine::where('item_code',$request->id)->first(); 
        
        if (!$selectedItem) {
            return response()->json(['error' => 'The selected item could not be found.'], 404);
        }

        // 3. Find the entry that has a status of 'started' for the authenticated user
        $time = TimeLine::where('user_id', Auth::user()->id)
                        ->where('status', 'started')
                        ->first();

        // If there is no active row running, notify the user via SweetAlert
        if (!$time) {
            return response()->json(['error' => 'You do not have an active session running.']);
        }

        // 4. Update the running entry with the item details and mark it complete
        $time->status = 'stopped';
        $time->item_code = $request->id; // Replaces 'started' with the chosen item code
        $time->stop_time = now()->format('Y-m-d H:i:s');

        $time->save();

        // 5. Returns the success key your AJAX script is waiting for
        return response()->json(['success' => 'Session stopped successfully!']);
    }

     public function TimeLineShowAll()
    {
        try{
            $users = TimeLine::get();
            
            return datatables()->of($users)
            // ->addColumn('action',function($data){
            //     $button = '<div class="btn-group btn-group-sm">';
            //     $button .= '<a href="'. route('users.edit',['user' => $data->id]) .'" class="btn btn-info"><i class="fas fa-solid fa-pen"></i></a>';
            //     // $button .= '<a href="/employees/' . $data->id . '" class="btn btn-info"><i class="fas fa-solid fa-eye"></i></a>';
            //     $button .= '</div>';
            //     return $button;
            // })
            ->addColumn('id',function($data){
               
                 return strtoupper($data->id);
            })
            ->addColumn('user_id',function($data){
                return strtoupper($data->user_id);
            })
             ->addColumn('item_code',function($data){
                return strtoupper($data->item_code);
            })
             ->addColumn('start_time',function($data){
                return strtoupper($data->start_time);
            })
                 ->addColumn('stop_time',function($data){
                return strtoupper($data->stop_time);
            })
            
             ->addColumn('status',function($data){
                return strtoupper($data->status);
            })
            // ->addColumn('receive_notifications',function($data){
            //     $badge = '<span class="badge badge-'. ($data->receive_notifications == 1? 'success':'danger') .'">' . ($data->receive_notifications == 1? 'Yes':'No') . '</span>';
            //     return $badge;
            // })
            // ->rawColumns(['roles','action','receive_notifications'])
            ->make(true);
        } catch(Exception $e){
            return response()->json(['error' => $e->getMessage()]);
        }
    }



    //getRecentAcivitylogs for dashboard
public function getDashboardActivityLogsData()
{
    // 1. Get activity logs with their user (no orderBy here so SQL Server count queries don't fail)
    $logs = ActivityLog::with('user');

    return DataTables::of($logs)
        // Sort newest logs first when DataTables isn't sorting by a specific column
        ->order(function ($query) {
            if (!request()->has('order')) {
                $query->orderBy('id', 'desc');
            }
        })
        // Show user's name or "System"
        ->addColumn('actor_name', function ($log) {
            return e($log->user->name ?? 'System');
        })
        // Show RFA reference or artwork ID badge
        ->addColumn('item_badge', function ($log) {
            $code = $log->rfa_reference ?: $log->artwork_id;

            if (!$code) {
                return '<span class="text-muted">—</span>';
            }

            return '<span class="badge badge-light border text-primary">' . e($code) . '</span>';
        })
        // Show event and optional status badge
        ->addColumn('event_badge', function ($log) {
            $html = '<span class="badge badge-light border text-dark">' . e($log->event ?? 'Activity') . '</span>';

            if ($log->status) {
                $html .= ' <span class="badge badge-light border text-muted">' . e($log->status) . '</span>';
            }

            return $html;
        })
        // Show description + optional remarks
        ->editColumn('description', function ($log) {
            $html = '<div>' . e($log->description ?? '') . '</div>';

            if ($log->remarks) {
                $html .= '<div class="small text-muted">' . e($log->remarks) . '</div>';
            }

            return $html;
        })
        // Show human time ("5 minutes ago") + exact date/time
        ->editColumn('created_at', function ($log) {
            if (!$log->created_at) {
                return '';
            }

            $time = Carbon::parse($log->created_at);

            return '<div class="text-right small text-muted">'
                . '<div>' . e($time->diffForHumans()) . '</div>'
                . '<div>' . e($time->format('M d, Y h:i:s A')) . '</div>'
                . '</div>';
        })
        // Allow searching by user name in the table search box
        ->filterColumn('actor_name', function ($query, $keyword) {
            $query->whereHas('user', function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%");
            });
        })
        // Tell DataTables which columns contain HTML instead of plain text
        ->rawColumns(['item_badge', 'event_badge', 'description', 'created_at'])
        ->make(true);
}

}

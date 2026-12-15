<?php

namespace App\Http\Controllers;

use App\Models\ActionTakenLog;
use App\Models\ActivityLog;
use App\Models\AoModel;
use App\Models\AuditLog;
use App\Models\HistoryLog;
use App\Models\TimeLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArtworkController extends Controller
{
    //
    public function index() // index
    {

  
        
    }

     public function getArtworkFileDetail(Request $request) // index
    {

    // $item_detail = AoModel::where('id',$request->id)
    //                         ->first();
  
    //   return view('gd.artwork_file_detail', [
    //     'item_detail'              => $item_detail,
       

    // ]); 

    $user  = auth()->user();
    $userId = $user->id;

    // Fetch the target submission
    // $rfa = AoModel::where('rfa_reference', $request->item_id)->first();
    //  $modelId = $rfa->id ?? 0;
    // $users= User::whereNotNull('email')->get();
    
    $rfa = AoModel::where('rfa_reference', $request->item_id)->first();

    $itemCode = $rfa->item_code ?? $request->item_id; // Adjust if AoModel links via a different column
    $modelId = $rfa->id ?? 0;
    $rfa_ref = $rfa->rfa_reference ?? '';

    $artist = User::whereNotNull('users.email')
    ->leftJoin('commercial_artist', 'users.emp_id', '=', 'commercial_artist.user_id')
    ->where('commercial_artist.rfa_reference', $rfa_ref) // Change to 'item_code' if your DB column wasn't renamed
    ->select('users.name as ArtistName')
    ->get();

    $companionArtists = User::whereNotNull('users.email')
    ->leftJoin('companion', 'users.emp_id', '=', 'companion.user_id')
    ->where('companion.rfa_reference', $rfa_ref) // Change to 'item_code' if your DB column wasn't renamed
    ->select('users.name as ArtistName')
    ->get();
   
    // Fetch all recipient emails linked to this submission batch
    $selectedEmails = AoModel::

        where('rfa_reference', $rfa)
        ->pluck('to_email')
        ->toArray();
    
    // Fetch all available system users to populate options
   // $users = User::all();

    HistoryLog::create([
        'user_id'       => $userId,
        'rfa_reference' => $rfa->rfa_reference,
        'model_type'    => AoModel::class,
        'model_id'      => $modelId,
        'status'        => $rfa ? $rfa->status : null,
        'old_values'    => null,
        'new_values'    => ['rfa_reference' => $rfa],
        'remarks'       => 'Viewed RFA Artwork file detail.',
    ]);

    // 2. ACTION TAKEN LOG
    ActionTakenLog::create([
        'user_id'       => $userId,
        'rfa_reference' => $rfa->rfa_reference,
        'subject_type'  => AoModel::class,
        'subject_id'    => $modelId,
        'action'        => 'Viewed RFA Artwork detail',
        'remarks'       => 'Accessed artwork file detail page',
    ]);

    // 3. ACTIVITY LOG
    ActivityLog::create([
        'user_id'       => $userId,
        'rfa_reference' => $rfa->rfa_reference,
        'event'         => 'viewed_rfa_detail',
        'description'   => "{$user->name} viewed Artwork - {$rfa->client_name}.",
        'ip_address'    => $request->ip(),
        'user_agent'    => $request->userAgent(),
    ]);

    // 4. AUDIT LOG
    AuditLog::create([
        'user_id'        => $userId,
        'rfa_reference'  => $rfa->rfa_reference,
        'auditable_type' => AoModel::class,
        'auditable_id'   => $modelId,
        'event'          => 'rfa_detail_viewed',
        'metadata'       => ['rfa_reference' => $rfa],
        'url'            => $request->fullUrl(),
        'ip_address'     => $request->ip(),
        'user_agent'     => $request->userAgent(),
    ]);

    $item_detail = $rfa;

     //get all artist
     $artistLists = User::where('role_id', 4)->get();
    
    return view('gd.artwork_file_detail', compact('item_detail', 'selectedEmails', 'artist','artistLists','companionArtists'));
        
    }

    //      public function toAddItemCode(Request $request) // index
    // {

    //     // Fetch the target submission
    //     $rfa = AoModel::where('rfa_reference', $request->item_id)->first();
    
    //     $users= User::whereNotNull('email')->get();
    
    //     // Fetch all recipient emails linked to this submission batch
    //     $selectedEmails = AoModel::

    //         where('rfa_reference', $rfa)
    //         ->pluck('to_email')
    //         ->toArray();
        
    //     // Fetch all available system users to populate options
    // // $users = User::all();
    //     $item_detail = $rfa;
    //     return view('ao.add_item_code', compact('item_detail', 'selectedEmails', 'users'));
        
    // }

public function toAddItemCode(Request $request)
{
    // Fetch the target submission
    // $rfa = AoModel::where('rfa_reference', $request->item_id)->first();

    // if ($rfa) {
    //     $user    = auth()->user();
    //     $ref     = trim($rfa->rfa_reference);
    //     $modelId = $rfa->id;

    //     // Check kung nabuksan na dati ang Add Item Code para sa RFA na ito
    //     $isReopen = HistoryLog::where('rfa_reference', $ref)
    //         ->where('remarks', 'LIKE', '%Add Item Code%')
    //         ->exists();

    //     $remark = $isReopen
    //         ? 'Re-opened Add Item Code.'
    //         : 'Started adding Item Code.';

    //     // 1. HISTORY LOG (Marks T0 start time for Item Code creation)
    //     HistoryLog::create([
    //         'user_id'       => $user->id,
    //         'rfa_reference' => $ref,
    //         'model_type'    => AoModel::class,
    //         'model_id'      => $modelId,
    //         'status'        => null,
    //         'old_values'    => null,
    //         'new_values'    => ['rfa_reference' => $ref],
    //         'remarks'       => $remark,
    //     ]);

    //     // 2. ACTION TAKEN LOG
    //     ActionTakenLog::create([
    //         'user_id'       => $user->id,
    //         'rfa_reference' => $ref,
    //         'subject_type'  => AoModel::class,
    //         'subject_id'    => $modelId,
    //         'action'        => $remark,
    //         'remarks'       => "{$remark} ({$ref})",
    //     ]);

    //     // 3. ACTIVITY LOG
    //     ActivityLog::create([
    //         'user_id'       => $user->id,
    //         'rfa_reference' => $ref,
    //         'event'         => $isReopen ? 'reopened_add_itemcode' : 'started_add_itemcode',
    //         'description'   => "{$user->name} - {$remark} ({$ref})",
    //         'ip_address'    => request()->ip(),
    //         'user_agent'    => request()->userAgent(),
    //     ]);

    //     // 4. AUDIT LOG
    //     AuditLog::create([
    //         'user_id'        => $user->id,
    //         'rfa_reference'  => $ref,
    //         'auditable_type' => AoModel::class,
    //         'auditable_id'   => $modelId,
    //         'event'          => $isReopen ? 'reopened_add_itemcode' : 'started_add_itemcode',
    //         'metadata'       => ['rfa_reference' => $ref],
    //         'url'            => request()->fullUrl(),
    //         'ip_address'     => request()->ip(),
    //         'user_agent'     => request()->userAgent(),
    //     ]);
    // }

    // $users = User::whereNotNull('email')->get();

    // // Fixed: gamitin ang $rfa->rfa_reference imbes na buong $rfa object
    // $selectedEmails = AoModel::where('rfa_reference', $rfa->rfa_reference ?? $request->item_id)
    //     ->pluck('to_email')
    //     ->toArray();

    // $item_detail = $rfa;

    // return view('ao.add_item_code', compact('item_detail', 'selectedEmails', 'users'));


$rfa = AoModel::where('rfa_reference', $request->item_id)->first();

if ($rfa) {
    $user    = auth()->user();
    $ref     = trim($rfa->rfa_reference);
    $modelId = $rfa->id;

    // Check kung nabuksan na dati ang Add Item Code para sa RFA na ito
    $isReopen = HistoryLog::where('rfa_reference', $ref)
        ->where('remarks', 'LIKE', '%Started adding Item Code.%')
        ->exists();

    $remark = $isReopen ? 'Re-opened Add Item Code' : 'Started adding Item Code';

    // 1. HISTORY LOG (Marks T0 start time for Item Code creation)
    HistoryLog::create([
        'user_id'       => $user->id,
        'rfa_reference' => $ref,
        'model_type'    => AoModel::class,
        'model_id'      => $modelId,
        'status'        => null,
        'old_values'    => null,
        'new_values'    => ['rfa_reference' => $ref],
        'remarks'       => $remark,
    ]);

    // 2. ACTION TAKEN LOG
    ActionTakenLog::create([
        'user_id'       => $user->id,
        'rfa_reference' => $ref,
        'subject_type'  => AoModel::class,
        'subject_id'    => $modelId,
        'action'        => $remark,
        'remarks'       => "{$remark}: {$ref}",
    ]);

    // 3. ACTIVITY LOG
    ActivityLog::create([
        'user_id'       => $user->id,
        'rfa_reference' => $ref,
        'event'         => $isReopen ? 'reopened_add_itemcode' : 'started_add_itemcode',
        'description'   => "{$user->name} {$remark} ({$ref})",
        'ip_address'    => $request->ip(),
        'user_agent'    => $request->userAgent(),
    ]);

    // 4. AUDIT LOG
    AuditLog::create([
        'user_id'        => $user->id,
        'rfa_reference'  => $ref,
        'auditable_type' => AoModel::class,
        'auditable_id'   => $modelId,
        'event'          => $isReopen ? 'reopened_add_itemcode' : 'started_add_itemcode',
        'metadata'       => [
            'rfa_reference' => $ref,
            'url'           => $request->fullUrl(),
        ],
        'ip_address'     => $request->ip(),
        'user_agent'     => $request->userAgent(),
    ]);
}

$users = User::whereNotNull('email')->get();

// Fixed: gamitin ang $rfa->rfa_reference imbes na buong $rfa object
$selectedEmails = AoModel::where('rfa_reference', $rfa ? $rfa->rfa_reference : $request->item_id)
    ->pluck('to_email')
    ->toArray();

$item_detail = $rfa;

return view('ao.add_item_code', compact('item_detail', 'selectedEmails', 'users'));

}


//traffic
public function forRevisionReason(Request $request, string $ref)
{

dd($request);
    $validated = $request->validate([
        'remarks' => ['required', 'string', 'max:2000'],
    ]);

    $artwork = AoModel::where('rfa_reference', $ref)->firstOrFail();

    DB::table('activity_logs')->insert([
        'user_id'        => auth()->id(),
        'event'          => 'for_revision',
        'description'    => Auth::user()->name . 'Artwork for revision ',
        'ip_address'     => $request->ip(),
        'user_agent'     => $request->userAgent(),
        'rfa_reference'  => $artwork->rfa_reference,
        'status'         => 'For Revision',
        'artwork_id'     => $artwork->id,
        'remarks'        => $validated['remarks'],
        'created_at'     => now(),
        'updated_at'     => now(),
    ]);

    return response()->json(['message' => 'For Revision remarks saved.']);
}

}

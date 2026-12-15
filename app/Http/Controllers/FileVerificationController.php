<?php

namespace App\Http\Controllers;

use App\Models\ActionTakenLog;
use App\Models\ActivityLog;
use App\Models\AoModel;
use App\Models\ArtWorkFileLinkTemp;
use App\Models\ArtworkStatusLog;
use App\Models\AuditLog;
use App\Models\CommercialArtist;
use App\Models\Companion;
use App\Models\FileSpecification;
use App\Models\FileVerification;
use App\Models\HistoryLog;
use App\Notifications\ArtWorkNotification;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class FileVerificationController extends Controller
{
    // 1. Endpoint for DataTables list
//    public function FileRecievedLinkShowAll() // recieve by gd supervisor
//     {
//         try{
//             // $fileRecieved = AoModel::where('to_email', Auth::user()->email)
//             //     ->orderBy('created_at', 'desc')
//             //     ->get();

//             $fileRecieved = geFileRecievedLinkById() 
//                 ->orderBy('created_at', 'desc')
//                 ->get();//helper function

         
//             return datatables()->of($fileRecieved)
//             // ->addColumn('action',function($data){
//             //     $button = '<div class="btn-group btn-group-sm">';
//             //     $button .= '<a href="'. route('users.edit',['user' => $data->id]) .'" class="btn btn-info"><i class="fas fa-solid fa-pen"></i></a>';
//             //     // $button .= '<a href="/employees/' . $data->id . '" class="btn btn-info"><i class="fas fa-solid fa-eye"></i></a>';
//             //     $button .= '</div>';
//             //     return $button;
//             // })
//             ->addColumn('ao_name',function($data){
               
//                  return strtoupper($data->ao_name);
//             })
//             // ->addColumn('ao_user_id',function($data){
//             //     return strtoupper($data->user_id);
//             // })
//              ->addColumn('from_email',function($data){
//                 return strtoupper($data->from_email);
//             })
//             //  ->addColumn('to_email',function($data){
//             //     return strtoupper($data->to_email);
//             // })
//             ->addColumn('file_link', function($data){
//             return $data->file_link;

//             })    
//             ->addColumn('status', function($data){
//             return $data->status;

//             })      
//              ->addColumn('created_at',function($data){
//                 return strtoupper($data->created_at);
//             })
//             // ->addColumn('receive_notifications',function($data){
//             //     $badge = '<span class="badge badge-'. ($data->receive_notifications == 1? 'success':'danger') .'">' . ($data->receive_notifications == 1? 'Yes':'No') . '</span>';
//             //     return $badge;
//             // })
//             // ->rawColumns(['roles','action','receive_notifications'])
//             ->make(true);
//         } catch(Exception $e){
//             return response()->json(['error' => $e->getMessage()]);
//         }
//     }



public function FileRecievedLinkShowAll()
{
    try {

        // Fetch AoModel records via your helper function
        // $fileRecieved = getFileReceivedLinkById() 
        //     ->orderBy('created_at', 'desc')
        //     ->get();

            //   $fileRecieved = getFileReceivedLinkById() 
            // ->whereNotNull('item_code')
            // ->Where('item_code','!=','')
            //     ->orderBy('created_at', 'desc')
            //     ->get();//helper function


                
              $fileRecieved = AoModel::whereNotNull('item_code')
                ->whereIn('assigned_to_role_id', [1,2,3,4])
                ->whereIn('status', ['Verified', 'GD Assess', 'GD to Assign Artist','Assigned To Artist','pause','started','resume','finish','revision','ProofReading','ProofRead Approved','For Revisionss','For Artwork Revision','Submit To Ao','For Rework','Good To Print','Awaiting For Client Approval'])
                ->orderBy('created_at', 'desc')
                ->get();

                
//          // ✅ Correct: Group the roles first, then apply status
// $fileRecieved = AoModel::where(function ($query) {
//         $query->where('assigned_to_role_id', Auth::user()->role_id)
//               ->orWhere('assigned_to_role_id', 3);
//     })
//     ->where('status', 'Verified')
//     ->orderBy('created_at', 'desc')
//     ->get();

// $fileRecieved = geFileRecievedLinkById()
//     // Join 1: AO User details
//     ->join('users as ao_user', 'ao_user.emp_id', '=', 'ao_file_links.ao_user_id')
    
//     // Join 2: Commercial Artist assignment
//     ->join('commercial_artist', 'commercial_artist.item_code', '=', 'ao_file_links.item_code')
    
//     // Join 3: Artist User details
//     ->join('users as artist_user', 'artist_user.emp_id', '=', 'commercial_artist.user_id')
    
//     ->select(
//         'ao_file_links.*',
//         'ao_user.name as ao_user_name',
//         'artist_user.name as artist_name', // <--- Artist's name from users table
//         'commercial_artist.user_id as artist_user_id',
//         'commercial_artist.item_code'
//     )
//     ->orderBy('ao_file_links.created_at', 'desc')
//     ->get();


        // Pluck item_codes from AoModel collection
        $itemCodes = $fileRecieved->pluck('item_code')->filter()->toArray();
        $itemUser = $fileRecieved->pluck('artist_name')->filter()->toArray();

        //find the supplied file verification with status for approval 
        $forApprovalSuppliedVerified = FileVerification::whereIn('item_code', $itemCodes)
        ->where('status','GD Assess')
        ->pluck('item_code')
        ->toArray();

        // Find which item_codes exist in the FileVerification table in 1 query
        // $verifiedItemCodes = FileVerification::whereIn('item_code', $itemCodes)
        //     ->whereIn('status',['GD Assess','Assigned To Artist','GD to Assign Artist'])
        //     ->pluck('item_code')
        //     ->toArray();

            $verifiedItemCodes = AoModel::whereIn('item_code', $itemCodes)
            ->whereIn('status',['GD Assess','Assigned To Artist','GD to Assign Artist','pause','resume','finish','proof_reading','ProofReading','ProofRead Approved','For Artwork Revision','For Revision','For Rework','Good To Print','Awaiting For Client Approval'])
            ->pluck('item_code')
            ->toArray();  

        $specificationItemCodes = FileSpecification::whereIn('item_code', $itemCodes)
            ->pluck('item_code')
            ->toArray();

        $assignToaArtistItemCode = CommercialArtist::whereIn('commercial_artist.item_code', $itemCodes)
        ->join('users', 'users.emp_id', '=', 'commercial_artist.user_id')
        ->pluck('users.name', 'commercial_artist.item_code')
        ->toArray();

$companions = Companion::whereIn('companion.item_code', $itemCodes)
    ->join('users', 'users.emp_id', '=', 'companion.user_id')
    ->select('companion.item_code', 'users.name')
    ->get();

$hasCompanionArtistItemCode = [];

foreach ($companions as $companion) {
    $code = $companion->item_code;

    if (isset($hasCompanionArtistItemCode[$code])) {
        $hasCompanionArtistItemCode[$code] .= ', ' . $companion->name;
    } else {
        $hasCompanionArtistItemCode[$code] = $companion->name;
    }
}
     
        // return datatables()->of($fileRecieved)
        //       ->addColumn('is_Assign_to_Artist', function($data) use ($assignToaArtistItemCode) {
        //         return in_array($data->item_code, $assignToaArtistItemCode);
        //     })

            return datatables()->of($fileRecieved)
            ->addColumn('is_Ao_Approve', function($data) use ($forApprovalSuppliedVerified) {
                // Return artist name if found in array, or null if unassigned
             
                return in_array($data->item_code, $forApprovalSuppliedVerified);
            })

            ->addColumn('is_Assign_to_Artist', function($data) use ($assignToaArtistItemCode) {
                // Return artist name if found in array, or null if unassigned
                return $assignToaArtistItemCode[$data->item_code] ?? null;
            })
             ->addColumn('has_companions_artists', function($data) use ($hasCompanionArtistItemCode) {
                // Return companion artist name if found in array, or null if unassigned
                return $hasCompanionArtistItemCode[$data->item_code] ?? null;
            })
            // Add custom column checking if item_code exists in FileVerification
            ->addColumn('is_verified', function($data) use ($verifiedItemCodes) {
                return in_array($data->item_code, $verifiedItemCodes);
            })

                              ->addColumn('is_assessed', function ($data) {
                return HistoryLog::where('rfa_reference', trim($data->rfa_reference))
                    ->where('remarks', 'LIKE', '%assess%')
                    ->exists();
            })
            
            ->addColumn('is_specification_exist', function($data) use ($specificationItemCodes) {
                return in_array($data->item_code, $specificationItemCodes);
            })
            ->addColumn('ao_name', function($data) {
                return strtoupper($data->ao_name);
            })
            ->addColumn('from_email', function($data) {
                return strtoupper($data->from_email);
            })
            ->addColumn('file_link', function($data) {
                return $data->file_link;
            })    
            ->addColumn('status', function($data) {
                return $data->status;
            })    
               ->addColumn('artwork_details', function($data) {
                return strtoupper($data->rfa_reference); //show action button using rfa_reference number
            })  
            ->addColumn('created_at', function($data) {
                return strtoupper($data->created_at);
            })
               ->addColumn('rfa_reference', function($data) {
                return strtoupper($data->rfa_reference);
            })
            ->make(true);
    } catch(Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
}


public function FileRecievedLinkShowAllNoItemCode()
{
    try {
        // Fetch AoModel records via your helper function
        // $fileRecieved = getFileReceivedLinkById_NoItemCode() 
        //     ->orderBy('created_at', 'desc')
        //     ->get();

                    $fileRecieved = getFileReceivedLinkById_NoItemCode() 
                ->orWhere('assigned_to_role_id',2)
         
                // ->orWhere('assigned_to_role_id',1)
                // ->whereIn('status',['Verified','GD Assess','GD to Assign Artist'])
                ->orderBy('created_at', 'desc')
                ->get();//helper function

        // Pluck item_codes from AoModel collection
        $itemCodes = $fileRecieved->pluck('item_code')->filter()->toArray();
        $itemUser = $fileRecieved->pluck('artist_name')->filter()->toArray();
        //pluck rfa_reference
        $rfa_ref = $fileRecieved->pluck('rfa_reference')->filter()->toArray();
        //find the supplied file verification with status for approval 
        $forApprovalSuppliedVerified = FileVerification::whereIn('item_code', $itemCodes)
        ->where('status','For Approval')
        ->pluck('item_code')
        ->toArray();

        // Find which item_codes exist in the FileVerification table in 1 query
        $verifiedItemCodes = FileVerification::whereIn('item_code', $itemCodes)
            ->where('status','GD to Assign Artist')
            ->pluck('item_code')
            ->toArray();

        $specificationItemCodes = FileSpecification::whereIn('item_code', $itemCodes)
            ->pluck('item_code')
            ->toArray();

        // Find which rfa_reference exist in the FileVerification table
        $rfa_reference = FileVerification::whereIn('rfa_number', $rfa_ref)
            ->where('rfa_number',$rfa_ref)
            ->pluck('rfa_number')
            ->toArray();
            

        $assignToaArtistItemCode = CommercialArtist::whereIn('commercial_artist.item_code', $itemCodes)
        ->join('users', 'users.emp_id', '=', 'commercial_artist.user_id')
        ->pluck('users.name', 'commercial_artist.item_code')
        ->toArray();

        $hasCompanionArtistItemCode = Companion::whereIn('companion.item_code', $itemCodes)
        ->join('users', 'users.emp_id', '=', 'companion.user_id')
        ->pluck('users.name', 'companion.item_code')
        ->toArray();
     
        // return datatables()->of($fileRecieved)
        //       ->addColumn('is_Assign_to_Artist', function($data) use ($assignToaArtistItemCode) {
        //         return in_array($data->item_code, $assignToaArtistItemCode);
        //     })

            return datatables()->of($fileRecieved)
            ->addColumn('is_Ao_Approve', function($data) use ($forApprovalSuppliedVerified) {
                // Return artist name if found in array, or null if unassigned
             
                return in_array($data->item_code, $forApprovalSuppliedVerified);
            })

            ->addColumn('is_Assign_to_Artist', function($data) use ($assignToaArtistItemCode) {
                // Return artist name if found in array, or null if unassigned
                return $assignToaArtistItemCode[$data->item_code] ?? null;
            })
            ->addColumn('has_companions_artists', function($data) use ($hasCompanionArtistItemCode) {
                // Return companion artist name if found in array, or null if unassigned
                return $hasCompanionArtistItemCode[$data->item_code] ?? null;
            })
            // Add custom column checking if item_code exists in FileVerification
            ->addColumn('is_verified', function($data) use ($verifiedItemCodes) {
                return in_array($data->item_code, $verifiedItemCodes);
            })
            ->addColumn('is_specification_exist', function($data) use ($specificationItemCodes) {
                return in_array($data->item_code, $specificationItemCodes);
            })
            ->addColumn('is_rfa_reference_exist', function($data) use ($rfa_reference) {
                return in_array($data->rfa_reference, $rfa_reference);
            })

                    ->addColumn('is_assessed', function ($data) {
                return HistoryLog::where('rfa_reference', trim($data->rfa_reference))
                    ->where('remarks', 'LIKE', '%assess%')
                    ->exists();
            })
            ->addColumn('ao_name', function($data) {
                return strtoupper($data->ao_name);
            })
             ->addColumn('action', function($data) {
                return strtoupper($data->rfa_reference); //show action button using rfa_reference number
            })
            ->addColumn('from_email', function($data) {
                return strtoupper($data->from_email);
            })
            ->addColumn('file_link', function($data) {
                return $data->file_link;
            })    
            ->addColumn('status', function($data) {
                return $data->status;
            })      
            ->addColumn('created_at', function($data) {
                return strtoupper($data->created_at);
            })
             ->addColumn('rfa_reference', function($data) {
                return strtoupper($data->rfa_reference);
            })
            ->make(true);
    } catch(Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
}

    // public function showSuppliedFileVerified($id)
    // {
    //     try {
    //         // Reuses helper query + security check on to_email
    //         // $data = getFileReceivedLinkById()->findOrFail($id);

    //          $data = getFileReceivedLinkById()
    //          ->orWhere('assigned_to_role_id',3)

    //          ->where('rfa_reference',$id)->first();

    //         return response()->json([
    //             'status' => 'success',
    //             'data'   => $data
    //         ]);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => 'Record not found or access denied.'
    //         ], 404);
    //     }
    // }

public function showSuppliedFileVerified($id)
{
    try {
        // dd('test1');
        // // Group the query conditions properly to prevent global OR leakage
        // $data = getFileReceivedLinkById()
        //     ->where(function ($query) use ($id) {
        //         $query->where('rfa_reference', $id)
        //               ->orWhere('assigned_to_role_id', 3);
        //     })
        //     // If $id is actually the primary key, change this to ->where('id', $id) 
        //     // Or if $id is the rfa_reference string, keep it as below:
        //     ->where('rfa_reference', $id) 
        //     ->first();


        //   $data =   AoModel::where('assigned_to_role_id', Auth::user()->role_id)
        //             ->whereNotNull('item_code')
        //             ->where('rfa_reference', $id)
        //             ->where('assigned_to_role_id',Auth::user()->role_id)
        //             ->orWhere('assigned_to_role_id', 3)
        //             ->first();

            $data = AoModel::whereNotNull('item_code')
                ->where('rfa_reference', $id)
                ->whereIn('assigned_to_role_id', [Auth::user()->role_id, 3])
                ->first();

        
        $user    = auth()->user();
        $ref     = trim($data->rfa_reference);
        $modelId = $data->id ?? 0;  

        // Check kung na-assess na dati
        $isReassess = HistoryLog::where('rfa_reference', $ref)
            ->where('remarks', 'LIKE', '%assess%')
            ->exists();

        $remark = $isReassess
            ? 'GD Supervisor re-assessed item. Supplied File Verification for No Item Code.'
            : 'GD Supervisor started item assessment. Supplied File Verification for No Item Code';

        if (!$data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Record not found or access denied.'
            ], 404);
        }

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
            'remarks'       => $remark,
        ]);

        // 3. ACTIVITY LOG
        ActivityLog::create([
            'user_id'       => $user->id,
            'rfa_reference' => $ref,
            'event'         => $isReassess ? 'gd_reassess' : 'gd_assess',
            'description'   => "{$user->name} - {$remark} ({$ref})",
            'ip_address'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
        ]);

        // 4. AUDIT LOG
        AuditLog::create([
            'user_id'        => $user->id,
            'rfa_reference'  => $ref,
            'auditable_type' => AoModel::class,
            'auditable_id'   => $modelId,
            'event'          => $isReassess ? 'gd_reassess' : 'gd_assess',
            'metadata'       => ['rfa_reference' => $ref],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'An error occurred: ' . $e->getMessage()
        ], 500);
    }
}

    //     public function showSuppliedFileVerified_NoItemCode($id)
    // {
    //     try {
         
    //         // Reuses helper query + security check on to_email
    //         $data = getFileReceivedLinkById_NoItemCode()->findOrFail($id);

    //         return response()->json([
    //             'status' => 'success',
    //             'data'   => $data
    //         ]);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => 'Record not found or access denied.'
    //         ], 404);
    //     }
    // }

// public function showSuppliedFileVerified_NoItemCode($id)
// {
//     try {
//         // Decode URL-encoded characters (in case rfa_reference had slashes or spaces)
//         $rfaReference = urldecode($id);

//         // Use first() instead of firstOrFail() so it works on both Query Builder & Eloquent
//         $data = getFileReceivedLinkById_NoItemCode()
//             ->where('rfa_reference', $rfaReference)
//             ->first();
    
//         if (!$data) {
//             return response()->json([
//                 'status'  => 'error',
//                 'message' => 'Record not found for RFA: ' . $rfaReference
//             ], 404);
//         }

//         return response()->json([
//             'status' => 'success',
//             'data'   => $data
//         ]);
//     } catch (\Exception $e) {
//         return response()->json([
//             'status'  => 'error',
//             'message' => 'An error occurred: ' . $e->getMessage()
//         ], 500);
//     }
// }

// public function showSuppliedFileVerified_NoItemCode($id)
// {
//     try {
//         // Decode URL-encoded characters (in case rfa_reference had slashes or spaces)
//         $rfaReference = urldecode($id);

//         // Use first() instead of firstOrFail() so it works on both Query Builder & Eloquent
//         $data = getFileReceivedLinkById_NoItemCode()
//             ->where('rfa_reference', $rfaReference)
//             ->first();
    
//         if (!$data) {
//             return response()->json([
//                 'status'  => 'error',
//                 'message' => 'Record not found for RFA: ' . $rfaReference
//             ], 404);
//         }

//         $user   = auth()->user();
//         $userId = $user->id;
//         $ref    = trim($data->rfa_reference);
//         $modelId = $data->id ?? 0;

//         // 1. Anti-spam check: kung may ACTIVE (status IS NULL) assessment log na si GD Supervisor para sa RFA na ito, update updated_at na lang
//         $existingAssess = HistoryLog::where('user_id', $userId)
//             ->where('rfa_reference', $ref)
//             ->where('remarks', 'GD Supervisor started item assessment (No Item Code).')
//             ->whereNull('status')
//             ->orderBy('id', 'desc')
//             ->first();

//         if ($existingAssess) {
//             $now = now('Asia/Manila')->format('Y-m-d H:i:s.v');

//             DB::table('history_logs')->where('id', $existingAssess->id)->update(['updated_at' => $now]);
//             DB::table('action_taken_logs')->where('rfa_reference', $ref)->where('user_id', $userId)->orderBy('id', 'desc')->limit(1)->update(['updated_at' => $now]);
//             DB::table('activity_logs')->where('rfa_reference', $ref)->where('user_id', $userId)->orderBy('id', 'desc')->limit(1)->update(['updated_at' => $now]);
//             // DB::table('audit_logs')->where('rfa_reference', $ref)->where('user_id', $userId)->orderBy('id', 'desc')->limit(1)->update(['updated_at' => $now]);
//         } else {
//             // 2. Otherwise (or kung na-CANCEL na dati), mag-INSERT ng panibagong row sa 4 logs na may status = NULL
//             DB::transaction(function () use ($user, $userId, $ref, $modelId) {
//                 // 1. HISTORY LOG (Marks T0 start time of GD Assessment)
//                 HistoryLog::create([
//                     'user_id'       => $userId,
//                     'rfa_reference' => $ref,
//                     'model_type'    => AoModel::class,
//                     'model_id'      => $modelId,
//                     'status'        => null,
//                     'old_values'    => null,
//                     'new_values'    => ['rfa_reference' => $ref, 'stage' => 'GD Assessment Started'],
//                     'remarks'       => 'GD Supervisor started item assessment (No Item Code).',
//                 ]);

//                 // 2. ACTION TAKEN LOG
//                 ActionTakenLog::create([
//                     'user_id'       => $userId,
//                     'rfa_reference' => $ref,
//                     'subject_type'  => AoModel::class,
//                     'subject_id'    => $modelId,
//                     'action'        => 'GD Supervisor started assessing RFA (No Item Code)',
//                     'remarks'       => "Started item assessment for {$ref}.",
//                 ]);

//                 // 3. ACTIVITY LOG
//                 ActivityLog::create([
//                     'user_id'       => $userId,
//                     'rfa_reference' => $ref,
//                     'event'         => 'gd_started_assessment',
//                     'description'   => "GD Supervisor {$user->name} started assessing {$ref}.",
//                     'ip_address'    => request()->ip(),
//                     'user_agent'    => request()->userAgent(),
//                 ]);

//                 // 4. AUDIT LOG
//                 AuditLog::create([
//                     'user_id'        => $userId,
//                     'rfa_reference'  => $ref,
//                     'auditable_type' => AoModel::class,
//                     'auditable_id'   => $modelId,
//                     'event'          => 'gd_assessment_started',
//                     'metadata'       => ['rfa_reference' => $ref, 'item_id' => $modelId],
//                     'url'            => request()->fullUrl(),
//                     'ip_address'     => request()->ip(),
//                     'user_agent'     => request()->userAgent(),
//                 ]);
//             });
//         }

//         return response()->json([
//             'status' => 'success',
//             'data'   => $data
//         ]);
//     } catch (\Exception $e) {
//         return response()->json([
//             'status'  => 'error',
//             'message' => 'An error occurred: ' . $e->getMessage()
//         ], 500);
//     }
// }

public function showSuppliedFileVerified_NoItemCode($id)
{
    // dd('test');
    
    try {
        $rfaReference = urldecode($id);

        $data = getFileReceivedLinkById_NoItemCode()
            ->where('rfa_reference', $rfaReference)
            ->first();
               
        if (!$data) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Record not found for RFA: ' . $rfaReference
            ], 404);
        }

        $user    = auth()->user();
        $ref     = trim($data->rfa_reference);
        $modelId = $data->id ?? 0;

        // Check kung na-assess na dati
        $isReassess = HistoryLog::where('rfa_reference', $ref)
            ->where('remarks', 'LIKE', '%assess%')
            ->exists();

        $remark = $isReassess
            ? 'GD Supervisor re-assessed item. Supplied File Verification for No Item Code.'
            : 'GD Supervisor started item assessment. Supplied File Verification for No Item Code';

        // 1. HISTORY LOG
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
            'remarks'       => $remark,
        ]);

        // 3. ACTIVITY LOG
        ActivityLog::create([
            'user_id'       => $user->id,
            'rfa_reference' => $ref,
            'event'         => $isReassess ? 'gd_reassess' : 'gd_assess',
            'description'   => "{$user->name} - {$remark} ({$ref})",
            'ip_address'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
        ]);

        // 4. AUDIT LOG
        AuditLog::create([
            'user_id'        => $user->id,
            'rfa_reference'  => $ref,
            'auditable_type' => AoModel::class,
            'auditable_id'   => $modelId,
            'event'          => $isReassess ? 'gd_reassess' : 'gd_assess',
            'metadata'       => ['rfa_reference' => $ref],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

    $aoFileLink = AoModel::where('rfa_reference', $rfaReference)->first();
    $fileVerification = FileVerification::where('rfa_number', $rfaReference)->first();
    $artworkFileLinkTemp = ArtWorkFileLinkTemp::where('rfa_reference', $rfaReference)->first();

    $aoFileLink->status = 'GD Assess';
    $aoFileLink->save();

    if ($fileVerification) {
      
        $fileVerification->status = 'GD Assess';
        $fileVerification->save();
    }

    if ($artworkFileLinkTemp) {
  
        $artworkFileLinkTemp->status = 'GD Assess';
        $artworkFileLinkTemp->save();
    }


        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'An error occurred: ' . $e->getMessage()
        ], 500);
    }
}

        public function getSuppliedVeried()
    {
       
            $data = new FileVerification();

            $checkSuppliedVerified = $data::whereNotNull('item_code')->get();
             
      try{
             return datatables()->of($checkSuppliedVerified)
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
            // ->addColumn('ao_user_id',function($data){
            //     return strtoupper($data->user_id);
            // })
             ->addColumn('item_code',function($data){
                return strtoupper($data->item_code);
            })
            ->addColumn('client',function($data){
                return strtoupper($data->client);
            })
             ->addColumn('rfa_number',function($data){
                return strtoupper($data->rfa_number);
            })
            
            // ->addColumn('file_link', function($data){
            // return $data->file_link;
            // })   
            ->addColumn('item_description', function($data){
            return $data->item_description;
            })    
            ->addColumn('created_at',function($data){
                return strtoupper($data->created_at);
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
    } catch(Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }

         
      
    }

    // save Supplied File Verification
        /**
     * Store artwork verification and specification details.
     */

public function saveFileVerification(Request $request)
{
    try {
        // 1. Validate only primary fields
        $validated = $request->validate([
            'client'            => 'required',
            'item_description'  => 'required|string',
        ]);
       
        // 2. Instantiate object
   // 2. Find existing record by item_code, or instantiate a new one if it doesn't exist
        $suppliedVerified = FileVerification::firstOrNew([
            'item_code' => $request->input('item_code')
        ]);

        // 3. Map primary requirements
        $suppliedVerified->client             = $validated['client'];
        $suppliedVerified->item_description   = $validated['item_description'];

        // 4. FIX: Map single-value form inputs directly as standard strings
        $suppliedVerified->file_source        = $request->input('file_source'); // Text from Radio Button
        $suppliedVerified->application        = $request->input('application');  // Text from Dropdown Select
        $suppliedVerified->file_source_other  = $request->input('file_source_other');

        // Map document trackers
        $suppliedVerified->rfa_number         = $request->input('rfa_reference');
        $suppliedVerified->size_spread        = $request->input('size_spread');
        $suppliedVerified->size_folded        = $request->input('size_folded');

        // Dimensional Metrics
        $suppliedVerified->spread_h           = $request->input('spread_h');
        $suppliedVerified->spread_w           = $request->input('spread_w');
        $suppliedVerified->spread_l           = $request->input('spread_l');
        $suppliedVerified->folded_h           = $request->input('folded_h');
        $suppliedVerified->folded_w           = $request->input('folded_w');
        $suppliedVerified->folded_l           = $request->input('folded_l');

        // Verification & Audit metrics
        $suppliedVerified->number_of_colors   = $request->input('number_of_colors');
        $suppliedVerified->verified_by_date   = $request->input('verified_by_date');
        $suppliedVerified->verified_by        = $request->input('verified_by');

        // 5. Keep checkbox groups structured as JSON strings for SQL Server compatibility
        $suppliedVerified->color              = $request->input('color');
        $suppliedVerified->text_specs         = $request->input('text_specs');
        $suppliedVerified->other_specs        = is_array($request->input('other_specs')) ? json_encode($request->input('other_specs')) : json_encode([]);
        $suppliedVerified->image_type         = is_array($request->input('image_type')) ? json_encode($request->input('image_type')) : json_encode([]);
        // $suppliedVerified->status             = $suppliedVerified->status ;
        $suppliedVerified->status             = 'GD Assess' ;

        // 6. Persist to MS SQL Server (Runs UPDATE if found, INSERT if new)
        $suppliedVerified->save();

    //   // 1. Find the existing record (e.g., by ID or item_code)
    //     // ==========================================
    //     // PROCESS 2: Find and Update existing AoModel
    //     // ==========================================
        $aoModelRecord = AoModel::where('rfa_reference', trim($request->input('rfa_reference')))->first();
    //  dd($request);
        if ($aoModelRecord) {
           
            // Map fields using your exact database column names
            $aoModelRecord->item_code      = $request->input('item_code');
            $aoModelRecord->client_name    = $validated['client']; // Matches [client_name]
            $aoModelRecord->description    = $request->input('item_description'); // Matches [description]
            $aoModelRecord->file_info    = $request->input('item_description'); // Matches [description]
            
            // Sizes & Dimensions
            $aoModelRecord->spread_size    = $request->input('size_spread'); // Matches [spread_size]
            $aoModelRecord->folded_size    = $request->input('size_folded'); // Matches [folded_size]
            
            $aoModelRecord->spread_h       = $request->input('spread_h');
            $aoModelRecord->spread_w       = $request->input('spread_w');
            $aoModelRecord->spread_l       = $request->input('spread_l');
            $aoModelRecord->folded_h       = $request->input('folded_h');
            $aoModelRecord->folded_w       = $request->input('folded_w');
            $aoModelRecord->folded_l       = $request->input('folded_l');
            //file source
            $aoModelRecord->file_source  = $request->input('file_source');
            $aoModelRecord->file_source_other  = $request->input('file_source_other');
            // Colors & Specs
            $aoModelRecord->num_of_colors  = $request->input('number_of_colors'); // Matches [num_of_colors]
            $aoModelRecord->colors         = $request->input('color'); // Matches [colors]
            //text specs
              $aoModelRecord->text_specs         = $request->input('text_specs');
            // JSON fields that exist in your schema
            $aoModelRecord->image_type     = is_array($request->input('image_type')) ? json_encode($request->input('image_type')) : json_encode([]);
            
            // Status update
            // $aoModelRecord->status         = $aoModelRecord->status ;
            $aoModelRecord->status         = 'GD Assess' ;
            
            // application 
             $aoModelRecord->application         = $request->input('application');
            // Save updates to AoModel table
            $aoModelRecord->save();
            
        }

         $artwork_filelink_temp = ArtWorkFileLinkTemp::where('rfa_reference', trim($request->input('rfa_reference')))->first();

        if ($artwork_filelink_temp) {
            // Map fields using your exact database column names
            $artwork_filelink_temp->item_code      = $request->input('item_code');
            $artwork_filelink_temp->client_name    = $validated['client']; // Matches [client_name]
            $artwork_filelink_temp->description    = $request->input('item_description'); // Matches [description]
            $artwork_filelink_temp->file_info    = $request->input('item_description'); // Matches [description]
            
            // Sizes & Dimensions
            $artwork_filelink_temp->spread_size    = $request->input('size_spread'); // Matches [spread_size]
            $artwork_filelink_temp->folded_size    = $request->input('size_folded'); // Matches [folded_size]
            
            $artwork_filelink_temp->spread_h       = $request->input('spread_h');
            $artwork_filelink_temp->spread_w       = $request->input('spread_w');
            $artwork_filelink_temp->spread_l       = $request->input('spread_l');
            $artwork_filelink_temp->folded_h       = $request->input('folded_h');
            $artwork_filelink_temp->folded_w       = $request->input('folded_w');
            $artwork_filelink_temp->folded_l       = $request->input('folded_l');
             //file source
            $artwork_filelink_temp->file_source  = $request->input('file_source');
            $artwork_filelink_temp->file_source_other  = $request->input('file_source_other');
            // Colors & Specs
            $artwork_filelink_temp->num_of_colors  = $request->input('number_of_colors'); // Matches [num_of_colors]
            $artwork_filelink_temp->colors         = $request->input('color'); // Matches [colors]
            
            // JSON fields that exist in your schema
            $artwork_filelink_temp->image_type     = is_array($request->input('image_type')) ? json_encode($request->input('image_type')) : json_encode([]);
            
            // Status update
            // $artwork_filelink_temp->status         = $artwork_filelink_temp->status;
            $artwork_filelink_temp->status         = 'GD Assess';
            // application 
             $artwork_filelink_temp->application         = $request->input('application');
            // Save updates to AoModel table
            $artwork_filelink_temp->save();
            // dd($artwork_filelink_temp->status);
        }

         else {
            
    // --- INSERT new record ---
    $artwork_filelink_temp = ArtWorkFileLinkTemp::create([
        'rfa_reference'   => trim($request->input('rfa_reference')),
        'item_code'       => $request->input('item_code'),
        'client_name'     => $validated['client'],
        'description'     => $request->input('item_description'),
        'file_info'       => $request->input('item_description'),
        'spread_size'     => $request->input('size_spread'),
        'folded_size'     => $request->input('size_folded'),
        'spread_h'        => $request->input('spread_h'),
        'spread_w'        => $request->input('spread_w'),
        'spread_l'        => $request->input('spread_l'),
        'folded_h'        => $request->input('folded_h'),
        'folded_w'        => $request->input('folded_w'),
        'folded_l'        => $request->input('folded_l'),
        'file_source'     => $request->input('file_source'),
        'file_source_other' => $request->input('file_source_other'),
        'num_of_colors'   => $request->input('number_of_colors'),
        'colors'          => $request->input('color'),
        'image_type'      => is_array($request->input('image_type')) ? json_encode($request->input('image_type')) : json_encode([]),
        'application'     => $request->input('application'),
        'status'        =>  'GD Assess',

          
    ]);
        $artwork_filelink_temp->save();
}

        $user    = auth()->user();
        $ref     = trim($request->input('rfa_reference'));
        $modelId = $aoModelRecord->id ?? $suppliedVerified->id ?? 0;

        // logs
           HistoryLog::create([
            'user_id'       => $user->id,
            'rfa_reference' => $ref,
            'model_type'    => AoModel::class,
            'model_id'      => $modelId,
            'status'        => 'COMPLETED',
            'old_values'    => null,
            'new_values'    => ['rfa_reference' => $ref],
            'remarks'       => 'Assessment completed - GD Supervisor submitted supplied verification (No Item Code)',
        ]);

        // 2. ACTION TAKEN LOG
        ActionTakenLog::create([
            'user_id'       => $user->id,
            'rfa_reference' => $ref,
            'subject_type'  => FileVerification::class,
            'subject_id'    => $suppliedVerified->id,
            'action'        => 'GD Supervisor submitted supplied verification (No Item Code)',
            'remarks'       => "Verified and submitted supplied file details for {$ref}. Status set to For Item Code Creation.",
        ]);

        // 3. ACTIVITY LOG
        ActivityLog::create([
            'user_id'       => $user->id,
            'rfa_reference' => $ref,
            'event'         => 'gd_submitted_supplied_verification',
            'description'   => "GD Supervisor {$user->name} submitted supplied verification for {$ref}.",
            'ip_address'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
        ]);

        // 4. AUDIT LOG (Kung hindi nag-save si $aoModelRecord, i-log din dito para may record pa rin sa audit_logs)
        // if (!$aoModelRecord) {
        AuditLog::create([
            'user_id'        => $user->id,
            'rfa_reference'  => $ref,
            'auditable_type' => FileVerification::class,
            'auditable_id'   => $suppliedVerified->id,
            'event'          => 'gd_supplied_verification_saved',
            'metadata'       => $suppliedVerified->toArray(),
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);


         ArtworkStatusLog::create([
                'rfa_reference' => $ref,
                'status'        => "For Item Code Creation",
                'artwork_id'    => $modelId,
                'user_id'    => $user->id,
                'role_id'   => $user->role_id,
                'created_by'    => $user?->id,
                'updated_by'    => $user?->id,
            ]);

   
        // FIX: Pull the email directly from the database record property

        //send notification
         $recipientUser = \App\Models\User::where('role_id',1)->first();

        if ($recipientUser) {
           
        $recipientUser->notify(new ArtWorkNotification($suppliedVerified ,'gd_to_ao'));
            }
       

        return redirect()->back()->with('success', 'Artwork request & specifications saved successfully!');
    

    } catch (ValidationException $e) {
        throw $e;

    } catch (QueryException $e) {
        Log::error('SQL Server Insertion Crash:', [
            'message' => $e->getMessage(),
            'code'    => $e->getCode(),
            'payload' => $request->all()
        ]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'Database Processing Failure. Please ensure all values conform to structural requirements.');

    } catch (\Exception $e) {
        Log::critical('System Core Level Failure inside saveFileVerification:', [
            'message' => $e->getMessage(),
            'trace'   => $e->getTraceAsString()
        ]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'An unexpected core system issue occurred. Please check system audit trails.');
    }
}

public function suppliedVerified_no_item_code(Request $request)
{
            

    try {
        // 1. Validate only primary fields
       $suppliedVerified = FileVerification::firstOrNew([
            'rfa_number' => $request->input('rfa_reference_no_item_code')
        ]);

            
        // 3. Map primary requirements
        $suppliedVerified->item_code          = $request->input('item_code_no_item_code');
        $suppliedVerified->client             = $request->input('client_no_item_code');
        $suppliedVerified->item_description   =$request->input('item_description_no_item_code');

        // 4. FIX: Map single-value form inputs directly as standard strings
        $suppliedVerified->file_source        = $request->input('file_source_no_item_code'); // Text from Radio Button
        $suppliedVerified->application        = $request->input('application_no_item_code');  // Text from Dropdown Select
        $suppliedVerified->file_source_other  = $request->input('file_source_other_no_item_code');
       
        // Map document trackers
        $suppliedVerified->rfa_number         = $request->input('rfa_reference_no_item_code');
        $suppliedVerified->item_code          = $request->input('item_code_no_item_code');
        $suppliedVerified->size_spread        = $request->input('size_spread_no_item_code');
        $suppliedVerified->size_folded        = $request->input('size_folded_no_item_code');
        
        // Dimensional Metrics
        $suppliedVerified->spread_h           = $request->input('spread_h_no_item_code');
        $suppliedVerified->spread_w           = $request->input('spread_w_no_item_code');
        $suppliedVerified->spread_l           = $request->input('spread_l_no_item_code');
        $suppliedVerified->folded_h           = $request->input('folded_h_no_item_code');
        $suppliedVerified->folded_w           = $request->input('folded_w_no_item_code');
        $suppliedVerified->folded_l           = $request->input('folded_l_no_item_code');
    

        // Verification & Audit metrics
        $suppliedVerified->number_of_colors   = $request->input('number_of_colors_no_item_code');
        $suppliedVerified->verified_by_date   = $request->input('verified_by_date_no_item_code');
        $suppliedVerified->verified_by        = $request->input('verified_by_no_item_code');

        // 5. Keep checkbox groups structured as JSON strings for SQL Server compatibility
        $suppliedVerified->color              = $request->input('color_no_item_code') ;
        $suppliedVerified->text_specs         = $request->input('text_specs_no_item_code');
        $suppliedVerified->other_specs        = is_array($request->input('other_specs_no_item_code')) ? json_encode($request->input('other_specs_no_item_code')) : json_encode([]);
        $suppliedVerified->image_type         = is_array($request->input('image_type_no_item_code')) ? json_encode($request->input('image_type_no_item_code')) : json_encode([]);
        // $suppliedVerified->status             = "For Approval";
        $suppliedVerified->status             = "For Item Code Creation";
           
        // 6. Persist to MS SQL Server
        $suppliedVerified->save();

        
      // 1. Find the existing record (e.g., by ID or item_code)
        // ==========================================
        // PROCESS 2: Find and Update existing AoModel
        // ==========================================
        $aoModelRecord = AoModel::where('rfa_reference', trim($request->input('rfa_reference_no_item_code')))->first();

        if ($aoModelRecord) {
            
            // Map fields using your exact database column names
            $aoModelRecord->item_code      = $request->input('item_code_no_item_code');
            $aoModelRecord->client_name    = $request->input('client_no_item_code'); // Matches [client_name]
            $aoModelRecord->description    = $request->input('item_description_no_item_code'); // Matches [description]
            $aoModelRecord->file_info    = $request->input('item_description_no_item_code'); // Matches [description]
            
            // Sizes & Dimensions
            $aoModelRecord->spread_size    = $request->input('size_spread_no_item_code'); // Matches [spread_size]
            $aoModelRecord->folded_size    = $request->input('size_folded_no_item_code'); // Matches [folded_size]
            
            $aoModelRecord->spread_h       = $request->input('spread_h_no_item_code');
            $aoModelRecord->spread_w       = $request->input('spread_w_no_item_code');
            $aoModelRecord->spread_l       = $request->input('spread_l_no_item_code');
            $aoModelRecord->folded_h       = $request->input('folded_h_no_item_code');
            $aoModelRecord->folded_w       = $request->input('folded_w_no_item_code');
            $aoModelRecord->folded_l       = $request->input('folded_l_no_item_code');
            //file source
            $aoModelRecord->file_source  = $request->input('file_source_no_item_code');
            $aoModelRecord->file_source_other  = $request->input('file_source_other_no_item_code');
            // Colors & Specs
            $aoModelRecord->num_of_colors  = $request->input('number_of_colors_no_item_code'); // Matches [num_of_colors]
            $aoModelRecord->colors         = $request->input('color_no_item_code'); // Matches [colors]
            //text specs
              $aoModelRecord->text_specs         = $request->input('text_specs_no_item_code');
            // JSON fields that exist in your schema
            $aoModelRecord->image_type     = is_array($request->input('image_type_no_item_code')) ? json_encode($request->input('image_type_no_item_code')) : json_encode([]);
            
            // Status update
            $aoModelRecord->status         = "For Item Code Creation";
            // application 
             $aoModelRecord->application         = $request->input('application_no_item_code');
            // Save updates to AoModel table
            $aoModelRecord->save();
        }

        
        //  $artwork_filelink_temp = ArtWorkFileLinkTemp::where('rfa_reference', trim($request->input('rfa_reference_no_item_code')))->first();


        // if ($artwork_filelink_temp) {
            
            
        //     // Map fields using your exact database column names
        //     $artwork_filelink_temp->item_code      = $request->input('item_code_no_item_code');
        
        //     $artwork_filelink_temp->client_name    = $request->input('client_no_item_code'); // Matches [client_name]
              
        //     $artwork_filelink_temp->description    = $request->input('item_description_no_item_code'); // Matches [description]
        //     $artwork_filelink_temp->file_info    = $request->input('item_description_no_item_code'); // Matches [description]
              
        //     // Sizes & Dimensions
        //     $artwork_filelink_temp->spread_size    = $request->input('size_spread_no_item_code'); // Matches [spread_size]
        //     $artwork_filelink_temp->folded_size    = $request->input('size_folded_no_item_code'); // Matches [folded_size]
            
        //     $artwork_filelink_temp->spread_h       = $request->input('spread_h_no_item_code');
        //     $artwork_filelink_temp->spread_w       = $request->input('spread_w_no_item_code');
        //     $artwork_filelink_temp->spread_l       = $request->input('spread_l_no_item_code');
        //     $artwork_filelink_temp->folded_h       = $request->input('folded_h_no_item_code');
        //     $artwork_filelink_temp->folded_w       = $request->input('folded_w_no_item_code');
        //     $artwork_filelink_temp->folded_l       = $request->input('folded_l_no_item_code');
        //      //file source
        //     $artwork_filelink_temp->file_source  = $request->input('file_source_no_item_code');
        //     $artwork_filelink_temp->file_source_other  = $request->input('file_source_other_no_item_code');
        //     // Colors & Specs
        //     $artwork_filelink_temp->num_of_colors  = $request->input('number_of_colors_no_item_code'); // Matches [num_of_colors]
        //     $artwork_filelink_temp->colors         = $request->input('color_no_item_code'); // Matches [colors]
            
        //     // JSON fields that exist in your schema
        //     $artwork_filelink_temp->image_type     = is_array($request->input('image_type_no_item_code')) ? json_encode($request->input('image_type_no_item_code')) : json_encode([]);
            
        //     // Status update
        //     $artwork_filelink_temp->status         = "For Item Code Creation";
        //     // application 
        //        // dd('temp');
             
        //      $artwork_filelink_temp->application         = $request->input('application_no_item_code');
        //   //text specs
        //      $artwork_filelink_temp->text_specs         = $request->input('text_specs_no_item_code');
        //     // Save updates to AoModel table
        //     $artwork_filelink_temp->save();
          
        // }

        ArtWorkFileLinkTemp::where('rfa_reference', trim($request->input('rfa_reference_no_item_code')))
        ->update([
        // Map fields using your exact database column names
        'item_code'         => $request->input('item_code_no_item_code'),
        'client_name'       => $request->input('client_no_item_code'), // Matches [client_name]
        'description'       => $request->input('item_description_no_item_code'), // Matches [description]
        'file_info'         => $request->input('item_description_no_item_code'), // Matches [description]
        
        // Sizes & Dimensions
        'spread_size'       => $request->input('size_spread_no_item_code'), // Matches [spread_size]
        'folded_size'       => $request->input('size_folded_no_item_code'), // Matches [folded_size]
        'spread_h'          => $request->input('spread_h_no_item_code'),
        'spread_w'          => $request->input('spread_w_no_item_code'),
        'spread_l'          => $request->input('spread_l_no_item_code'),
        'folded_h'          => $request->input('folded_h_no_item_code'),
        'folded_w'          => $request->input('folded_w_no_item_code'),
        'folded_l'          => $request->input('folded_l_no_item_code'),
        
        // File source
        'file_source'       => $request->input('file_source_no_item_code'),
        'file_source_other' => $request->input('file_source_other_no_item_code'),
        
        // Colors & Specs
        'num_of_colors'     => $request->input('number_of_colors_no_item_code'), // Matches [num_of_colors]
        'colors'            => $request->input('color_no_item_code'), // Matches [colors]
        
        // JSON fields that exist in your schema
        'image_type'        => is_array($request->input('image_type_no_item_code')) ? json_encode($request->input('image_type_no_item_code')) : json_encode([]),
        
        // Status update
        'status'            => 'For Item Code Creation',
        
        // Application & text specs
        'application'       => $request->input('application_no_item_code'),
        'text_specs'        => $request->input('text_specs_no_item_code'),
    ]);


   
        // FIX: Pull the email directly from the database record property

        //send notification
         $recipientUser = \App\Models\User::where('role_id',1)->first();

        if ($recipientUser) {
           
        $recipientUser->notify(new ArtWorkNotification($suppliedVerified ,'gd_to_ao'));
            }
        

        // ==========================================
        // PROCESS 4: MANUAL LOGGING (GD Assessment Submitted)
        // ==========================================
        $user    = auth()->user();
        $ref     = trim($request->input('rfa_reference_no_item_code'));
        $oldValues = null;
        $newValues = ['rfa_reference' => $ref];
        $modelId = $aoModelRecord->id ?? $suppliedVerified->id ?? 0;

        
// 1. HISTORY LOG (Now includes exact before & after diff)
HistoryLog::create([
    'user_id'       => $user->id,
    'rfa_reference' => $ref,
    'model_type'    => AoModel::class,
    'model_id'      => $modelId,
    'status'        => 'COMPLETED',
    'old_values'    => $oldValues, // e.g. ['status' => 'Pending', 'spread_size' => '10x10']
    'new_values'    => $newValues, // e.g. ['status' => 'For Item Code Creation', 'spread_size' => '12x12']
    'remarks'       => 'Assessment completed - GD Supervisor submitted supplied verification (No Item Code)',
]);

// 2. ACTION TAKEN LOG
ActionTakenLog::create([
    'user_id'       => $user->id,
    'rfa_reference' => $ref,
    'subject_type'  => FileVerification::class,
    'subject_id'    => $suppliedVerified->id,
    'action'        => 'GD Supervisor submitted supplied verification (No Item Code)',
    'remarks'       => "Verified and submitted supplied file details for {$ref}. Status set to For Item Code Creation.",
]);

// 3. ACTIVITY LOG
ActivityLog::create([
    'user_id'       => $user->id,
    'rfa_reference' => $ref,
    'event'         => 'gd_submitted_supplied_verification',
    'description'   => "GD Supervisor {$user->name} submitted supplied verification for {$ref}.",
    'ip_address'    => request()->ip(),
    'user_agent'    => request()->userAgent(),
]);

// 4. AUDIT LOG
AuditLog::create([
    'user_id'        => $user->id,
    'rfa_reference'  => $ref,
    'auditable_type' => FileVerification::class,
    'auditable_id'   => $suppliedVerified->id,
    'event'          => 'gd_supplied_verification_saved',
    'metadata'       => $suppliedVerified->toArray(),
    'url'            => request()->fullUrl(),
    'ip_address'     => request()->ip(),
    'user_agent'     => request()->userAgent(),
]);

// 5. ARTWORK STATUS LOG (Guarded against null $aoModelRecord)
if ($aoModelRecord) {
    ArtworkStatusLog::create([
        'rfa_reference' => $ref,
        'status'        => 'For Item Code Creation',
        'artwork_id'    => $aoModelRecord->id,
        'user_id'       => $user->id,
        'role_id'       => $user->role_id,
        'created_by'    => $user->id,
        'updated_by'    => $user->id,
    ]);
}

        return redirect()->back()->with('success', 'Artwork request & specifications saved successfully!');

    } catch (ValidationException $e) {
        throw $e;

    } catch (QueryException $e) {
        Log::error('SQL Server Insertion Crash:', [
            'message' => $e->getMessage(),
            'code'    => $e->getCode(),
            'payload' => $request->all()
        ]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'Database Processing Failure. Please ensure all values conform to structural requirements.');

    } catch (\Exception $e) {
        Log::critical('System Core Level Failure inside saveFileVerification:', [
            'message' => $e->getMessage(),
            'trace'   => $e->getTraceAsString()
        ]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'An unexpected core system issue occurred. Please check system audit trails.');
    }
}

    // public function updateStatus(Request $request)
    //     {
    //         //  dd($request->status);
    //         // $request->validate([
    //         //     'item_code' => 'required',
    //         //     'supplied_status'    => 'required',
    //         // ]);
      
    //         // $item = FileVerification::where('item_code', $request->item_code)->firstOrFail();
    //         // $item->status = $request->supplied_status;
    //         // $item->save();

    //         // $item = AoModel::where('item_code', $request->item_code)->firstOrFail();
    //         // $item->status = $request->supplied_status;
    //         // $item->save();
    //         $status_request = $request->status;

    //               $artwork = AoModel::where('item_code', $request->item_code)->first();

    //          ArtworkStatusLog::create([ // add rfa_reference
    //                 'status'     =>  $status_request,
    //                 'artwork_id' => $artwork->id,
    //                 'created_by' => Auth::id(),
    //                 'updated_by' => Auth::id(),
    //             ]);
    //        switch ($status_request) {
    //             case 'Submitted':
    //                 // Logic to approve the order
    //                 $assign_to_role_id = 2; //admin / ao
    //                 break;

    //             case 'Verifying':
    //                 // Logic to reject the order
    //                 $assign_to_role_id = 3; //traffic
    //                 break;

    //             case 'Verified':
    //                 // Logic to reject the order
    //                 $assign_to_role_id = 3; //traffic
    //                 break;

    //             case 'For Revision':
    //                 // Logic to reject the order
    //                 $assign_to_role_id = 3; //traffic
    //                 break;
    //             case 'GD Assess':
    //                 // Logic to reject the order
    //                 $assign_to_role_id = 2; //traffic
    //                 break;

    //             case 'Assigned To Artist':
    //                 // Logic to reject the order
    //                 $assign_to_role_id = 4; //traffic
    //                 break;

    //             case 'GD to Assign Artist':
    //             // Logic to reject the order
    //             $assign_to_role_id = 2; //traffic
    //             break;
    //             // default:
    //             //     $assign_to_role_id = 1;
    //             //     break;
    //         }
    //             // dd($assign_to_role_id);
    //         $verification = FileVerification::where('rfa_number', $request->rfa_reference)->first();
    //         //    dd($request->rfa_ref);
    //         if ($verification) {
    //               $verification->rfa_number = $request->rfa_reference ?? '';
    //             $verification->status = $request->status ?? '';
    //             $verification->save();
    //         }
              
    //         $ao = AoModel::where('rfa_reference', $request->rfa_reference)->first();
    //         $ao->status = $request->status;
    //         $ao->assigned_to_role_id = $assign_to_role_id;
    //         $ao->save();

    //           HistoryLog::create([
    //         'user_id'       => $user->id,
    //         'rfa_reference' => $ref,
    //         'model_type'    => AoModel::class,
    //         'model_id'      => $modelId,
    //         'status'        => 'COMPLETED',
    //         'old_values'    => null,
    //         'new_values'    => ['rfa_reference' => $ref],
    //         'remarks'       => 'Assessment completed - GD Supervisor submitted supplied verification (No Item Code)',
    //     ]);

    // // 2. ACTION TAKEN LOG
    // ActionTakenLog::create([
    //     'user_id'       => $user->id,
    //     'rfa_reference' => $ref,
    //     'subject_type'  => FileVerification::class,
    //     'subject_id'    => $suppliedVerified->id,
    //     'action'        => 'GD Supervisor submitted supplied verification (No Item Code)',
    //     'remarks'       => "Verified and submitted supplied file details for {$ref}. Status set to For Item Code Creation.",
    // ]);

    // // 3. ACTIVITY LOG
    // ActivityLog::create([
    //     'user_id'       => $user->id,
    //     'rfa_reference' => $ref,
    //     'event'         => 'gd_submitted_supplied_verification',
    //     'description'   => "GD Supervisor {$user->name} submitted supplied verification for {$ref}.",
    //     'ip_address'    => request()->ip(),
    //     'user_agent'    => request()->userAgent(),
    // ]);

    // // 4. AUDIT LOG (Kung hindi nag-save si $aoModelRecord, i-log din dito para may record pa rin sa audit_logs)
    // // if (!$aoModelRecord) {
    // AuditLog::create([
    //     'user_id'        => $user->id,
    //     'rfa_reference'  => $ref,
    //     'auditable_type' => FileVerification::class,
    //     'auditable_id'   => $suppliedVerified->id,
    //     'event'          => 'gd_supplied_verification_saved',
    //     'metadata'       => $suppliedVerified->toArray(),
    //     'url'            => request()->fullUrl(),
    //     'ip_address'     => request()->ip(),
    //     'user_agent'     => request()->userAgent(),
    // ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Item status updated successfully!'
    //         ]);
    //     }


public function updateStatus(Request $request)
{
    dd($request);
    $validated = $request->validate([
        'status'        => 'required|string',
        'rfa_reference' => 'required|string',
        'item_code'     => 'nullable|string',
    ]);

    $user = Auth::user();
    $statusRequest = $validated['status'];
    $rfaReference = $validated['rfa_reference'];
        
    $assignToRoleId = null;
    switch ($statusRequest) {
        case 'Submitted':
            $assignToRoleId = 2; // admin / ao
            break;

        case 'Verifying':
        case 'Verified':
        case 'For Revision':
            $assignToRoleId = 3; // traffic
            break;

        case 'GD Assess':
        case 'GD to Assign Artist':
            $assignToRoleId = 2; // admin / ao
            break;

        case 'Assigned To Artist':
             case 'For Revision Artwork':
            $assignToRoleId = 4; // artist
            break;

                
        default:
            $assignToRoleId = null; // or set a fallback role ID
            break;
    }

    DB::transaction(function () use (
        $request,
        $user,
        $statusRequest,
        $rfaReference,
        $assignToRoleId
    ) {
        $ao = AoModel::where('rfa_reference', $rfaReference)->firstOrFail();
        $oldStatus = $ao->status;
        $oldRoleId = $ao->assigned_to_role_id;

        ArtworkStatusLog::create([
            'rfa_reference' => $rfaReference,
            'status'        => $statusRequest,
            'artwork_id'    => $ao->id,
            'user_id'    => $user->id,
            'role_id'   => $user->role_id,
            'created_by'    => $user?->id,
            'updated_by'    => $user?->id,
        ]);

        $verification = FileVerification::where('rfa_number', $rfaReference)->first();
        if ($verification) {
            $verification->rfa_number = $rfaReference;
            $verification->status = $statusRequest;
            $verification->save();
        }
        $artwork_filelink_temp = ArtWorkFileLinkTemp::where('rfa_reference', $rfaReference)->first();
        if ($artwork_filelink_temp) {
            $artwork_filelink_temp->rfa_reference = $rfaReference;
            $artwork_filelink_temp->status = $statusRequest;
            $artwork_filelink_temp->save();
        }

        $ao->status = $statusRequest;
        if (!is_null($assignToRoleId)) {
            $ao->assigned_to_role_id = $assignToRoleId;
        }
        if ($request->filled('item_code')) {
            $ao->item_code = $request->item_code;
        }
        $ao->save();

        $subjectModel = $verification ?? $ao;

        HistoryLog::create([
            'user_id'       => $user?->id,
            'rfa_reference' => $rfaReference,
            'model_type'    => AoModel::class,
            'model_id'      => $ao->id,
            'status'        => $statusRequest,
            'old_values'    => [
                'status'              => $oldStatus,
                'assigned_to_role_id' => $oldRoleId,
            ],
            'new_values'    => [
                'rfa_reference'       => $rfaReference,
                'status'              => $ao->status,
                'assigned_to_role_id' => $ao->assigned_to_role_id,
            ],
            'remarks'       => "Status updated to {$statusRequest} for {$rfaReference}.",
        ]);

        ActionTakenLog::create([
            'user_id'       => $user?->id,
            'rfa_reference' => $rfaReference,
            'subject_type'  => $subjectModel::class,
            'subject_id'    => $subjectModel->id,
            'action'        => "Updated status to {$statusRequest}",
            'remarks'       => ($user?->name ?? 'System') ." Updated status to {$statusRequest} for RFA {$rfaReference}.",
        ]);

        ActivityLog::create([
            'user_id'       => $user?->id,
            'rfa_reference' => $rfaReference,
            'event'         => 'status_updated',
            'description'   => ($user?->name ?? 'System') . " updated status to {$statusRequest} for {$rfaReference}.",
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
            
        ]);

        AuditLog::create([
            'user_id'        => $user?->id,
            'rfa_reference'  => $rfaReference,
            'auditable_type' => $subjectModel::class,
            'auditable_id'   => $subjectModel->id,
            'event'          => 'status_updated',
            'metadata'       => $subjectModel->toArray(),
            'url'            => $request->fullUrl(),
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Item status updated successfully!',
    ]);
}


}
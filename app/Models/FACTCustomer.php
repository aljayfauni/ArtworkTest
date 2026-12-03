<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FACTCustomer extends Model
{
    use HasFactory;
    
    protected $connection = 'sqlsrv_fact';

    protected $table = 'CUSTOMER';

    public static function searchCustomers(string $searchTerm)
    {
        return FACTCustomer::query()
            ->where('DORMANT', 0)
            ->where('CUST_VEND', 'C')
            ->where(function ($query) use ($searchTerm) {
                $query->where('CUSTCODE', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('NAME', 'LIKE', "%{$searchTerm}%");
            })
            ->selectRaw("
                TRIM(CUSTCODE) AS eid,
                TRIM(CUSTCODE) + ' - ' + TRIM(NAME) + ' - ' + TRIM(ADDRESS1) + ' ' + TRIM(ADDRESS2) + ' ' + TRIM(ADDRESS3) + ' ' + TRIM(CITY) + ' ' + TRIM(STATE) AS text,
                TRIM(CUSTCODE) AS customer_code,
                TRIM(NAME) as custname,
                TRIM(ADDRESS1) as address1,
                TRIM(ADDRESS2) as address2,
                TRIM(ADDRESS3) as address3,
                TRIM(CITY) as city,
                TRIM(STATE) as state
            ")
            ->limit(20)
            ->get();
    }
}

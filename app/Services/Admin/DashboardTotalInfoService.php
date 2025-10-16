<?php

namespace App\Services\Admin;

use App\Models\Company;
use App\Models\User;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardTotalInfoService {
    use HasBasicCrud, HasHttpResponse, HasFileUpload;

    protected $model;

    public function getTotalInfo(){
        $info['total_admin'] = User::where('is_admin', true)->count();
        $info['total_new_admin'] = User::where('is_admin', true)
                                        ->where('created_at', '>=' , Carbon::today())
                                        ->count();        

        $info['total_user'] = User::where('is_admin', false)->count();
        $info['total_new_user'] = User::where('is_admin', false)
                                        ->where('created_at', '>=' , Carbon::today())
                                        ->count();

        $info['total_company'] =  Company::count();
        $info['total_new_company'] = Company::where('created_at', '>=' , Carbon::today())->count();

        return $info;
    }

    public function getTotalProfession($order = 'asc'){
        $data =  DB::table('professions')
                ->join('user_details', 'user_details.profession_id' ,'=', 'professions.id')
                ->select(DB::raw('professions.name AS name, count(*) as total'))
                ->groupBy('professions.name')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get();

        if($order == 'asc'){
            $data = $data->sortBy('total')->values();
        }else if($order == 'desc'){
            $data = $data->sortByDesc('total')->values();
        }
        
        return $data;
    }

    public function getTotalBusinessType($order = 'asc'){
        $data =  DB::table('companies')
                ->join('business_types', 'companies.business_type_id' ,'=', 'business_types.id')
                ->select(DB::raw('business_types.name AS name, count(*) as total'))->groupBy('business_types.name')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get();

        if($order == 'asc'){
            $data = $data->sortBy('total')->values();
        }else if($order == 'desc'){
            $data = $data->sortByDesc('total')->values();
        }
        
        return $data;
    }

    
}
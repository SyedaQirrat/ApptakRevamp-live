<?php

namespace App\Imports;

use App\Models\Role;
use App\Models\Seller;
use App\Models\Shop;
use App\Models\Staff;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class UsersImport extends BaseImport implements ToCollection,  WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows->toArray() as $row){
                    if(!is_null($this->result($row['email'])) && !is_null($row['user_type'])){
                        $user =  User::create([
                         'user_code'                 =>  $this->result($row['user_code']),
                         'email_verified_at'         =>  now(),
                         'email'                     =>  $this->result($row['email']),
                         'password'                  =>  \Hash::make($this->result($row['email'])),
                         'phone'                     =>  $this->result($row['phone_no']),
                         'birthday'                  =>  $this->strToDate($row['birthday']),
                         'joining_date'              =>  $this->strToDate($row['joining_date']),
                         'date_entry'                =>  $this->strToDate($row['date_entry']),
                         'fax'                       =>  $this->result($row['fax']),
                         'postal_code'               =>  $this->result($row['postal_code']),
                         'country_id'                =>  $this->result($row['country']),
                         'province_id'               =>  $this->result($row['province']),
                         'city_id'                   =>  $this->result($row['city']),
                         'area_id'                   =>  $this->result($row['area']),
                         'temp_key'                  =>  $this->result($row['tempkey']),
                         'key_date'                  =>  $this->strToDate($row['keydate']),
                         'user_company_name'         =>  $this->result($row['user_company_name']),
                         'user_company_nick'         =>  $this->result($row['user_company_nick']),
                         'name'                      =>  $this->result($row['fullname']),
                         'cnic'                      =>  $this->result($row['cnic']),
                         'r_code'                    =>  $this->result($row['r_code']),
                         'firebase_token_ios'        =>  $this->result($row['firebase_token_ios']),
                         'firebase_token_android'    =>  $this->result($row['firebase_token_android']),
                         'gender'                    =>  $this->result($row['gender']),
                         'user_type'                 =>  self::userType($row['user_type']),
                         'banned'                    =>  $row['status'] == 1 ? 0 : 1
                    ]);
                        self::assignRole($user, $row['user_type']);
                        if(!is_null($this->result($row['vendor_ref']))){
                            $ref = User::where('user_code', $row['vendor_ref'])->first(['id']);
                            if( $ref ){
                                $user['referred_by'] = $ref->id;
                                $user->save();
                            }
                        }
                    }
        }
    }

    static function userType($type):string
    {
        switch ($type){
            case 1:{
               return 'admin';
            }
            case 2:{
                return 'customer';
            }
            case 4:{
                return 'seller';
            }
            default:{
                return 'staff';
            }
        }
    }

    static function assignRole($user, $role_id){
        if($user->user_type == 'staff'){
            self::createStaff($role_id, $user);
        }
        elseif($user->user_type == 'seller'){
            self::createSeller($user->name, $user->id);
        }
    }

    static function createStaff($role_id, $user){
        $staff = new Staff;
        $staff->user_id = $user->id;
        $staff->role_id = $role_id;
        if($staff->save()){
            $user->assignRole(Role::findOrFail($role_id)->name);
        }
    }

    static function createSeller($user_name, $user_id){
        $seller = new Seller;
        $seller->user_id = $user_id;
        if ($seller->save()) {
            $shop           = new Shop;
            $shop->user_id  = $user_id;
            $shop->slug     = str_replace(' ', '-', strtolower($user_name)) .'-' . $user_id;
            $shop->save();
        }
    }
}

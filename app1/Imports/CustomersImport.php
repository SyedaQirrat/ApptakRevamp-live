<?php

namespace App\Imports;

use App\Models\Role;
use App\Models\Seller;
use App\Models\Shop;
use App\Models\Staff;
use App\Models\User;
use App\Models\Customer;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class CustomersImport extends BaseImport implements ToCollection,  WithHeadingRow
{
    public function collection(Collection $rows)
    {
        // dd($rows);
        foreach ($rows->toArray() as $row){
                $checkUser = User::where('email', $this->result($row['email']))->first();
                    if(!is_null($this->result($row['email'])) && !is_null($row['user_type']) && is_null($checkUser)){
                        $user =  User::create([
                            'name'                      =>  $this->result($row['fullname']),
                            'email'                     =>  $this->result($row['email']),
                            'password'                  =>  \Hash::make($this->result($row['email'])),
                            'phone'                     =>  $this->result($row['phone_no']),
                            'city'                      =>  $this->result($row['city']),
                            'state'                     =>  $this->result($row['province']),
                            'country'                   =>  $this->result($row['country']),
                            'postal_code'               =>  $this->result($row['postal_code']),
                            'user_type'                 => $this->result($row['user_type']),
                            'update_user'               => $this->result($row['modified_by']),
                            'create_user'               => $this->result($row['created_by']),
                            'avatar'                     => $this->result($row['image']),
                            'user_code'                 =>  $this->result($row['user_code']),
                            // 'email_verified_at'         =>  now(),
                            // 'banned'                    =>  $row['status'] == 1 ? 0 : 1
                        ]);

                        $customer = Customer::create([
                            'user_id'                   => $user->id,
                            'company_code'              => $this->result($row['company_code']),
                            'vendor_ref'                => $this->result($row['vendor_ref']),
                            'first_name'                => $this->result($row['first_name']),
                            'middle_name'               => $this->result($row['middle_name']),
                            'last_name'                 => $this->result($row['last_name']),
                            'birthday'                  =>  $this->strToDate($row['birthday']),
                            'gender'                    => $this->result($row['gender']),
                            'shipping_address'          => $this->result($row['shipping_address']),
                            'billing_address'           => $this->result($row['billing_address']),
                            'joining_date'              =>  $this->strToDate($row['joining_date']),
                            'status'                    => $this->result($row['status']),
                            'date_entry'                =>  $this->strToDate($row['date_entry']),
                            'fax'                       =>  $this->result($row['fax']),
                            'area'                      =>  $this->result($row['area']),
                            'temp_key'                  =>  $this->result($row['tempkey']),
                            'key_date'                  =>  $this->strToDate($row['keydate']),
                            'user_company_name'         =>  $this->result($row['user_company_name']),
                            'user_company_nick'         =>  $this->result($row['user_company_nick']),
                            'location'                  => $this->result($row['location']),
                            'update_on'                 => $this->result($row['modified_on']),
                            'cnic'                      =>  $this->result($row['cnic']),
                            'r_code'                    =>  $this->result($row['r_code']),
                            'firebase_token_ios'        =>  $this->result($row['firebase_token_ios']),
                            'firebase_token_android'    =>  $this->result($row['firebase_token_android']),
                        ]);
                        // dd($customer);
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
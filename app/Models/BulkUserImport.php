<?php

namespace App\Models;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use App\Models\RoleTranslation;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;
use Auth;
use Carbon\Carbon;
use Storage;

//class BulkUserImport implements ToModel, WithHeadingRow, WithValidation
class BulkUserImport implements ToCollection, WithHeadingRow, WithValidation, ToModel
{
    private $rows = 0;

    public function collection(Collection $rows)
    {
        $canImport = true;
        // $user = Auth::user();
        // if ($user->user_type == 'seller' && addon_is_activated('seller_subscription')) {
        //     if ((count($rows) + $user->products()->count()) > $user->shop->product_upload_limit
        //         || $user->shop->package_invalid_at == null
        //         || Carbon::now()->diffInDays(Carbon::parse($user->shop->package_invalid_at), false) < 0
        //     ) {
        //         $canImport = false;
        //         flash(translate('Please upgrade your package.'))->warning();
        //     }
        // }

        if ($canImport) {
            foreach ($rows as $row) {
                
                // $name = $row['First_Name'];
                // if($row['Middle_Name'] != null){
                //     $name .= ' ' . $row['Middle_Name'];
                // }
                // if($row['Last_Name'] != null){
                //     $name .= ' ' . $row['Last_Name'];
                // }
                
                $user = User::where('email',$row['email'])->first();
                if($user == null){
                    $user = new User();
                }
                $user->name = $row['fullname'];
                $user->user_code = $row['user_code'];
                $user->email = $row['email'];
                $user->phone = str_replace('-', '', $row['phone_no']);
                $user->gender = $row['gender'];
                $user->cnic = $row['cnic'];
                $user->status = $row['status'] ?? 0;
                $user->date_of_birth = $row['birthday'];
                $user->email_verified_at = $row['joining_date'] != null && $row['joining_date'] != 'NULL' ? Carbon::parse($row['joining_date']) : null;
                $user->address = $row['shipping_address'];
                $user->remember_token = $row['tempkey'];
                $user->password = Hash::make($row['password_decryted']);
                $user->user_type = strtolower($row['user_type_name']);
                $user->save();
                
                if(isset($row['user_type_name']) && $row['user_type_name'] != ''){
                    $role = Role::where('name',$row['user_type_name'])->first();
                    if($role == null){
                        $role = Role::create(['name' => $row['user_type_name']]);
                    }

                    $role_translation = RoleTranslation::firstOrNew(['lang' => env('DEFAULT_LANGUAGE'), 'role_id' => $role->id]);
                    $role_translation->name = $row['user_type_name'];
                    $role_translation->save();

                    $user->assignRole($role);
                }

            }

            flash(translate('User imported successfully'))->success();
        }
    }

    public function model(array $row)
    {
        ++$this->rows;
    }

    public function getRowCount(): int
    {
        return $this->rows;
    }

    public function rules(): array
    {
        return [
            // Can also use callback validation rules
            'unit_price' => function ($attribute, $value, $onFailure) {
                if (!is_numeric($value)) {
                    $onFailure('Unit price is not numeric');
                }
            }
        ];
    }

    public function downloadThumbnail($url)
    {
        try {
            $upload = new Upload;
            $upload->external_link = $url;
            $upload->type = 'image';
            $upload->save();

            return $upload->id;
        } catch (\Exception $e) {
        }
        return null;
    }

    public function downloadGalleryImages($urls)
    {
        $data = array();
        foreach (explode(',', str_replace(' ', '', $urls)) as $url) {
            $data[] = $this->downloadThumbnail($url);
        }
        return implode(',', $data);
    }
}

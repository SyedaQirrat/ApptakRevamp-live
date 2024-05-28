<?php

namespace App\Imports;

use App\Models\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CategoryImport extends BaseImport implements ToCollection,  WithHeadingRow
{

    public function collection(Collection $rows)
    {
        foreach ($rows->toArray() as $row) {
            if (!is_null($row['mcat_name']) && $row['mcat_name'] != '') {
                if (!is_null($row['mcat_name'])) {
                    $cat = Category::where('name', $row['mcat_name'])->first();
                    if (is_null($cat)) {
                        $cat = Category::create([
                            'name' => $row['mcat_name'],
                            'slug' => $this->slug($row['mcat_name']),
                            'status' => 1,
                        ]);
                    }
                    if (!is_null($row['mjcat_name'])) {
                        $mj_cat = Category::where('name', $row['mjcat_name'])->first();
                        if (is_null($mj_cat)) {
                            $mj_cat = Category::create([
                                'name' => $row['mjcat_name'],
                                'slug' => $this->slug($row['mjcat_name']),
                                'parent_id' => $cat->id,
                                'level' => $cat->level + 1,
                                'status' => 1,
                            ]);
                        }
                        if (!is_null($row['scat_name'])) {
                            $s_cat = Category::where('name', $row['scat_name'])->first();
                            if (is_null($s_cat)) {
                                 Category::create([
                                    'name' => $row['scat_name'],
                                    'slug' => $this->slug($row['scat_name']),
                                     'parent_id' => $mj_cat->id,
                                    'level' => $mj_cat->level + 1,
                                     'status' => 1,
                                ]);
                            }
                        }
                    }
                }
            }
        }
    }
}

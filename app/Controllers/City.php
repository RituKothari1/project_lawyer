<?php

namespace App\Controllers;

class City extends BaseController
{
    public function viewCity()
    {
        $data['cityData'] = $this ->CityModel->getAllCity();
        $data['page'] = "table";
        return view ('admin/viewCity',$data);
    }

  
}

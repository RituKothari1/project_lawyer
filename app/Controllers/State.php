<?php

namespace App\Controllers;

class State extends BaseController
{
    public function viewState()
    {
        $data['stateData'] = $this ->StateModel->getAllState();
        $data['page'] = "table";
        return view ('admin/viewState',$data);
    }
}
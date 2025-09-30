<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function viewAuth()
    {
        $data['authData'] = $this ->AuthModel->getAllAuth();
        $data['page'] = "table";
        return view ('admin/viewAuth',$data);
    }
    public function editAuth($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['authData']=$this->AuthModel->getAuth($id);
        $data['userData'] = $this ->UserModel->getAllUser();
        return view('admin/addAuth',$data);
    }

    public function addAuth()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['userData'] = $this ->UserModel->getAllUser();
        return view('admin/addAuth',$data);
    }

    public function insertAuth()
    {
        $data['userID']=$this->request->getPost('userID');
        $data['Name']=$this->request->getPost('Name');
        $data['userType']=$this->request->getPost('userType');
        $data['email']=$this->request->getPost('email');
        $data['password']=$this->request->getPost('password');
        $this->AuthModel->insertAuth($data);
        return redirect()->to("auth/view");
    }

    public function updateAuth()
    {
        $data['authID']=$this->request->getPost('authID');
        $data['userID']=$this->request->getPost('userID');
        $data['Name']=$this->request->getPost('Name');
        $data['userType']=$this->request->getPost('userType');
        $data['email']=$this->request->getPost('email');
        $data['password']=$this->request->getPost('password');
        $this->AuthModel->updateAuth($data);
        return redirect()->to("auth/view");
    }

    public function deleteAuth()
    {
        $data['authID']=$this->request->getPost('authID');
        $data['isActive']=0;
        $this->AuthModel->updateAuth($data);
        return redirect()->to("auth/view");
    }
}
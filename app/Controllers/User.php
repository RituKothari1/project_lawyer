<?php

namespace App\Controllers;

class User extends BaseController
{
    public function viewUser()
    {
        $data['userData'] = $this ->UserModel->getAllUser();
        $data['page'] = "table";
        return view ('admin/viewUser',$data);
    }
    public function editUser($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['userData']=$this->UserModel->getUser($id);
        return view('admin/addUser',$data);
    }

    public function addUser()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        return view('admin/addUser',$data);
    }

    public function insertUser()
    {
        $data['userID']=$this->request->getPost('userID');
        $data['userName']=$this->request->getPost('userName');
        $data['email']=$this->request->getPost('email');
        $data['phone']=$this->request->getPost('phone');
       
        $this->UserModel->insertUser($data);
        return redirect()->to("user/view");
    }

    public function updateUser()
    {
        $data['userID']=$this->request->getPost('userID');
        $data['userName']=$this->request->getPost('userName');
        $data['email']=$this->request->getPost('email');
        $data['phone']=$this->request->getPost('phone');
        $this->UserModel->updateUser($data);
        return redirect()->to("user/view");
    }

    public function deleteUser()
    {
        $data['userID']=$this->request->getPost('userID');
        $data['isActive']=0;
        $this->UserModel->updateUser($data);
        return redirect()->to("user/view");
    }
}
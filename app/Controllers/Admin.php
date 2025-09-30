<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function index()
    {
        $data['page'] = "dashboard";
        $data['caseData'] = $this->CasesModel->getAllCases(10);
        $data['caseCount'] = count($this->CasesModel->getAllCases());
        $data['appoinmentCount'] = count($this->AppoinmentModel->getAllAppoinment());
        $data['lawyerCount'] = count($this->LawyerModel->getAllLawyer());
        $data['customerCount'] = count($this->CustomerModel->getAllCustomer());
        return view('admin/index',$data);
        
    }

    // public function viewAdmin()
    // {
    //     $data['adminData'] = $this ->AdminModel->getAllAdmin();
    //     $data['page'] = "table";
    //     return view ('viewAdmin',$data);
    // }
    // public function editAdmin($id)
    // {
    //     $data['operation']="update";
    //     $data['page'] = "form";
    //     $data['adminData']=$this->AdminModel->getAdmin($id);
    //     return view('addAdmin',$data);
    // }

    // public function addAdmin()
    // {
    //     $data['operation']="insert";
    //     $data['page'] = "form";
    //     return view('addAdmin',$data);
    // }

    // public function insertAdmin()
    // {
        
    //     $data['userName']=$this->request->getPost('userName');
    //     $data['password']=$this->request->getPost('password');
    //     $this->AdminModel->insertAdmin($data);
    //     return redirect()->to("admin/view");
    // }

    // public function updateAdmin()
    // {
    //     $data['adminID']=$this->request->getPost('adminID');
    //     $data['userName']=$this->request->getPost('userName');
    //     $data['password']=$this->request->getPost('password');
    //     $this->AdminModel->updateAdmin($data);
    //     return redirect()->to("admin/view");
    // }

    // public function deleteAdmin()
    // {
    //     $data['adminID']=$this->request->getPost('adminID');
    //     $data['isActive']=0;
    //     $this->AdminModel->updateAdmin($data);
    //     return redirect()->to("admin/view");
    // }
}
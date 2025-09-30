<?php

namespace App\Controllers;

class Lawyer extends BaseController
{
    public function viewLawyer()
    {
        $data['lawyerData'] = $this ->LawyerModel->getAllLawyer();
        $data['page'] = "table";
        return view ('admin/viewLawyer',$data);
    }
    public function editLawyer($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['lawyerData']=$this->LawyerModel->getLawyer($id);
        $data['lawyercategoryData'] = $this ->LawyerCategoryModel->getAllLawyerCategory();
        return view('admin/addLawyer',$data);
    }

    public function addLawyer()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['lawyercategoryData'] = $this ->LawyerCategoryModel->getAllLawyerCategory();
        return view('admin/addLawyer',$data);
    }

    public function insertLawyer()
    {
        $data['lawyerName']=$this->request->getPost('lawyerName');
        $image = $this->request->getFile('image');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['image'] = $this->uploadPhoto($image,$data['lawyerName'],"lawyer");
            }
        }
        $data['email']=$this->request->getPost('email');
        $data['password']=$this->request->getPost('password');
        $data['contactNo1']=$this->request->getPost('contactNo1');
        $data['contactNo2']=$this->request->getPost('contactNo2');
        $data['categoryID']=$this->request->getPost('categoryID');
        $data['experience']=$this->request->getPost('experience');
        $data['qualification']=$this->request->getPost('qualification');
        $data['charges']=$this->request->getPost('charges');
        
        
        $this->LawyerModel->insertLawyer($data);
        return redirect()->to("lawyer/view");
    }

    public function updateLawyer()
    {
        $data['lawyerID']=$this->request->getPost('lawyerID');
        $data['lawyerName']=$this->request->getPost('lawyerName');
        $image = $this->request->getFile('image');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['image'] = $this->uploadPhoto($image,$data['lawyerName'],"lawyer");
            }
        }
        $data['email']=$this->request->getPost('email');
        $data['password']=$this->request->getPost('password');
        $data['contactNo1']=$this->request->getPost('contactNo1');
        $data['contactNo2']=$this->request->getPost('contactNo2');
        $data['categoryID']=$this->request->getPost('categoryID');
        $data['experience']=$this->request->getPost('experience');
        $data['qualification']=$this->request->getPost('qualification');
        $data['charges']=$this->request->getPost('charges');
        
        $this->LawyerModel->updateLawyer($data);
        return redirect()->to("lawyer/view");
    }

    public function deleteLawyer()
    {
        $data['lawyerID']=$this->request->getPost('lawyerID');
        $data['isActive']=0;
        $this->LawyerModel->updateLawyer($data);
        return redirect()->to("lawyer/view");
    }
}
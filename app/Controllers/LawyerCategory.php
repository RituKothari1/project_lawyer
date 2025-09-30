<?php

namespace App\Controllers;

class LawyerCategory extends BaseController
{
    public function viewLawyerCategory()
    {
        $data['lawyercategoryData'] = $this ->LawyerCategoryModel->getAllLawyerCategory();
        $data['page'] = "table";
        return view ('admin/viewLawyerCategory',$data);
    }
    public function editLawyerCategory($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['lawyercategoryData']=$this->LawyerCategoryModel->getLawyerCategory($id);
        return view('admin/addLawyerCategory',$data);
    }

    public function addLawyerCategory()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        return view('admin/addLawyerCategory',$data);
    }

    public function insertLawyerCategory()
    {
        $data['categoryName']=$this->request->getPost('categoryName');
        $image = $this->request->getFile('categoryImage');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['categoryImage'] = $this->uploadPhoto($image,$data['categoryName'],"lawyercategory");
            }
        }
        
        $this->LawyerCategoryModel->insertLawyerCategory($data);
        return redirect()->to("lawyercategory/view");
    }

    public function updateLawyerCategory()
    {
        $data['lawyerCategoryID']=$this->request->getPost('lawyerCategoryID');
        $data['categoryName']=$this->request->getPost('categoryName');
        $image = $this->request->getFile('categoryImage');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['categoryImage'] = $this->uploadPhoto($image,$data['categoryName'],"lawyercategory");
            }
        }
       
        $this->LawyerCategoryModel->updateLawyerCategory($data);
        return redirect()->to("lawyercategory/view");
    }

    public function deleteLawyerCategory()
    {
        $data['lawyerCategoryID']=$this->request->getPost('lawyerCategoryID');
        $data['isActive']=0;
        $this->LawyerCategoryModel->updateLawyerCategory($data);
        return redirect()->to("lawyercategory/view");
    }
}
<?php

namespace App\Controllers;

class Cases extends BaseController
{
    public function viewCases()
    {
        $data['caseData'] = $this ->CasesModel->getAllCases();
        $data['page'] = "table";
        return view ('admin/viewCases',$data);
    }
    public function editCases($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['caseData']=$this->CasesModel->getCases($id);
        $data['lawyerData'] = $this ->LawyerModel->getAllLawyer();
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        return view('admin/addCases',$data);
    }

    public function addCases()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['lawyerData'] = $this ->LawyerModel->getAllLawyer();
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        return view('admin/addCases',$data);
    }

    public function insertCases()
    {
        $data['caseType']=$this->request->getPost('caseType');
        $data['lawyerID']=$this->request->getPost('lawyerID');
        $data['customerID']=$this->request->getPost('customerID');
        $data['fileNo']=$this->request->getPost('fileNo');
        $data['caseNo']=$this->request->getPost('caseNo');
        $image = $this->request->getFile('image');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['image'] = $this->uploadPhoto($image,$data['caseType'],"cases");
            }
        }
        $data['caseDetail']=$this->request->getPost('caseDetail');
        $data['status']=$this->request->getPost('status');
        $data['startDate']=$this->request->getPost('startDate');
        $data['nextHiring']=$this->request->getPost('nextHiring');
        $data['estimateCost']=$this->request->getPost('estimateCost');
        
        $this->CasesModel->insertCases($data);
        return redirect()->to("cases/view");
    }

    public function updateCases()
    {
        $data['caseID']=$this->request->getPost('caseID');
        $data['caseType']=$this->request->getPost('caseType');
        $data['lawyerID']=$this->request->getPost('lawyerID');
        $data['customerID']=$this->request->getPost('customerID');
        $data['fileNo']=$this->request->getPost('fileNo');
        $data['caseNo']=$this->request->getPost('caseNo');
        $image = $this->request->getFile('image');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['image'] = $this->uploadPhoto($image,$data['caseType'],"cases");
            }
        }
        $data['caseDetail']=$this->request->getPost('caseDetail');
        $data['status']=$this->request->getPost('status');
        $data['startDate']=$this->request->getPost('startDate');
        $data['nextHiring']=$this->request->getPost('nextHiring');
        $data['estimateCost']=$this->request->getPost('estimateCost');
        
        $this->CasesModel->updateCases($data);
        return redirect()->to("cases/view");
    }

    public function deleteCases()
    {
        $data['caseID']=$this->request->getPost('caseID');
        $data['isActive']=0;
        $this->CasesModel->updateCases($data);
        return redirect()->to("cases/view");
    }
}
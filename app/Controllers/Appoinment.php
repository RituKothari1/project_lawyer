<?php

namespace App\Controllers;

class Appoinment extends BaseController
{
    public function viewAppoinment()
    {
        $data['appoinmentData'] = $this ->AppoinmentModel->getAllAppoinment();
        $data['page'] = "table";
        return view ('admin/viewAppoinment',$data);
    }
    public function editAppoinment($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['appoinmentData']=$this->AppoinmentModel->getAppoinment($id);
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        $data['lawyerData'] = $this ->LawyerModel->getAllLawyer();
        $data['caseData'] = $this ->CasesModel->getAllCases();
        return view('admin/addAppoinment',$data);
    }

    public function addAppoinment()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        $data['lawyerData'] = $this ->LawyerModel->getAllLawyer();
        $data['caseData'] = $this ->CasesModel->getAllCases();
        return view('admin/addAppoinment',$data);
    }

    public function insertAppoinment()
    {
       
        $data['customerID']=$this->request->getPost('customerID');
        $data['lawyerID']=$this->request->getPost('lawyerID');
        $data['caseType']=$this->request->getPost('caseType');
        $data['subject']=$this->request->getPost('subject');
        $data['date']=$this->request->getPost('date');
        $data['time']=$this->request->getPost('time');
        $data['status']=$this->request->getPost('status');
        
        $this->AppoinmentModel->insertAppoinment($data);
        return redirect()->to("appoinment/view");
    }

    public function updateAppoinment()
    {
        $data['appoinmentID']=$this->request->getPost('appoinmentID');
        $data['customerID']=$this->request->getPost('customerID');
        $data['lawyerID']=$this->request->getPost('lawyerID');
        $data['caseType']=$this->request->getPost('caseType');
        $data['subject']=$this->request->getPost('subject');
        $data['date']=$this->request->getPost('date');
        $data['time']=$this->request->getPost('time');
        $data['status']=$this->request->getPost('status');
       
        $this->AppoinmentModel->updateAppoinment($data);
        return redirect()->to("appoinment/view");
    }

    public function deleteAppoinment()
    {
        $data['appoinmentID']=$this->request->getPost('appoinmentID');
        $data['isActive']=0;
        $this->AppoinmentModel->updateAppoinment($data);
        return redirect()->to("appoinment/view");
    }
}
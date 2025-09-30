<?php

namespace App\Controllers;

class CaseHistory extends BaseController
{
    public function viewCaseHistory()
    {
        $data['caseHistoryData'] = $this ->CaseHistoryModel->getAllCaseHistory();
        $data['page'] = "table";
        return view ('admin/viewCaseHistory',$data);
    }
    public function editCaseHistory($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['caseHistoryData']=$this->CaseHistoryModel->getCaseHistory($id);
        $data['caseData'] = $this ->CasesModel->getAllCases();
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        $data['cityData'] = $this ->CityModel->getAllCity();
        $data['stateData'] = $this ->StateModel->getAllState();
        return view('admin/addCaseHistory',$data);
    }

    public function addCaseHistory()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['caseData'] = $this ->CasesModel->getAllCases();
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        $data['cityData'] = $this ->CityModel->getAllCity();
        $data['stateData'] = $this ->StateModel->getAllState();
        return view('admin/addCaseHistory',$data);
    }

    public function insertCaseHistory()
    {
        $data['caseID']=$this->request->getPost('caseID');
        $data['customerID']=$this->request->getPost('customerID');
        $data['courtNo']=$this->request->getPost('courtNo');
        $data['courtName']=$this->request->getPost('courtName');
        $data['city']=$this->request->getPost('city');
        $data['state']=$this->request->getPost('state');
        $data['floor']=$this->request->getPost('floor');
        $data['roomNo']=$this->request->getPost('roomNo');
        $data['comment']=$this->request->getPost('comment');
        $data['history']=$this->request->getPost('history');
        $data['date']=$this->request->getPost('date');
        
        
        $this->CaseHistoryModel->insertCaseHistory($data);
        return redirect()->to("caseHistory/view");
    }

    public function updateCaseHistory()
    {
        $data['caseHistoryID']=$this->request->getPost('caseHistoryID');
        $data['caseID']=$this->request->getPost('caseID');
        $data['customerID']=$this->request->getPost('customerID');
        $data['courtNo']=$this->request->getPost('courtNo');
        $data['courtName']=$this->request->getPost('courtName');
        $data['city']=$this->request->getPost('city');
        $data['state']=$this->request->getPost('state');
        $data['floor']=$this->request->getPost('floor');
        $data['roomNo']=$this->request->getPost('roomNo');
        $data['comment']=$this->request->getPost('comment');
        $data['history']=$this->request->getPost('history');
        $data['date']=$this->request->getPost('date');
        
        
        $this->CaseHistoryModel->updateCaseHistory($data);
        return redirect()->to("caseHistory/view");
    }

    public function deleteCaseHistory()
    {
        $data['caseHistoryID']=$this->request->getPost('caseHistoryID');
        $data['isActive']=0;
        $this->CaseHistoryModel->updateCaseHistory($data);
        return redirect()->to("caseHistory/view");
    }
}
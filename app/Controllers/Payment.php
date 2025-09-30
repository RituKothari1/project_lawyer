<?php

namespace App\Controllers;

class Payment extends BaseController
{
    public function viewPayment()
    {
        $data['paymentData'] = $this ->PaymentModel->getAllPayment();
        $data['page'] = "table";
        return view ('admin/viewPayment',$data);
    }
    public function editPayment($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['paymentData']=$this->PaymentModel->getPayment($id);
        $data['caseData'] = $this ->CasesModel->getAllCases();
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        return view('admin/addPayment',$data);
    }

    public function addPayment()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['caseData'] = $this ->CasesModel->getAllCases();
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        return view('admin/addPayment',$data);
    }

    public function insertPayment()
    {
        $data['caseID']=$this->request->getPost('caseID');
        $data['customerID']=$this->request->getPost('customerID');
        $data['paymentType']=$this->request->getPost('paymentType');
        $data['date']=$this->request->getPost('date');
        $data['amount']=$this->request->getPost('amount');
        $data['detail']=$this->request->getPost('detail');
        $this->PaymentModel->insertPayment($data);
        return redirect()->to("payment/view");
    }

    public function updatePayment()
    {
        $data['paymentID']=$this->request->getPost('paymentID');
        $data['caseID']=$this->request->getPost('caseID');
        $data['customerID']=$this->request->getPost('customerID');
        $data['paymentType']=$this->request->getPost('paymentType');
        $data['date']=$this->request->getPost('date');
        $data['amount']=$this->request->getPost('amount');
        $data['detail']=$this->request->getPost('detail');
        $this->PaymentModel->updatePayment($data);
        return redirect()->to("payment/view");
    }

    public function deletePayment()
    {
        $data['paymentID']=$this->request->getPost('paymentID');
        $data['isActive']=0;
        $this->PaymentModel->updatePayment($data);
        return redirect()->to("payment/view");
    }
}
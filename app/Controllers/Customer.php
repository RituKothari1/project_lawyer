<?php

namespace App\Controllers;

class Customer extends BaseController
{
    public function viewCustomer()
    {
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        $data['page'] = "table";
        return view ('admin/viewCustomer',$data);
    }
    public function editCustomer($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['customerData']=$this->CustomerModel->getCustomer($id);
        $data['cityData'] = $this ->CityModel->getAllCity();
        $data['stateData'] = $this ->StateModel->getAllState();
        return view('admin/addCustomer',$data);
    }

    public function addCustomer()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['cityData'] = $this ->CityModel->getAllCity();
        $data['stateData'] = $this ->StateModel->getAllState();
        return view('admin/addCustomer',$data);
    }

    public function insertCustomer()
    {
    
        $data['customerName']=$this->request->getPost('customerName');
        $data['email']=$this->request->getPost('email');
        $data['contactNo1']=$this->request->getPost('contactNo1');
        $data['contactNo2']=$this->request->getPost('contactNo2');
        $data['address']=$this->request->getPost('address');
        $data['cityID']=$this->request->getPost('cityID');
        $data['stateID']=$this->request->getPost('stateID');
        $data['pincode']=$this->request->getPost('pincode');
        
        
        $this->CustomerModel->insertCustomer($data);
        return redirect()->to("customer/view");
    }

    public function updateCustomer()
    {
        $data['customerID']=$this->request->getPost('customerID');
        $data['customerName']=$this->request->getPost('customerName');
        $data['email']=$this->request->getPost('email');
        $data['contactNo1']=$this->request->getPost('contactNo1');
        $data['contactNo2']=$this->request->getPost('contactNo2');
        $data['address']=$this->request->getPost('address');
        $data['cityID']=$this->request->getPost('cityID');
        $data['stateID']=$this->request->getPost('stateID');
        $data['pincode']=$this->request->getPost('pincode');
        
        $this->CustomerModel->updateCustomer($data);
        return redirect()->to("customer/view");
    }

    public function deleteCustomer()
    {
        $data['customerID']=$this->request->getPost('customerID');
        $data['isActive']=0;
        $this->CustomerModel->updateCustomer($data);
        return redirect()->to("customer/view");
    }
}
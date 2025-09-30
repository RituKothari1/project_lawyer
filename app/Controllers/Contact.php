<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function viewContact()
    {
        $data['contactData'] = $this ->ContactModel->getAllContact();
        $data['page'] = "table";
        return view ('admin/viewContact',$data);
    }
    public function editContact($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['contactData']=$this->ContactModel->getContact($id);
        $data['userData'] = $this ->UserModel->getAllUser();
        return view('admin/addContact',$data);
    }

    public function addContact()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['userData'] = $this ->UserModel->getAllUser();
        return view('admin/addContact',$data);
    }

    public function insertContact()
    {
        $data['userID']=$this->request->getPost('userID');
        $data['firstName']=$this->request->getPost('firstName');
        $data['lastName']=$this->request->getPost('lastName');
        $data['email']=$this->request->getPost('email');
        $data['contactNo']=$this->request->getPost('contactNo');
        $data['subject']=$this->request->getPost('subject');
        $data['message']=$this->request->getPost('message');
        $data['status']=$this->request->getPost('status');
       
        $this->ContactModel->insertContact($data);
        return redirect()->to("contact/view");
    }

    public function updateContact()
    {
        $data['contactID']=$this->request->getPost('contactID');
        $data['userID']=$this->request->getPost('userID');
        $data['firstName']=$this->request->getPost('firstName');
        $data['lastName']=$this->request->getPost('lastName');
        $data['email']=$this->request->getPost('email');
        $data['contactNo']=$this->request->getPost('contactNo');
        $data['subject']=$this->request->getPost('subject');
        $data['message']=$this->request->getPost('message');
        $data['status']=$this->request->getPost('status');
        $this->ContactModel->updateContact($data);
        return redirect()->to("contact/view");
    }

    public function deleteContact()
    {
        $data['ContactID']=$this->request->getPost('ContactID');
        $data['isActive']=0;
        $this->ContactModel->updateContact($data);
        return redirect()->to("contact/view");
    }
}
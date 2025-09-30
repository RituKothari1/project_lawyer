<?php

namespace App\Controllers;

class Document extends BaseController
{
    public function viewDocument()
    {
        $data['documentData'] = $this ->DocumentModel->getAllDocument();
        $data['page'] = "table";
        return view ('admin/viewDocument',$data);
    }
    public function editDocument($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['documentData']=$this->DocumentModel->getDocument($id);
        $data['caseData'] = $this ->CasesModel->getAllCases();
        return view('admin/addDocument',$data);
    }

    public function addDocument()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['caseData'] = $this ->CasesModel->getAllCases();
        return view('admin/addDocument',$data);
    }

    public function insertDocument()
    {
        
        $data['caseID']=$this->request->getPost('caseID');
        $image = $this->request->getFile('url');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['url'] = $this->uploadPhoto($image,$data['caseID'],"lawyercategory");
            }
        }
        $this->DocumentModel->insertDocument($data);
        return redirect()->to("document/view");
    }

    public function updateDocument()
    {
        $data['documentID']=$this->request->getPost('documentID');
        $data['caseID']=$this->request->getPost('caseID');
        $image = $this->request->getFile('url');
        if ($image != null) {
            if ($image->getSize() > 0) {
                $data['url'] = $this->uploadPhoto($image,$data['caseID'],"lawyercategory");
            }
        }
        $this->DocumentModel->updateDocument($data);
        return redirect()->to("document/view");
    }

    public function deleteDocument()
    {
        $data['documentID']=$this->request->getPost('documentID');
        $data['isActive']=0;
        $this->DocumentModel->updateDocument($data);
        return redirect()->to("document/view");
    }
}
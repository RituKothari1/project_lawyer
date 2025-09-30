<?php

namespace App\Controllers;

class Feedback extends BaseController
{
    public function viewFeedback()
    {
        $data['feedbackData'] = $this ->FeedbackModel->getAllFeedback();
        $data['page'] = "table";
        return view ('admin/viewFeedback',$data);
    }
    public function editFeedback($id)
    {
        $data['operation']="update";
        $data['page'] = "form";
        $data['feedbackData']=$this->FeedbackModel->getFeedback($id);
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        return view('admin/addFeedback',$data);
    }

    public function addFeedback()
    {
        $data['operation']="insert";
        $data['page'] = "form";
        $data['customerData'] = $this ->CustomerModel->getAllCustomer();
        return view('admin/addFeedback',$data);
    }

    public function insertFeedback()
    {
        $data['message']=$this->request->getPost('message');
        $data['customerID']=$this->request->getPost('customerID');
        $this->FeedbackModel->insertFeedback($data);
        return redirect()->to("feedback/view");
    }

    public function updateFeedback()
    {
        $data['feedbackID']=$this->request->getPost('feedbackID');
        $data['message']=$this->request->getPost('message');
        $data['customerID']=$this->request->getPost('customerID');
        $this->FeedbackModel->updateFeedback($data);
        return redirect()->to("feedback/view");
    }

    public function deleteFeedback()
    {
        $data['feedbackID']=$this->request->getPost('feedbackID');
        $data['isActive']=0;
        $this->FeedbackModel->updateFeedback($data);
        return redirect()->to("feedback/view");
    }
}
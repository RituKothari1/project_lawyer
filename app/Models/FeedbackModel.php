<?php
namespace app\Models;
use CodeIgniter\Model;

class FeedbackModel extends Model{

    protected $table ="feedback_tb";
    protected $primaryKey = "feedbackID";
    protected $allowedFields = ['feedbackID','message',	'customerID','addedOn','addedBy','updatedOn','updateBy','isActive'];		
      public function getAllFeedback(){ 
        $this->select('feedback_tb.*,f.customerName as customerName');
        $this->join('customer_tb f','f.customerID=Feedback_tb.customerID','left');
        $this->where('Feedback_tb.isActive', '1');
        return $this->findAll();
    }
      public function getFeedback($id){
        return $this->find($id);
        
      }
      public function insertFeedback($data){
        return $this->insert($data,true);
      }
      public function updateFeedback($data){
        return $this->update($data['feedbackID'],$data);
      }
      public function deleteFeedback($id){
        return $this->delete($id);
      }
    }
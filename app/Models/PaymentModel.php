<?php
namespace app\Models;
use CodeIgniter\Model;

class PaymentModel extends Model{

    protected $table ="payment_tb";
    protected $primaryKey = "paymentID";
    protected $allowedFields = ['caseID','customerID','paymentType','date','amount','detail','addedOn','addedBy','updatedOn','updatedBy','isActive'];

      public function getAllPayment(){ 
        $this->select('payment_tb.*,p.caseType as caseType');
        $this->join('case_tb p','p.caseID=payment_tb.caseID','left');
        $this->select('payment_tb.*,pa.customerName as customerName');
        $this->join('customer_tb pa','pa.customerID=payment_tb.customerID','left');
        $this->where('payment_tb.isActive', '1');
        return $this->findAll();
    }
      public function getPayment($id){
        return $this->find($id);
        
      }
      public function insertPayment($data){
        return $this->insert($data,true);
      }
      public function updatePayment($data){
        return $this->update($data['paymentID'],$data);
      }
      public function deletePayment($id){
        return $this->delete($id);
      }
    }
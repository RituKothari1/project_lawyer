<?php
namespace app\Models;
use CodeIgniter\Model;

class AppoinmentModel extends Model{

    protected $table ="appoinment_tb";
    protected $primaryKey = "appoinmentID";
    protected $allowedFields = ['customerID','lawyerID','caseType','subject','date','time',	'status','addedOn',	'updatedOn','addedBy','updatedBy','isActive'];

      public function getAllAppoinment(){ 
        $this->select('appoinment_tb.*,c.customerName as customerName');
        $this->join('customer_tb c','c.customerID=appoinment_tb.customerID','left');
        $this->select('appoinment_tb.*,l.lawyerName as lawyerName');
        $this->join('lawyer_tb l','l.lawyerID=appoinment_tb.lawyerID','left');
        $this->select('appoinment_tb.*,ca.caseType as caseType');
        $this->join('case_tb ca','ca.caseType=appoinment_tb.caseType','left');
        $this->where('Appoinment_tb.isActive', '1');
        return $this->findAll();
    }
    public function getAppoinmentByCustomer($customerID)
    {
      return $this->select('appoinment_tb.*,l.lawyerName,c.*')
           ->join('customer_tb c','c.customerID=appoinment_tb.customerID','left')
           ->join('lawyer_tb l','l.lawyerID=appoinment_tb.lawyerID','left')
           ->where('appoinment_tb.isActive',1)
           ->where('appoinment_tb.customerID',$customerID)->findAll();
    }

    public function getAppoinmentByLawyer($lawyerID)
    {
      return $this->select('appoinment_tb.*,l.lawyerName,c.*')
           ->join('customer_tb c','c.customerID=appoinment_tb.customerID','left')
           ->join('lawyer_tb l','l.lawyerID=appoinment_tb.lawyerID','left')
           ->where('appoinment_tb.isActive',1)
           ->where('appoinment_tb.lawyerID',$lawyerID)->findAll();
    }

      public function getAppoinment($id){
        return $this->find($id);
        
      }
      public function insertAppoinment($data){
        return $this->insert($data,true);
      }
      public function updateAppoinment($data){
        return $this->update($data['appoinmentID'],$data);
      }
      public function deleteAppoinment($id){
        return $this->delete($id);
      }
    }
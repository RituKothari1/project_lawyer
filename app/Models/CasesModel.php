<?php
namespace app\Models;
use CodeIgniter\Model;

class CasesModel extends Model{

    protected $table ="case_tb";
    protected $primaryKey = "caseID";
    protected $allowedFields = ['caseID','caseType','lawyerID','customerID','fileNo','caseNo','image','caseDetail',	'status','startDate','nextHiring','estimateCost','addedOn',	'addedBy','updatedOn','updatedBy','isActive'];
      public function getAllCases(){ 
        $this->select('case_tb.*,l.lawyerName as lawyerName');
        $this->join('lawyer_tb l','l.lawyerID=case_tb.lawyerID','left');
        $this->select('case_tb.*,c.customerName as customerName');
        $this->join('customer_tb c','c.customerID=case_tb.customerID','left');
        $this->where('case_tb.isActive', '1');
        return $this->findAll();
    }

   
    public function getCasesByID($lawyerID)
    {
      return $this->where(array('isActive'=>1,'lawyerID'=>$lawyerID))->find();
    }

    public function getCasesByCustomer($customerID)
    {
      return $this->where(array('isActive'=>1,'customerID'=>$customerID))->find();
    }

      public function getCases($id){
        return $this->where('isActive', '1')->find($id);
      }
      public function insertCases($data){
        return $this->insert($data,true);
      }
      public function updateCases($data){
        return $this->update($data['caseID'],$data);
      }
      public function deleteCases($id){
        return $this->delete($id);
      }
    }
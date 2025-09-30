<?php
namespace app\Models;
use CodeIgniter\Model;

class CaseHistoryModel extends Model{

    protected $table ="casehistory_tb";
    protected $primaryKey = "caseHistoryID";
    protected $allowedFields = ['caseID','customerID','courtNo','courtName','city','state','floor',	'roomNo','comment',	'history',	'date',	'addedOn',	'addedBy',	'updateOn',	'updateBy',	'isActive'];
      public function getAllCaseHistory(){ 
        $this->select('casehistory_tb.*,c.caseType as caseType');
        $this->join('case_tb c','c.caseID=casehistory_tb.caseID','left');
        $this->select('casehistory_tb.*,cu.customerName as customerName');
        $this->join('customer_tb cu','cu.customerID=casehistory_tb.customerID','left');
        $this->select('casehistory_tb.*,ci.Cname as Cname');
        $this->join('city_tb ci','ci.Cid=casehistory_tb.city','left');
        $this->select('casehistory_tb.*,s.name as name');
        $this->join('state_tb s','s.id=casehistory_tb.state','left');
        $this->where('casehistory_tb.isActive', '1');
        return $this->findAll();
    }
      public function getCaseHistory($id){
        return $this->find($id);
        
      }
      public function insertCaseHistory($data){
        return $this->insert($data,true);
      }
      public function updateCaseHistory($data){
        return $this->update($data['caseHistoryID'],$data);
      }
      public function deleteCaseHistory($id){
        return $this->delete($id);
      }
    }
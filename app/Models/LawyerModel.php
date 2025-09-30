<?php
namespace app\Models;
use CodeIgniter\Model;

class LawyerModel extends Model{

    protected $table ="lawyer_tb";
    protected $primaryKey = "lawyerID";
    protected $allowedFields = ['lawyerName','image','email','password','contactNo1','contactNo2','categoryID','experience','qualification','charges','addedOn','addedBy','updateOn',	'updatedBy'	,'isActive'];

      public function getAlllawyer(){ 
        $this->select('lawyer_tb.*,c.categoryName as categoryName');
        $this->join('lawyercategory_tb c','c.lawyerCategoryID=lawyer_tb.categoryID','left');
        $this->where('lawyer_tb.isActive', '1');
        return $this->findAll();
    }
      public function getlawyer($id){
        return $this->where('isActive', '1')->find($id);
        
      }
      public function getLimitedLawyer()
      {
        $this->orderBy('lawyerID','random');
        $this->where('isActive',1);
        $this->limit(8);
        return $this->findAll();
      }
      public function insertlawyer($data){
        return $this->insert($data,true);
      }
      public function updatelawyer($data){
        return $this->update($data['lawyerID'],$data);
      }
      public function deletelawyer($id){
        return $this->delete($id);
      }
    }
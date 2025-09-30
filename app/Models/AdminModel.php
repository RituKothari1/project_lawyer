<?php
namespace app\Models;
use CodeIgniter\Model;

class AdminModel extends Model{

    protected $table ="admin_tb";
    protected $primaryKey = "adminID";
    protected $allowedFields = ['adminID','userName','password','isActive'];	
      public function getAllAdmin(){ 
        $this->where('admin_tb.isActive', '1');
        return $this->findAll();
    }
      public function getAdmin($id){
        return $this->find($id);
        
      }
      public function insertAdmin($data){
        return $this->insert($data,true);
      }
      public function updateAdmin($data){
        return $this->update($data['adminID'],$data);
      }
      public function deleteAdmin($id){
        return $this->delete($id);
      }
    }
<?php
namespace app\Models;
use CodeIgniter\Model;

class StateModel extends Model{

    protected $table ="state_tb";
    protected $primaryKey = "id";
    protected $allowedFields = ['name','country_id','stateCode'];

      public function getAllstate(){ 
        return $this->findAll();
    }
      public function getstate($id){
        return $this->find($id);
        
      }
      public function insertstate($data){
        return $this->insert($data,true);
      }
      public function updatestate($data){
        return $this->update($data['id'],$data);
      }
      public function deletestate($id){
        return $this->delete($id);
      }
    }
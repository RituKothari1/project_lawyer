<?php
namespace app\Models;
use CodeIgniter\Model;

class UserModel extends Model{

    protected $table ="user_tb";
    protected $primaryKey = "userID";
    protected $allowedFields = ['userName','email','phone',	'addedOn','addedBy','updatedOn','updatedBy','isActive'];

      public function getAlluser(){ 
        return $this->findAll();
    }
      public function getuser($id){
        return $this->find($id);
        
      }
      public function insertuser($data){
        return $this->insert($data,true);
      }
      public function updateuser($data){
        return $this->update($data['userID'],$data);
      }
      public function deleteuser($id){
        return $this->delete($id);
      }
    }
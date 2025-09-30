<?php
namespace app\Models;
use CodeIgniter\Model;

class AuthModel extends Model{

    protected $table ="auth_tb";
    protected $primaryKey = "authID";
    protected $allowedFields = ['userID','Name','userType','email','password','addedOn','isActive'];

      public function getAllAuth(){
        $this->select('auth_tb.*,a.userName as userName');
        $this->join('user_tb a','a.userID=auth_tb.userID','left');
        return $this->findAll();
    }
      public function getAuth($id){
        return $this->find($id);
        
      }
      public function insertAuth($data){
        return $this->insert($data,true);
      }
      public function updateAuth($data){
        return $this->update($data['authID'],$data);
      }
      public function deleteAuth($id){
        return $this->delete($id);
      }
      public function getAuthLogin($args)
      {
        $this->where(['email' => $args['userName'],'password like binary'=> $args['password']]);
        return $this->first();
      }
      public function getAuthByEmail($email)
      {
        return $this->where(array('isActive'=>1,'email'=>$email))->first();
      }
      public function getAuthByUser($userID,$userType)
      {
        return $this->where(array('userID'=>$userID,'userType'=>$userType))->first();
      }
    }
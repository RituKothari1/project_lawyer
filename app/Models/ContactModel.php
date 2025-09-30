<?php
namespace app\Models;
use CodeIgniter\Model;

class ContactModel extends Model{

    protected $table ="contact_tb";
    protected $primaryKey = "contactID";
    protected $allowedFields = ['contactID','userID','firstName','lastName','email','contactNo','subject','message','status','addedOn','addedBy','updateOn','updateBy','isActive'];	

      public function getAllContact(){ 
        $this->select('contact_tb.*,c.userName as userName');
        $this->join('user_tb c','c.userID=contact_tb.userID','left');
        $this->where('contact_tb.isActive', '1');
        return $this->findAll();
    }
      public function getContact($id){
        return $this->find($id);
        
      }
      public function insertContact($data){
        return $this->insert($data,true);
      }
      public function updateContact($data){
        return $this->update($data['contactID'],$data);
      }
      public function deleteContact($id){
        return $this->delete($id);
      }
    }
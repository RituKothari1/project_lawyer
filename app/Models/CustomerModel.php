<?php
namespace app\Models;
use CodeIgniter\Model;

class CustomerModel extends Model{

    protected $table ="customer_tb";
    protected $primaryKey = "customerID";
    protected $allowedFields = ['customerName','email','contactNo1','contactNo2','address','cityID','stateID','pincode','addedOn','addedBy','updateOn','updateBy','isActive'];


      public function getAllCustomer(){ 
        $this->select('customer_tb.*,c.Cname as Cname');
        $this->join('city_tb c','c.Cid=customer_tb.cityID','left');
        $this->select('customer_tb.*,s.name as name');
        $this->join('state_tb s','s.id=customer_tb.stateID','left');
        $this->where('customer_tb.isActive', '1');
        return $this->findAll();
    }                                                                                                                            
      public function getCustomer($id){
        return $this->find($id);
        
      }
      public function insertCustomer($data){
        return $this->insert($data,true);
      }
      public function updateCustomer($data){
        return $this->update($data['customerID'],$data);
      }
      public function deleteCustomer($id){
        return $this->delete($id);
      }
    }
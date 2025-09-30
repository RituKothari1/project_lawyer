<?php
namespace app\Models;
use CodeIgniter\Model;

class CityModel extends Model{

    protected $table ="city_tb";
    protected $primaryKey = "Cid";
    protected $allowedFields = ['Cname','state_id'];

      public function getAllCity(){ 
        return $this->findAll();
    }
      public function getCity($id){
        return $this->find($id);
        
      }
      public function insertCity($data){
        return $this->insert($data,true);
      }
      public function updateCity($data){
        return $this->update($data['Cid'],$data);
      }
      public function deleteCity($id){
        return $this->delete($id);
      }
    }
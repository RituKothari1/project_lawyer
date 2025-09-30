<?php
namespace app\Models;
use CodeIgniter\Model;

class LawyerCategoryModel extends Model{

    protected $table ="lawyercategory_tb";
    protected $primaryKey = "lawyerCategoryID";
    protected $allowedFields = ['lawyerCategoryID',	'categoryName',	'categoryImage','addedOn','addedBy','updatedOn','updateBy','isActive'];
      public function getAlllawyercategory(){ 
        $this->where('lawyercategory_tb.isActive', '1');
        return $this->findAll();
    }
      public function getlawyercategory($id){
        return $this->find($id);
        
      }
      public function insertlawyercategory($data){
        return $this->insert($data,true);
      }
      public function updatelawyercategory($data){
        return $this->update($data['lawyerCategoryID'],$data);
      }
      public function deletelawyercategory($id){
        return $this->delete($id);
      }
    }
<?php
namespace app\Models;
use CodeIgniter\Model;

class DocumentModel extends Model{

    protected $table ="document_tb";
    protected $primaryKey = "documentID";
    protected $allowedFields = ['caseID','url','addedOn','addedBy','updatedOn','updateBy','isActive'];		
      public function getAllDocument(){ 
        $this->select('document_tb.*,d.caseType as caseType');
        $this->join('case_tb d','d.caseID=document_tb.caseID','left');
        $this->where('document_tb.isActive', '1');
        return $this->findAll();
    }
      public function getDocument($id){
        return $this->find($id);
        
      }
      public function insertDocument($data){
        return $this->insert($data,true);
      }
      public function updateDocument($data){
        return $this->update($data['documentID'],$data);
      }
      public function deleteDocument($id){
        return $this->delete($id);
      }
    }
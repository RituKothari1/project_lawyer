<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use App\Models\LawyerModel;
use App\Models\LawyerCategoryModel;
use App\Models\CasesModel;
use App\Models\CaseHistoryModel;
use App\Models\AppoinmentModel;
use App\Models\CustomerModel;
use App\Models\CityModel;
use App\Models\StateModel;
use App\Models\AdminModel;
use App\Models\ContactModel;
use App\Models\DocumentModel;
use App\Models\FeedbackModel;
use App\Models\UserModel;
use App\Models\PaymentModel;
use App\Models\AuthModel;




/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();

        $this->session = \Config\Services::session();
        $request=\config\Services::request();

        $this->LawyerModel = new LawyerModel();
        $this->LawyerCategoryModel = new LawyerCategoryModel();
        $this->CasesModel = new CasesModel();
        $this->CaseHistoryModel = new CaseHistoryModel();
        $this->AppoinmentModel = new AppoinmentModel();
        $this->CustomerModel = new CustomerModel();
        $this->CityModel = new CityModel();
        $this->StateModel = new StateModel();
        $this->AdminModel = new AdminModel();
        $this->ContactModel = new ContactModel();
        $this->DocumentModel = new DocumentModel();
        $this->FeedbackModel = new FeedbackModel();
        $this ->UserModel = new UserModel();
        $this ->PaymentModel = new PaymentModel();
        $this ->AuthModel = new AuthModel();
        
        // $this->session = \Config\Services::session();
    
    }
    



 public function uploadPhoto($file,$name,$path){
        $name = str_replace(' ','',$name);
        if($file->isValid()){
            if(!file_exists(ROOTPATH.UPLOAD_URL.$path)){
                mkdir(ROOTPATH.UPLOAD_URL.$path,0777,true);
            }
            if($path == "lawyer"){
                $url = "IMG_LAW_".strtolower($name)."_".$file->getRandomName();
            }

            if($path == "lawyercategory"){
                $url = "IMG_LAWCAT_".strtolower($name)."_".$file->getRandomName();
            }

            if($path == "cases"){
                $url = "IMG_CASE".strtolower($name)."_".$file->getRandomName();
            }

            if($path == "document"){
                $url = "IMG_DOC".strtolower($name)."_".$file->getRandomName();
            }
            $file->move(ROOTPATH.UPLOAD_URL,$url);
            return $url;
        }
    }
}


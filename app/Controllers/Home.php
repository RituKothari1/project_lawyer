<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = $this->getHeaderData();
        return view('client/index',$data);
    
    }

    public function getHeaderData()
    {
        $data['allLawyerData'] = $this->LawyerModel->getAllLawyer();
        $data['lawyerData'] = $this->LawyerModel->getLimitedLawyer();
        $data['caseData'] = $this->CasesModel->getAllCases();
        // $data['customerData'] = $this->CustomerModel->getAllCustomer();
        $data['lawyercategoryData'] = $this->LawyerCategoryModel->getAllLawyerCategory();
        $data['userData'] = $this->UserModel->getAllUser();
        
        return $data;
    }

    public function about()
    {
        return view ('client/about');
    }

    // public function dashboard()
    // {
    //     return view ('client/dashboard');
    // }

    public function casedetail($caseID)
    {
        $data = $this->getHeaderData();
        $data['caseDetailData'] = $this->CasesModel->getCases($caseID);
        return view ('client/casedetail',$data);
    }

    public function team()
    {
        $data = $this->getHeaderData();
        return view ('client/team',$data);
    }

    public function contacts()
    {
        return view ('client/contacts');
    }

    public function profileSetting()
    {
        $data = $this->getHeaderData();
        // $customerID= isset($_SESSION['user']['userID'])?$_SESSION['user']['userID']:"";
        $data['customerData']=$this->CustomerModel->getCustomer($_SESSION['user']['userID']);
        return view ('client/profileSetting',$data);
    }

    public function updateprofile()
    {
        $data = $this->getHeaderData();
        $argsCustomer['customerID'] =$_SESSION['user']['userID'];
        $argsCustomer['customerName'] =$this->request->getPost('customerName');
        $argsCustomer['email'] =$this->request->getPost('email');
        $argsCustomer['contactNo1'] =$this->request->getPost('contactNo1');
        $argsCustomer['contactNo2'] =$this->request->getPost('contactNo2');
        $argsCustomer['address'] =$this->request->getPost('address');
        $argsCustomer['stateID'] =$this->request->getPost('stateID');
        $argsCustomer['cityID'] =$this->request->getPost('cityID');
        $argsCustomer['pincode'] =$this->request->getPost('pincode');
        $this->CustomerModel->updateCustomer($argsCustomer);
        return redirect()->to("profileSetting");
     
    }

    public function profile()
    {
        $data = $this->getHeaderData();
        $customerID= isset($_SESSION['user']['userID'])?$_SESSION['user']['userID']:"";
        $data['customerData']=$this->CustomerModel->getCustomer($customerID);
        $data['caseCount']=count($this->CasesModel->getCasesByCustomer($customerID));
        $data['appoinmentData']=$this->AppoinmentModel->getAppoinmentByCustomer($customerID);
        $data['appoinmentCount']=count($this->AppoinmentModel->getAppoinmentByCustomer($customerID));
        return view('client/profile',$data);
    }


    public function changePassword()
    {
        $data = $this->getHeaderData();
        $customerID= isset($_SESSION['user']['userID'])?$_SESSION['user']['userID']:"";
        $data['customerData']=$this->CustomerModel->getCustomer($customerID);
        return view ('client/changePassword',$data);
    }

    public function updatePassword()
    {
        $oldPassword = $this->request->getPost('oldPassword');
        $newPassword = $this->request->getPost('newPassword');
        $confirmPassword = $this->request->getPost('confirmPassword');
        $authData=$this->AuthModel->getAuth($_SESSION['user']['authID']);
        if($authData != null){
             if($oldPassword!=$authData["password"]){
                session()->setFlashdata('result','error');
                session()->setFlashdata('message','Old Password Does Not Match.');
                return redirect()->to('changePassword');
              }elseif($newPassword != $confirmPassword){
                session()->setFlashdata('result','error');
                session()->setFlashdata('message',' Password and Confirm password Does Not Match.');
                return redirect()->to('changePassword');
              }else{
                session()->setFlashdata('result','success');
                session()->setFlashdata('message','Password Change Successfully.');


                $args =[
                    'authID'=>$authData['authID'],
                    'password'=> $newPassword,
                    'userID' =>$authData['userID']
                ];

                $this->AuthModel->updateAuth($args);
                return redirect()->to('changePassword');

              }
        }

    }

    public function appointment()
    {
        $data = $this->getHeaderData();
        $args['lawyerID']=$this->request->getPost('lawyerID');
        $args['date']=$this->request->getPost('date');
        $args['time']=$this->request->getPost('time');
        $args['customerID']= isset($_SESSION['user'])?$_SESSION['user']['userID']:"";
        $args['caseType']=$this->request->getPost('caseType');
        $args['contactNo1']=$this->request->getPost('contactNo1');
        $args['subject']=$this->request->getPost('subject');
        $args['status']="0";
        $this->AppoinmentModel->insertAppoinment($args);
        $lawyerData = $this->LawyerModel->getLawyer($args['lawyerID']);
        // $html = 'Hello,
        // A new appointment has been requested by'.$_SESSION['user']['Name'].' <br/>
        // Date :'.$args['date'].'<br/>
        // Time :'.$args['time'].'<br/>
        // Subject :'.$args['subject'].'<br/>
        // .';
        // $email =\Config\Services::email();
        // $email->setFrom('ritujain2342@gmail.com','Lawyer Finder');
        // $email->setTo($lawyerData['email']);
        // $email->setSubject('New Appointment');
        // $email->setMessage($html);
        // $email->send();
        // $email->clear();
        return redirect()->to("appointmentlist");
    }

    public function appointmentlist()
    {       
        $data = $this->getHeaderData();
        $customerID= isset($_SESSION['user']['userID']) ? $_SESSION['user']['userID']:"";
        $data['appoinmentData']=$this->AppoinmentModel->getAppoinmentByCustomer($customerID);
        $data['caseData']=$this->CasesModel->getCasesByCustomer($customerID);
        $data['customerData']=$this->CustomerModel->getCustomer($customerID);
        
        return view ('client/appointmentlist',$data);
    }

    public function appointmentDetails()
    {
        $data = $this->getHeaderData();
        $data['customerData']=$this->CustomerModel->getAllCustomer();
        $data['appoinmentData']=$this->AppoinmentModel->getAllAppoinment();
        $data['lawyerData']=$this->LawyerModel->getAllLawyer();

        return view('client/appointment',$data);
    }

    public function lawyerdetail($lawyerID)
    {
        $data = $this->getHeaderData();
        $data['lawyerDetailData'] = $this->LawyerModel->getLawyer($lawyerID);
        return view ('client/lawyerdetail',$data);
    }

    public function cases()
    {
        $data = $this->getHeaderData();
        return view ('client/cases',$data);
    }

    public function loginpage()
    {
        $data = $this->getHeaderData();
        return view ('client/login',$data);
    }
    public function login()
    {
        $data = $this->getHeaderData();
        $args['userName'] = $this->request->getPost('userName');
        $args['password'] = $this->request->getPost('password');
        if($args['userName'] != NULL || $args['password'] != Null)
        {
        $result = $this->AuthModel->getAuthLogin($args);
            if($result != null)
            {
               $_SESSION['user'] = $result;
               $_SESSION['user_login'] = true;
               $_SESSION['userType'] = "user";
                $data['result'] = 'success';
                return redirect()->to('/');
            }
            else{
                $data['result'] = 'failure';
                $data['msg'] = 'Invalid UserName or Password Or Please signup';
                session()->setFlashdata('loginError','Invalid Username or Password or please Signup');
                return redirect()->to('/');
            }
        }else{
            $data['result'] = 'failure';
            $data['msg'] = 'Username or Password Could not be blank';
            session()->setFlashdata('loginError','Username or Password Could not be blank');
            return redirect()->to('login');
        }
    }


    public function registerForm()
    {
        $data = $this->getHeaderData();
        return view ('client/register',$data);
    }

    public function register()
    {
        $data = $this->getHeaderData();
        $args['userID']= $this->request->getPost('userID');
        $args['customerName']= $this->request->getPost('userName');
        $args['email']= $this->request->getPost('email');
        $args['contactNo1']= $this->request->getPost('phone');
        $args['password']= $this->request->getPost('password');

         if($args['email']!= null && $args['password'] != ''){
            $result = $this->AuthModel->getAuthByEmail($args['email']);
            if($result == null)
            {
                $userID =$this->CustomerModel->insertCustomer($args);
                $result =$this->CustomerModel->getCustomer($userID);
                $argsAuth['userType'] ='client';
                $argsAuth['userID'] = $userID;
                $argsAuth['Name'] = $args['customerName'];
                $argsAuth['email'] = $args['email'];
                $argsAuth['password'] = $args['password'];


                $authID = $this->AuthModel->insertAuth($argsAuth);
                $resultAuth =$this->AuthModel->getAuth($authID);
                $_SESSION['user'] = $result;
                $_SESSION['userID'] = $userID;
                $_SESSION['userType'] = "client";


                return redirect()->to('/');

            }else{
                      
                $data['result'] = "failure";
                $data['message'] = "User Already Exist... ";
                session()->setFlashdata('loginError','User Already Exist... ');
                return redirect()->to('register');
            }
        }else{

            $data['result']= 'failure';
            $data['message'] ='Please Enter Phone No or Password';
            return redirect()-> to('/');
        }   
    }

    public function logout()
    {
        unset($_SESSION['user_login']);
        unset($_SESSION['User']);
        unset($_SESSION['UserType']);
        return redirect()->to('/');

    }

}

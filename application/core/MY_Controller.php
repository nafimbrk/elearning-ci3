<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    protected $user;

    public function __construct() {
        parent::__construct();
        $this->user = $this->session->userdata('user');
    }



    private function authMiddleware()
    {
        // Define protected controllers
        $protected_controllers = ['auth','home','admin','dosen','mahasiswa', 'prodi'];

        // Get the current controller name
        $current_controller = $this->router->class;
        $user = $this->session->userdata('user');

        if (in_array($current_controller, $protected_controllers)) {
            // Check if the user is authenticated
            if (!$user and $current_controller !== 'auth') {
                // Redirect to login if not authenticated
                redirect('login');
                exit;
            }
        }

        if($user){
            $this->user = $user;
            $role_access_map = [
                'admin'=>'admin',
                'dosen'=>'dosen',
                'mahasiswa'=>'mahasiswa',
                'prodi'=>'prodi'
            ];
            $scured_controller = ['admin','dosen','mahasiswa', 'prodi'];
            $current_controller = $this->router->class;
            if(in_array($current_controller, $scured_controller)){
                if($current_controller != $role_access_map[$user['role']]){
                    redirect($role_access_map[$user['role']]);
                }
            }
        }
    }
}

<?php

class todo_viewload extends CI_Controller
{
public function __construct()
{
    parent::__construct();
    $this->load->helper('url');
}


  // Load register view
    public function register() {
        $this->load->view('todo_register');
    }

    // Load register success page
    public function register_home() {
        $this->load->view('todoregister_home');
    }

    // Load login view
    public function login() {
        $this->load->view('todo_login');
    }

    // Load add todo form
    public function add() {
        $this->load->view('todoadd');
    }

    // Load todo list page
    public function todo_list() {
        $this->load->view('maintodolist');
    }

    // Load edit page
    public function edit() {
        $this->load->view('todoedit');
    }
}



?>